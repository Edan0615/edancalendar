# EDC 技術架構與介面設計手冊 (v1.0)

本文件基於 `project_plan.md`，進一步詳細定義系統中的「房間」(Laravel Blade) 與「家具」(Vue Components) 的配置。

---

## 1. 架構大架構 (The Architecture)
- **Laravel Blade (房間)**: 負責路由導向、基礎 SEO、與 SEO 相關的模型數據注入。
- **Vue Components (家具)**: 負責所有的動態交互、API 請求、GSAP 動畫與 UI 顯示。

---

## 2. 頁面詳細配置 (Pages & Components)

### A. 主控制台 (Dashboard)
- **Blade File:** `resources/views/pages/dashboard.blade.php`
- **主要目的:** 快速掌握當天的所有狀態。
- **家具清單 (Vue Components):**
    1.  `UnifiedCalendar.vue`: 結合 Google Calendar 的 iFrame 與今日重要事件的 Overlay。
    2.  `TodoistBoard.vue`: 顯示三大區塊任務（開發、學業、雜項）。
    3.  `StudyPulse.vue`: 一個極簡的進度條，顯示本週「學習節拍」完成度。
    4.  `QuickGroq.vue`: 儀表板側邊的 AI 碎碎念，根據 Todoist 給予當下的建議。

### B. 學生卡片大廳 (Student Hub)
- **Blade File:** `resources/views/pages/students/index.blade.php`
- **主要目的:** 瀏覽所有學生並快速進入教學空間。
- **家具清單 (Vue Components):**
    1.  `StudentBentoGrid.vue`: 使用 Bento Grid 佈局呈現所有學生。
    2.  `StudentCard.vue`: 珍珠白質感的卡片，具有懸浮發光 (Glow) 效果。
    3.  `SearchBar.vue`: 快速過濾學生姓名或科目。

### C. 個人化教學空間 (Student Workspace)
- **Blade File:** `resources/views/pages/students/show.blade.php`
- **主要目的:** 一站式完成該學生的教學與紀錄任務。
- **家具清單 (Vue Components):**
    1.  `TextbookViewer.vue`: **核心組件**，根據傳入的 `slug` 動態顯示 `public/textbooks/` 下的 HTML 教材。支援全螢幕與目錄切換。
    2.  `ClassroomStatus.vue`: 抓取該生在 Google Classroom 的作業完成狀態。
    3.  `CodeSnippetManager.vue`: 存放並預覽要給該生的範例程式碼。
    4.  `LessonLogger.vue`: 教學完畢後，快速記錄教學重點與進度（連動到資料庫）。

### D. 學習與人生願景 (Study & Vision)
- **Blade File:** `resources/views/pages/study-vision.blade.php`
- **主要目的:** 追蹤長期進度與每日讀書紀錄。
- **家具清單 (Vue Components):**
    1.  `DailyStudyLogger.vue`: 紀錄地點、科目、心得。
    2.  `LifeGoalBoard.vue`: 以卡片形式展示人生目標，並與 Todoist 關鍵任務關連。
    3.  `SubjectHeatmap.vue`: 視覺化展示各科目的讀書分配比例。

---

## 3. 全域組件 (Global Assets)

### 3.1 基礎框架
- `ModernNavbar.vue`: 含玻璃擬態效果，頂部導航。
- `GlassSidebar.vue`: 可摺疊側邊欄，包含主要功能入口。
- `AIChatFloating.vue`: 右下角常駐的 Groq 助手按鈕。

### 3.2 設計規範 (Tailwind Utility)
- **背景層:** `bg-pearl-white` / `bg-glass-blur`
- **邊框層:** `border-matte-gold/20`
- **文字層:** `text-deep-gray` / `text-gold-accent`

---

## 4. 教材顯示機制 (Deep Dive)
教材存放於 `public/textbooks/`，由 Vue 組件 `TextbookViewer.vue` 接管：
```javascript
// TextbookViewer.vue 偽代碼
<template>
  <div class="luxury-frame">
    <iframe :src="'/textbooks/' + student.slug + '/index.html'" class="w-full h-screen border-none"></iframe>
  </div>
</template>
```

---

## 5. 後續里程碑 (Technical Milestones)
1. **[Milestone 1]**: 初始化 Laravel 10 並安裝 **Voyager**, **Laravel UI**。
2. **[Milestone 2]**: 配置 `tailwind.config.js` 定義 "Luxury Pearl White" 色碼。
3. **[Milestone 3]**: 建立 `Student` 與 `StudyLog` 模型。
4. **[Milestone 4]**: 開發 `TextbookViewer` 與 `StudentBentoGrid` 基礎樣式。
