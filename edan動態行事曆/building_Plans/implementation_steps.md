# EDC 實作執行清單 (Implementation Steps)

這份文件是你開發 EDC 的「標準作業程序 (SOP)」，請按步就班完成。

---

## ⚡ 階段一：基礎環境搭建 (Foundation) [進行中]
1.  ~~**安裝 Laravel 10**: `composer create-project laravel/laravel:^10.0 edan-calendar`~~ (已完成)
2.  ~~**資料庫配置**: 在 `.env` 設定 MySQL 連線字鑰。~~ (已建立 `eadnCalendar` 資料庫並連線成功)
3.  ~~**安裝 UI 與 Voyager**:~~ (Package 已載入)
    - ~~`composer require laravel/ui` -> `php artisan ui vue --auth`~~
    - ~~`composer require tcg/voyager`~~
4.  ~~**安裝前端工具**: `npm install` -> `npm install -D tailwindcss@3 postcss autoprefixer` -> `npx tailwindcss init -p`~~ (已同步配置奢華主題)

---

## 🎨 階段二：奢華設計系統 (Design System) [已完成]
1.  ~~**配置 Tailwind**: 在 `tailwind.config.js` 中定義 `pearl-white`, `matte-gold`, `deep-gray` 等色碼。~~
2.  ~~**基礎 Layout**: 創建 `resources/views/layouts/app.blade.php`，引入 Vite 編譯後的 JS/CSS，並設定一個 `id="app"` 的容器。~~
3.  ~~**GSAP 引入**: `npm install gsap`，在 `app.js` 中全局引入或在組件中按需引入。~~

---

## 🏗️ 階段三：資料庫與功能開發 (Back-end) [進行中]
1.  **啟動 Voyager**: `php artisan voyager:install --with-dummy` (執行此指令將初始化資料表)。
2.  ~~**Migration**: 創建 `students`, `study_logs`, `life_goals`, `tasks` 數據表。~~ (已執行 `php artisan migrate` 完成資料表建置)
3.  **Voyager 配置**: 在後台設定 BREAD，讓你可以直接在 Admin 面板新增學生。
4.  ~~**Service 開發 (Service Layer Pattern)**:~~
    - ~~建立 `app/Services/` 資料夾。~~ (已完成)
    - 實作 `TodoistService` 處理與 Todoist 的 REST API 串接。
    - 實作 `GoogleApiService` 處理日曆與教室同步。
    - 實作 `GroqAiService` 調用 AI。
5.  ~~**Web Routes (Data)**: 在 `web.php` 的 `data/` 前綴下寫好數據接口。~~ (已建立路由與 Controller)

---

## 🧩 階段四：Vue 組件與服務整合 (Front-end)
1.  **Axios 配置**: 安裝並封裝 `axios.js`。
2.  **Dashboard 組件**: 開發 `TodoistBoard.vue` 並使用 `Axios` 抓取 `/data/tasks` 的數據。
3.  **教材查看器**: 實作 `TextbookViewer.vue`。
4.  **AI 助手**: 開發 `AIChatFloating.vue` 與後端 `/data/ai/chat` 串通。

---

## 🚀 階段五：優化與拋光 (Polish)
1.  **數據緩存**: 使用 Laravel Cache。
2.  **教材管理**: 確保教材夾路徑 `public/textbooks/{slug}/index.html` 正確無誤。

---

## 📅 當前進度
- [x] 專案規劃書 (`project_plan.md`)
- [x] 技術規格書 (`technical_spec.md`)
- [x] 後端架構設計 (`backend_structure.md`)
- [x] 執行清單初始化 (`implementation_steps.md`)
- [x] 環境初始化與設計系統佈署
