# EDC 實作執行清單 (Implementation Steps)

這份文件是你開發 EDC 的「標準作業程序 (SOP)」，請按步就班完成。

---

## ⚡ 階段一：基礎環境搭建 (Foundation) [已完成]
1.  ~~**安裝 Laravel 10**: `composer create-project laravel/laravel:^10.0 edan-calendar`~~ (已完成)
2.  ~~**資料庫配置**: 在 `.env` 設定 MySQL 連線字鑰。~~ (已建立 `eadnCalendar` 資料庫並連線成功)
3.  ~~**安裝 UI 與 Voyager**:~~ (已完成)
4.  ~~**安裝前端工具**: `npm install` -> `npm install -D tailwindcss@3 postcss autoprefixer` -> `npx tailwindcss init -p`~~

---

## 🎨 階段二：奢華設計系統 (Design System) [已完成]
1.  ~~**配置 Tailwind**: 在 `tailwind.config.js` 中定義 `pearl-white`, `matte-gold`, `deep-gray` 等色碼。~~
2.  ~~**基礎 Layout**: 創建 `resources/views/layouts/app.blade.php`，引入 Vite 編譯後的 JS/CSS，並設定一個 `id="app"` 的容器。~~
3.  ~~**GSAP 引入**: `npm install gsap`，在 `app.js` 中全局引入或在組件中按需引入。~~

---

## 🏗️ 階段三：資料庫與功能開發 (Back-end) [已完成]
1.  ~~**啟動 Voyager**: `php artisan voyager:install --with-dummy`~~ (已完成)
2.  ~~**Migration**: 創建 `students`, `study_logs`, `life_goals`, `tasks` 數據表。~~ (已執行)
3.  ~~**Voyager 配置**: 基礎安裝完成。~~
4.  ~~**Service 開發 (Service Layer Pattern)**:~~
    - ~~實作 `TodoistService`~~
    - ~~實作 `GoogleApiService`~~
    - ~~實作 `GroqAiService`~~
5.  ~~**Web Routes (Data)**: 在 `web.php` 的 `data/` 前綴下寫好數據接口。~~

---

## 🧩 階段四：Vue 組件與服務整合 (Front-end) [進行中]
1.  **Axios 配置**: 安裝並封裝 `axios.js`。
2.  **Dashboard 組件**: 目前已完成 Blade 版本的數據對接，下一步將轉向 Vue 動態更新。
3.  **教材查看器**: 已完成基礎 Iframe 整合。
4.  **AI 助手**: 已在頁面中加入 AI 建議區塊，下一步實作浮動聊天視窗。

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
- [x] 資料庫 Seed 與 數據對接 (EdanEliteSeeder)
- [x] Voyager Admin 安裝成功 (admin@admin.com / password)
- [x] 全頁面實體數據連動 (Blade Version)
