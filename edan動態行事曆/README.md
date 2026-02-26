# Edan Dynamic Calendar (EDC) - 專案概述

![Luxury UI Concept](https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg) 
*(註：預計將替換為專屬的 Luxury Pearl White 標誌)*

**Edan Dynamic Calendar (EDC)** 是一個整合個人教學、學習進度與軟體開發任務的全端指揮中心。本系統旨在透過優雅的介面與強大的 API 整合，將繁雜的日程轉化為視覺化的工作流。

---

## ✨ 核心願景 (Core Vision)
EDC 不僅僅是一個行事曆，它是一個基於 **"Luxury Pearl White"** 設計哲學的數位空間，結合了：
- **教學管理**：專屬的學生空間與動態教材查看器。
* **任務調度**：深度整合 Todoist API 進行三象限任務管理。
* **AI 助理**：利用 Groq API 提供智慧化的讀書建議與任務優化。
* **學習追蹤**：視覺化每日讀書進度與長期人生目標。

---

## 🛠️ 技術棧 (Tech Stack)
- **後端**: Laravel 10
- **前端**: Vue 3 (Composition API)
- **樣式**: Tailwind CSS (客製化奢華主題)
- **後台**: Laravel Voyager
- **資料庫**: MySQL
- **API 整合**:
  - **Todoist API**: 核心任務源。
  - **Groq API**: AI 智慧助理。
  - **Google API**: Calendar 與 Classroom 數據同步。

---

## 🏗️ 核心功能模組

### 1. 整合式儀表板 (Unified Dashboard)
- **多維度行事曆**: 完美融合 Google Calendar 與今日重點。
- **任務三象限**: 清晰劃分「App 開發」、「學校學業」與「一般待辦」。

### 2. 精品學生管理系統 (Student Hub)
- **Bento Grid 佈局**: 以極致簡約的卡片形式管理所有學生。
- **動態教材查看器**: 直接在系統內預覽 `public/textbooks/` 下的 HTML 數位教材。

### 3. AI 智慧助理 (AI Assistant)
- 基於 Groq 的超高速推理，提供任務優化建議與學業摘要。

### 4. 讀書計畫與人生目標
- 紀錄每日讀書時數、科目與地點，並將短期任務與人生願景連結。

---

## 🎨 設計美學 (Design Philosophy)
- **主題**: Luxury Pearl White (珍珠白 / 極致灰)
- **元素**: 霧面金按鈕、玻璃擬態 (Glassmorphism)、平滑微動畫 (GSAP)。

---

## 📂 專案結構與文件 (Documentation)
詳細的規劃與技術細節存放於 `Building_Plans/` 目錄下：
- `project_plan.md`: 核心願景、功能模組與資料庫設計總覽。
- `technical_spec.md`: 前端 Vue 組件 (家具) 與後端 Blade (房間) 的對應規範。
- `backend_structure.md`: 路由分發、API 邏輯與安全機制 (Only `web.php` 模式)。
- `implementation_steps.md`: 分階段的開發 SOP 執行清單。

---

## 🎨 設計規範 (Design Standards)
本專案嚴格遵循 **Luxury Pearl White** 視覺系統。所有新開發的組件應包含：
- **顏色**: `bg-pearl-white` (#FFFFFF), `text-deep-gray` (#333333), `accent-gold` (#D4AF37)。
- **效果**: `backdrop-blur-md`, `shadow-soft-pearl`。
- **動效**: 優先使用 GSAP 進行微交互動畫。

---

## 🏗️ 實作路線圖
- [x] 初始化 Laravel 10 專案環境
- [ ] 安裝 `laravel/ui` (Vue + Auth)
- [ ] 安裝 `tcg/voyager` 後台系統
- [ ] 配置 Tailwind CSS 客製化主題
- [ ] 整合 Todoist API 與 Groq AI Service

---

## 🚀 快速開始
```bash
# 1. 克隆專案並安裝後端依賴
composer install

# 2. 設定環境變數 (.env) 並生成金鑰
cp .env.example .env
php artisan key:generate

# 3. 安裝前端依賴並編譯
npm install
npm run dev

# 4. 執行資料庫遷移與初始化
php artisan migrate
```

---

*Powered by Edan & Antigravity AI*
