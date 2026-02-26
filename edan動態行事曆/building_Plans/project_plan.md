# Edan Dynamic Calendar (EDC) - 專案規劃書 (v1.1)

## 1. 專案概述
本專案名為 **Edan Dynamic Calendar (EDC)**，旨在打造一個整合個人教學、學習與開發任務的全端管理系統。這不僅是一個行事曆，更是一個整合 Google 生態系、Todoist 工作流與 AI 助理的「個人化指揮中心」。

---

## 2. 技術棧 (Tech Stack)
- **後端 (Backend):** Laravel 10
- **前端 (Frontend):** Vue 3 (Composition API)
- **樣式 (Styling):** Tailwind CSS + 客製化 "Luxury Pearl White" 設計系統
- **資料庫 (Database):** MySQL
- **驗證 (Auth):** `laravel/ui`
- **後台管理 (Admin):** `laravel/voyager` (用於快速維護學生與基礎資料)
- **API 整合:** 
    - Google Calendar / Classroom API
    - Todoist API (核心任務管理)
    - Groq API (AI 助理邏輯)
- **版本控制:** Git

---

## 3. 核心功能模組

### A. 整合式儀表板 (Unified Dashboard)
- **多維度行事曆:** 
    - 內嵌 Google Calendar iFrame 用於快速瀏覽。
    - 透過 Google API 進行事件同步。
- **任務分類系統 (Powered by Todoist):**
    - 實時同步 Todoist 專案。
    - **三象限區分:** 1. 開發進度 (Development) 2. 學校學業 (School) 3. 一般待辦 (Misc)。

### B. 學生管理系統 (Student Management)
- **學生卡片:** 使用 Luxury Pearl White 風格的 Bento Grid。
- **個人化教學空間 (Student Workspace):**
    - **Google Classroom:** 串接作業與課程狀態。
    - **數位教材鏡像:** 
        - 教材存放於 `public/textbooks/{slug}/`。
        - 建立專用元件以 `<iframe>` 或動態加載方式直接在系統內顯示教材內容。
    - **資源與程式碼:** 整合 Markdown 預覽器展示範例代碼。

### C. 個人學習計畫 (Study Planner)
- **視覺化進度條:** 根據學習剩餘量自動更新。
- **學習節拍:** 設定固定科目的週循環計畫。

### D. 個人讀書進度 (Daily Study Logs)
- **每日紀錄:** 填寫當日讀書份量、上課地點 (Location) 及對應科目 (Subject)。
- **歷史回顧:** 透過圖表查看每週/每月的學習強度。

### E. 個人人生目標 (Life Vision)
- **長期願景管理:** 區分短期 (1年)、中期 (3-5年) 與長期目標。
- **目標關聯:** 將 Todoist 的關鍵任務與人生目標進行關聯追蹤。

### F. AI 助理系統 (AI Assistant via Groq)
- **任務優化:** AI 根據目前的 Todoist 負載與學習進度，給予每日安排建議。
- **學習摘要:** 自動總結 Google Classroom 的課程重點。
- **對話介面:** 提供一個極簡、奢華感十足的對話框進行即時詢問。

---

## 4. 設計美學 (Design Philosophy - Luxury Pearl White)
### 視覺風格
- **主色調:** 珍珠白 (#FFFFFF) 與 淺層噴砂灰。
- **點綴色:** 霧面金 (Matte Gold) 處理邊框與重要按鈕。
- **質感:** 玻璃擬態 (Glassmorphism)、微陰影 (Soft Shadows)、以及平滑的微動畫 (GSAP)。

---

## 5. 資料庫初步設計 (Database Schema)
- `users`: 管理者帳號。
- `students`: 姓名、Classroom ID、教材 Slug、備註。
- `tasks` (Local Cache): 標題、Todoist ID、分類、權重。
- `study_logs`: 日期、科目、內容、時數、上課地點。
- `life_goals`: 目標標題、類型 (短期/長期)、進度百分比、願景描述。

---

## 6. 後續開發步驟
1. **初始化環境:** 安裝 Laravel 10, Vite, Tailwind CSS。
2. **安裝 Voyager:** 快速生成後台，設定學生資料表。
3. **Auth 配置:** 配置 `laravel/ui` 基礎驗證。
4. **API 橋接層:** 建立 Todoist 與 Google 的 Service Classes。
5. **Vue 元件開發:** 實作 Bento Grid 佈局。

---

## 7. 預期資料夾結構
```text
edan-calendar/
├── app/
│   ├── Services/                # 第三方 API 處理類 (Groq, Todoist)
│   └── Http/Controllers/        # 業務邏輯
├── public/
│   └── textbooks/               # 用於直接存取的 HTML 數位教材空間
├── resources/
│   ├── js/                      # Vue 3 Composition API
│   │   ├── components/          # AI Chat, Bento Card, Calendar
│   │   └── App.vue
│   └── views/                   # Blade 模板 (Voyager 原生 + App 入口)
└── tailwind.config.js
```

---

## 8. UI 設計預覽 (Visual Concept)
已生成一份基於 **Luxury Pearl White** 風格的 UI 概念圖：

![edan_calendar_ui_mockup](C:\Users\edan8\.gemini\antigravity\brain\c002e4ed-9f61-4b30-84bf-5b15ffb01f45\edan_calendar_ui_mockup_1772117638598.png)

---

## 9. 結語
本計劃書已更新使用者手動調整的所有細節。下一個動作將是初始化 Laravel 10 專案。
