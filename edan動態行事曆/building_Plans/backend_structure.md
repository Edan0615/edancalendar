# EDC 後端架構與邏輯手冊 (極簡版 v1.0)

本文件定義 EDC 系統的簡化後端架構，統一使用 `web.php` 處理所有請求，以降低開發複雜度。

---

## 1. 路由分配：統一 `web.php`

為了簡化開發與維護，我們不使用 `api.php` 與 `Sanctum`。所有的頁面渲染與數據請求（Axios）均在 `web.php` 中處理，這能自動享有 Laravel 原生的 Session 與 CSRF 保護。

### 1.1 `routes/web.php` 配置
```php
// --- 頁面路由 (Page Routes) ---
Route::middleware(['auth'])->group(function () {
    Route::get('/', [PageController::class, 'dashboard'])->name('dashboard');
    Route::get('/students', [PageController::class, 'studentIndex'])->name('students.index');
    Route::get('/students/{slug}', [PageController::class, 'studentShow'])->name('students.show');
    Route::get('/study-vision', [PageController::class, 'studyVision'])->name('study.vision');

    // --- 數據接口 (Data API Routes) ---
    // 雖然寫在 web.php，但返回的是 JSON
    Route::prefix('data')->group(function () {
        Route::get('/tasks', [TaskController::class, 'index']);
        Route::get('/students', [StudentController::class, 'ajaxIndex']);
        Route::post('/study-logs', [StudyLogController::class, 'store']);
        Route::post('/ai/chat', [AIController::class, 'chat']);
    });
});

// Voyager Admin 路由
Route::group(['prefix' => 'admin'], function () {
    Voyager::routes();
});
```

---

## 2. 模型與控制器 (Models & Controllers)

### 2.1 控制器開發模式
控制器將區分「返回 View」與「返回 JSON」兩種方法：
- `dashboard()`: 返回 `view('pages.dashboard')`。
- `ajaxIndex()`: 返回 `response()->json($data)`。

---

## 3. 服務層設計 (Service Layer) - 高端架構核心
為了保持控制器的精簡並實現 Luxury 的代碼品質，我們將所有第三方 API 邏輯與複雜運算封裝在 `app/Services/` 下。

### 3.1 核心服務類別
- **`TodoistService`**: 封裝 Todoist REST API 的 Guzzle 請求。
- **`GoogleApiService`**: 處理 Google OAuth2 認證，並同步 Calendar 與 Classroom 數據。
- **`GroqAiService`**: 封裝與 Groq API 的對話邏輯，定義 AI 助理的 Persona。

### 3.2 呼叫範例 (在 Controller 中)
```php
public function __construct(TodoistService $todoist) {
    $this->todoist = $todoist;
}

public function getTasks() {
    $tasks = $this->todoist->getProjectTasks('development');
    return response()->json($tasks);
}
```

---

## 4. 前後端通訊與安全

### 3.1 CSRF 保護
由於在 `web.php` 下運作，Axios 必須在請求標頭中帶上 CSRF Token。Laravel 的 `bootstrap.js` 通常會自動處理這一點：
```javascript
// resources/js/bootstrap.js 預設配置
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
```

### 3.2 驗證機制
直接使用 Laravel 預設的 `auth` 中間件。只要你在瀏覽器登入了，Axios 的請求就會自動帶上 Session Cookie，後端就能識別你的身份。

---

## 5. 特殊機制：教材路徑
教材存放在 `public/textbooks/{student_slug}/index.html`。
由於不經過路由，安全性取決於教材內是否包含敏感資訊。如果需要極致安全，未來可考慮透過 Controller 讀取檔案流，但目前先以直接存取為主。

---

## 5. 常見問題 (Q&A)
**Q: 只用 `web.php` 真的安全嗎？**
A: **非常安全。** 因為它強制執行 CSRF 檢查與 Session 驗證。對於單人使用的工具系統來說，這是最穩健且開發速度最快的方案。

**Q: 為什麼不用 Sanctum 了？**
A: Sanctum 主要用於「純 API 離線應用」或「跨網域 SPA」。既然我們的 Vue 就在 Laravel 專案內，直接用 Web Session 是最簡單且 Luxury (開發體驗上) 的做法。
