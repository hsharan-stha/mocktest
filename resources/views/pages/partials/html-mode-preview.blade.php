<style>
    .entry-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 380px;
        gap: 16px;
        align-items: start;
    }
    .entry-layout-equal {
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
    }
    .entry-layout-equal .entry-side .html-mode-options {
        grid-template-columns: 1fr 1fr;
    }
    .entry-main {
        min-width: 0;
    }
    .entry-side {
        position: sticky;
        top: 16px;
        max-height: calc(100vh - 32px);
        overflow-y: auto;
        overflow-x: hidden;
        overscroll-behavior: contain;
        scrollbar-gutter: stable;
        -webkit-overflow-scrolling: touch;
    }
    .entry-side .html-mode-options {
        grid-template-columns: 1fr;
    }
    .html-mode-panel {
        border: 1px solid #dbe3f0;
        border-radius: 10px;
        padding: 16px;
        background: #f8fafc;
    }
    .html-mode-panel-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 12px;
        flex-wrap: wrap;
    }
    .html-mode-panel-header h3,
    .html-mode-panel-header h4 {
        margin: 0;
        font-size: 16px;
        font-weight: 600;
        color: #111827;
    }
    .html-mode-toggle {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
        font-weight: 600;
        color: #1f2937;
        cursor: pointer;
        user-select: none;
    }
    .html-mode-toggle input {
        width: 16px;
        height: 16px;
    }
    .html-mode-help {
        margin: 0 0 12px;
        font-size: 13px;
        color: #6b7280;
    }
    .html-mode-item {
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 12px;
        background: #fff;
        margin-bottom: 10px;
    }
    .html-mode-item:last-child {
        margin-bottom: 0;
    }
    .html-mode-label {
        display: block;
        margin-bottom: 4px;
        font-size: 12px;
        font-weight: 700;
        color: #4b5563;
        text-transform: uppercase;
    }
    .html-mode-content {
        color: #111827;
        line-height: 1.6;
        word-break: keep-all;
        overflow-wrap: break-word;
    }
    .html-mode-content img {
        max-width: 100%;
        height: auto;
    }
    .html-mode-options {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
        margin-top: 8px;
    }
    @media (max-width: 1100px) {
        .entry-layout,
        .entry-layout-equal {
            grid-template-columns: 1fr;
        }
        .entry-side {
            position: static;
            max-height: none;
            overflow: visible;
        }
        .entry-layout-equal .entry-side .html-mode-options {
            grid-template-columns: 1fr;
        }
    }
    @media (max-width: 768px) {
        .html-mode-options {
            grid-template-columns: 1fr;
        }
    }
    @media (prefers-color-scheme: dark) {
        .html-mode-panel {
            background: #111827;
            border-color: #4b5563;
        }
        .html-mode-panel-header h3,
        .html-mode-panel-header h4,
        .html-mode-toggle,
        .html-mode-content {
            color: #f9fafb;
        }
        .html-mode-help,
        .html-mode-label {
            color: #d1d5db;
        }
        .html-mode-item {
            background: #1f2937;
            border-color: #4b5563;
        }
    }
</style>

<script>
    window.MocktestHtmlMode = window.MocktestHtmlMode || {
        looksLikeHtml: function(value) {
            return /<\/?[a-z][\s\S]*>/i.test(value || '');
        },
        render: function(element, value, htmlModeOn) {
            if (!element) {
                return;
            }
            const text = value == null ? '' : String(value);
            if (htmlModeOn && this.looksLikeHtml(text)) {
                element.innerHTML = text;
            } else {
                element.textContent = text;
            }
        }
    };
</script>
