<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NATテスト - 試験</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body { 
            font-family: "Shippori Mincho", "Yu Mincho", "YuMincho", "Hiragino Mincho ProN", "MS PMincho", "MS Mincho", serif;
            background-color: #f5f5f5;
            color: #333;
            line-height: 1.6;
            padding: 0;
            margin: 0;
            overflow: hidden;
            height: 100vh;
            height: 100dvh;
        }
        
        /* Layout Container */
        .exam-layout {
            display: flex;
            height: 100vh;
            height: 100dvh;
            overflow: hidden;
        }
        
        /* Sidebar */
        .exam-sidebar {
            width: 180px;
            background-color: #fff;
            border-right: 2px solid #e0e0e0;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            box-shadow: 2px 0 4px rgba(0,0,0,0.1);
            flex-shrink: 0;
            transition: width 0.2s ease;
        }

        .exam-sidebar.collapsed {
            width: 96px;
        }
        
        .sidebar-header {
            padding: 10px 12px;
            border-bottom: 2px solid #0066cc;
            background: linear-gradient(135deg, #0066cc 0%, #0088ff 100%);
            color: white;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 8px;
        }

        .sidebar-header-text {
            min-width: 0;
        }

        .sidebar-toggle {
            flex-shrink: 0;
            width: 28px;
            height: 28px;
            border: 1px solid rgba(255,255,255,0.7);
            border-radius: 4px;
            background: rgba(255,255,255,0.15);
            color: #fff;
            cursor: pointer;
            font-size: 16px;
            line-height: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .exam-sidebar.collapsed .sidebar-header {
            padding: 10px 8px;
            justify-content: center;
        }

        .exam-sidebar.collapsed .sidebar-header-text {
            display: none;
        }

        .exam-sidebar.collapsed .question-type-tabs {
            display: block;
            overflow-y: auto;
            padding: 6px 4px;
        }

        .exam-sidebar.collapsed .type-tab {
            padding: 8px 4px;
            text-align: center;
            font-size: 11px;
            line-height: 1.3;
        }

        .exam-sidebar.collapsed .type-tab > div {
            white-space: normal;
            overflow-wrap: break-word;
            word-break: keep-all;
        }

        .exam-sidebar.collapsed .type-tab > div span,
        .exam-sidebar.collapsed .type-tab-timer {
            display: none;
        }

        .exam-sidebar.collapsed .type-tab-count {
            float: none;
            display: inline-block;
            margin-top: 4px;
        }
        
        .sidebar-title {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 2px;
        }
        
        .sidebar-timer {
            font-size: 12px;
            opacity: 0.9;
        }
        
        .question-type-tabs {
            flex: 1;
            padding: 6px 0;
            overflow: hidden;
        }
        
        .type-tab {
            display: block;
            width: 100%;
            padding: 8px 10px;
            text-align: left;
            background: none;
            border: none;
            border-left: 4px solid transparent;
            cursor: default;
            transition: all 0.2s ease;
            color: #333;
            font-size: 13px;
            font-weight: 500;
        }
        
        .type-tab:hover {
            background-color: transparent;
            border-left-color: transparent;
        }
        
        .type-tab.active {
            background-color: #e3f2fd;
            border-left-color: #0066cc;
            color: #0066cc;
            font-weight: bold;
        }
        
        .type-tab-count {
            float: right;
            background-color: #0066cc;
            color: white;
            padding: 1px 6px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: normal;
        }
        
        .type-tab-timer {
            display: block;
            font-size: 11px;
            color: #666;
            margin-top: 4px;
            font-weight: normal;
        }
        
        .type-tab.active .type-tab-timer {
            color: #0066cc;
        }
        
        .type-tab.active .type-tab-count {
            background-color: #0052a3;
        }
        
        /* Main Content Area */
        .exam-main {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            min-width: 0;
        }
        
        /* Header */
        .exam-header {
            background-color: #fff;
            border-bottom: 3px solid #0066cc;
            padding: 12px 18px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            flex-shrink: 0;
        }
        
        .exam-header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .exam-title {
            font-size: 26px;
            font-weight: bold;
            color: #0066cc;
        }
        
        .timer-display {
            font-size: 24px;
            font-weight: bold;
            color: #d32f2f;
            background-color: #fff3cd;
            padding: 8px 16px;
            border-radius: 5px;
            border: 2px solid #ffc107;
        }
        
        /* Main Container */
        .exam-container {
            flex: 1;
            display: flex;
            flex-direction: column;
            padding: 12px 16px;
            min-height: 0;
        }
        
        
        /* Question Container */
        .question-container {
            background-color: #fff;
            padding: 14px 16px;
            border-radius: 5px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
            min-height: 0;
            max-height: 100%;
        }
        
        .sub-section-group {
            margin-bottom: 30px;
        }
        
        .question-item {
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #e0e0e0;
        }
        
        .question-item:last-child {
            border-bottom: none;
        }
        
        #quiz {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 0;
        }
        
        .question-prompt {
            display: flex;
            align-items: baseline;
            gap: 12px;
            margin-bottom: 12px;
        }

        .question-number {
            flex: none;
            font-size: 36px;
            font-weight: bold;
            color: #0066cc;
        }

        .question-section-header {
            font-size: 40px;
            font-weight: bold;
            margin-bottom: 16px;
        }
        
        .question-text {
            flex: 1;
            min-width: 0;
            font-size: 36px;
            line-height: 1.6;
            color: #333;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }

        .question-text img {
            max-width: 100%;
            width: auto;
            height: auto;
            cursor: zoom-in;
        }
        
        /* Question Media */
        .question-media {
            margin: 12px 0;
            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: flex-start;
            gap: 16px;
            flex-shrink: 0;
            flex-wrap: wrap;
        }
        
        .question-image-container {
            text-align: left;
            margin: 0;
            overflow: hidden;
            max-width: 46%;
            flex: 0 1 46%;
        }
        
        .question-image {
            max-width: 100%;
            max-height: 36vh;
            width: auto;
            height: auto;
            object-fit: contain;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            border: 2px solid #e0e0e0;
            cursor: zoom-in;
        }
        
        .question-audio-container {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            padding: 12px;
            background-color: #f9f9f9;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            margin: 0;
            flex: 1 1 280px;
            min-width: min(100%, 240px);
        }
        
        .audio-player-wrapper {
            display: flex;
            align-items: center;
            gap: 15px;
            width: 100%;
            max-width: none;
        }
        
        .audio-play-button {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, #0066cc 0%, #0088ff 100%);
            border: none;
            color: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            flex-shrink: 0;
            box-shadow: 0 2px 8px rgba(0, 102, 204, 0.3);
        }
        
        .audio-play-button:hover {
            background: linear-gradient(135deg, #0052a3 0%, #0066cc 100%);
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(0, 102, 204, 0.4);
        }
        
        .audio-play-button.playing {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
        }
        
        .audio-play-button svg {
            width: 24px;
            height: 24px;
        }
        
        .audio-player {
            flex: 1;
            height: 40px;
        }
        
        .audio-player audio {
            width: 100%;
            height: 40px;
        }
        
        .audio-label {
            font-size: 14px;
            color: #666;
            font-weight: 500;
            margin-bottom: 8px;
        }
        
        /* Options */
        .options-container {
            margin-top: 15px;
            flex-shrink: 0;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        
        .options-container.two-columns .option-item {
            flex-basis: calc(50% - 5px);
        }

        .options-container.measuring .option-item {
            flex: none;
            width: max-content;
            max-width: none;
        }

        .option-item {
            display: flex;
            align-items: flex-start;
            padding: 12px 15px;
            margin-bottom: 0;
            background-color: #f9f9f9;
            border: 2px solid #e0e0e0;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.2s ease, border-color 0.2s ease;
            flex: 1 1 calc(25% - 10px);
            min-width: min(100%, 180px);
            max-width: 100%;
            overflow: hidden;
        }
        
        .option-item:hover {
            background-color: #f0f7ff;
            border-color: #0066cc;
        }
        
        .option-item.selected {
            background-color: #e3f2fd;
            border-color: #0066cc;
            box-shadow: inset 0 0 0 1px #0066cc;
        }
        
        .option-label {
            font-weight: bold;
            color: #0066cc;
            margin-right: 15px;
            min-width: 30px;
            font-size: 18px;
        }
        
        .option-text {
            flex: 1 1 auto;
            min-width: 0;
            max-width: 100%;
            font-size: 28px;
            color: #333;
            line-height: 1.4;
            white-space: normal;
            overflow-wrap: break-word;
            word-wrap: break-word;
            word-break: keep-all;
            line-break: strict;
            hyphens: none;
        }

        .option-text,
        .option-text * {
            white-space: normal !important;
            overflow-wrap: break-word;
            word-wrap: break-word;
            word-break: keep-all;
            line-break: strict;
            hyphens: none;
            max-width: 100%;
        }

        .option-text img {
            max-width: 100%;
            width: auto;
            height: auto;
            vertical-align: middle;
            cursor: zoom-in;
        }

        .option-text p,
        .option-text div {
            margin: 0;
        }
        
        /* Navigation */
        .navigation-section {
            background-color: #fff;
            padding: 12px 18px;
            border-radius: 5px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            flex-shrink: 0;
            margin-top: 15px;
            position: sticky;
            bottom: 0;
            z-index: 10;
        }

        #question-indicator {
            font-size: 22px;
            font-weight: bold;
            color: #666;
        }
        
        .nav-button {
            padding: 14px 32px;
            font-size: 22px;
            font-weight: bold;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
            display: inline-block;
        }
        
        .nav-button:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        
        .btn-previous {
            background-color: #6c757d;
            color: #fff;
        }
        
        .btn-previous:hover:not(:disabled) {
            background-color: #5a6268;
        }
        
        .btn-next {
            background-color: #0066cc;
            color: #fff;
        }
        
        .btn-next:hover:not(:disabled) {
            background-color: #0052a3;
        }
        
        .btn-submit {
            background-color: #28a745;
            color: #fff;
        }
        
        .btn-submit:hover:not(:disabled) {
            background-color: #218838;
        }
        
        /* Result Page */
        /* #result {
            display: none;
        } */
        
        #result {
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
        }
        
        .result-container {
            background-color: #fff;
            padding: 40px;
            border-radius: 5px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            text-align: center;
            min-height: 100%;
        }
        
        .result-header {
            margin-bottom: 30px;
        }
        
        .result-title {
            font-size: 32px;
            font-weight: bold;
            color: #0066cc;
            margin-bottom: 10px;
        }
        
        .result-score {
            font-size: 72px;
            font-weight: bold;
            color: #0066cc;
            margin: 20px 0;
        }
        
        .result-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }
        
        .stat-box {
            background-color: #f9f9f9;
            padding: 20px;
            border-radius: 5px;
            border: 2px solid #e0e0e0;
        }
        
        .stat-value {
            font-size: 36px;
            font-weight: bold;
            color: #0066cc;
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 14px;
            color: #666;
        }
        
        .stat-correct .stat-value {
            color: #28a745;
        }
        
        .stat-incorrect .stat-value {
            color: #dc3545;
        }
        
        .result-actions {
            margin-top: 40px;
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        /* Incorrect Answers Section */
        .incorrect-answers-section {
            margin-top: 40px;
            text-align: left;
        }
        
        .incorrect-answers-title {
            font-size: 24px;
            font-weight: bold;
            color: #dc3545;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 3px solid #dc3545;
        }
        
        .incorrect-answer-item {
            background-color: #fff5f5;
            border: 2px solid #fecaca;
            border-left: 5px solid #dc3545;
            border-radius: 5px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .incorrect-question-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
            flex-wrap: wrap;
            gap: 10px;
        }
        
        .incorrect-question-number {
            font-size: 18px;
            font-weight: bold;
            color: #dc3545;
        }
        
        .incorrect-question-text {
            font-size: 18px;
            color: #333;
            line-height: 1.6;
            flex: 1;
            min-width: 200px;
        }

        .incorrect-question-media {
            margin: 12px 0 4px;
        }

        .incorrect-question-media .question-image {
            max-height: 240px;
        }
        
        .answer-comparison {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 15px;
        }
        
        .answer-box {
            padding: 15px;
            border-radius: 5px;
        }
        
        .your-answer-box {
            background-color: #fee2e2;
            border: 2px solid #dc3545;
        }
        
        .correct-answer-box {
            background-color: #d1fae5;
            border: 2px solid #10b981;
        }
        
        .answer-label {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 8px;
            text-transform: uppercase;
        }
        
        .your-answer-label {
            color: #dc3545;
        }
        
        .correct-answer-label {
            color: #10b981;
        }
        
        .answer-value {
            font-size: 16px;
            color: #333;
            font-weight: 500;
            white-space: normal;
            overflow-wrap: break-word;
            word-wrap: break-word;
            word-break: keep-all;
            line-break: strict;
            hyphens: none;
        }

        .answer-value img {
            max-width: 100%;
            height: auto;
            cursor: zoom-in;
        }

        .image-dialog {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 11000;
            background: rgba(0, 0, 0, 0.82);
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .image-dialog.open {
            display: flex;
        }

        .image-dialog img {
            max-width: 95vw;
            max-height: 90vh;
            width: auto;
            height: auto;
            object-fit: contain;
            border-radius: 8px;
            background: #fff;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.4);
        }

        .image-dialog-close {
            position: absolute;
            top: 12px;
            right: 16px;
            width: 44px;
            height: 44px;
            border: none;
            border-radius: 50%;
            background: #fff;
            color: #222;
            font-size: 28px;
            line-height: 1;
            cursor: pointer;
        }
        
        .no-incorrect {
            text-align: center;
            padding: 40px;
            color: #666;
            font-size: 18px;
        }
        
        .hidden {
            display: none !important;
        }
        
        @media (max-width: 768px) {
            .answer-comparison {
                grid-template-columns: 1fr;
            }
        }
        
        /* Tablet */
        @media (max-width: 1024px) {
            .exam-sidebar {
                width: 150px;
            }

            .exam-sidebar.collapsed {
                width: 88px;
            }

            .exam-title {
                font-size: 22px;
            }

            .timer-display {
                font-size: 20px;
                padding: 6px 12px;
            }

            .question-number {
                font-size: 28px;
            }

            .question-section-header {
                font-size: 30px;
            }

            .question-text {
                font-size: 26px;
            }

            .option-text {
                font-size: 22px;
            }

            .option-item {
                flex: 1 1 calc(50% - 10px);
            }

            .question-image {
                max-height: 32vh;
            }

            .nav-button {
                font-size: 18px;
                padding: 12px 22px;
            }

            #question-indicator {
                font-size: 18px;
            }
        }

        /* Phone */
        @media (max-width: 768px) {
            .exam-layout {
                flex-direction: column;
            }
            
            .exam-sidebar,
            .exam-sidebar.collapsed {
                width: 100%;
                max-height: none;
                overflow: visible;
                border-right: none;
                border-bottom: 2px solid #e0e0e0;
            }

            .exam-sidebar.collapsed .sidebar-header-text {
                display: block;
            }

            .exam-sidebar.collapsed .question-type-tabs {
                display: flex;
            }

            .exam-sidebar.collapsed .type-tab {
                text-align: left;
                font-size: 13px;
                padding: 8px 12px;
            }

            .exam-sidebar.collapsed .type-tab > div span,
            .exam-sidebar.collapsed .type-tab-timer {
                display: inline;
            }

            .exam-sidebar.collapsed .type-tab-timer {
                display: none;
            }

            .exam-sidebar.collapsed .type-tab-count {
                float: none;
                margin-left: 6px;
                margin-top: 0;
            }

            .exam-sidebar.collapsed .sidebar-header {
                justify-content: space-between;
                padding: 8px 12px;
            }

            .sidebar-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 8px 12px;
            }

            .sidebar-title {
                margin-bottom: 0;
            }
            
            .question-type-tabs {
                display: flex;
                overflow-x: auto;
                overflow-y: hidden;
                flex-wrap: nowrap;
                padding: 8px;
                gap: 6px;
                -webkit-overflow-scrolling: touch;
            }
            
            .type-tab {
                min-width: max-content;
                width: auto;
                white-space: nowrap;
                border-left: none;
                border-bottom: 3px solid transparent;
                padding: 8px 12px;
                background-color: #f7f9fc;
                border-radius: 6px;
            }

            .type-tab:hover {
                border-left-color: transparent;
                border-bottom-color: transparent;
                background-color: #f7f9fc;
            }

            .type-tab.active {
                border-left-color: transparent;
                border-bottom-color: #0066cc;
            }

            .type-tab-count {
                float: none;
                margin-left: 6px;
            }

            .type-tab-timer {
                display: none;
            }

            .exam-header {
                padding: 10px 12px;
            }
            
            .exam-header-content {
                flex-direction: row;
                justify-content: space-between;
                text-align: left;
                gap: 8px;
            }

            .exam-title {
                font-size: 18px;
            }

            .timer-display {
                font-size: 16px;
                padding: 4px 8px;
            }

            .exam-container {
                padding: 8px;
            }
            
            .question-container {
                padding: 12px;
            }

            .question-number {
                font-size: 22px;
            }

            .question-section-header {
                font-size: 22px;
                margin-bottom: 10px;
            }
            
            .question-text {
                font-size: 20px;
                line-height: 1.45;
            }
            
            .option-text {
                font-size: 18px;
            }

            .option-item {
                flex: 1 1 100%;
                min-width: 100%;
                padding: 10px 12px;
            }

            .option-label {
                font-size: 16px;
                margin-right: 8px;
                min-width: 22px;
            }

            .question-media {
                flex-direction: column;
                align-items: stretch;
                gap: 10px;
            }

            .question-image-container,
            .question-audio-container {
                max-width: 100%;
                flex: 1 1 100%;
                min-width: 0;
            }

            .question-image-container {
                text-align: center;
            }

            .question-image {
                max-height: 28vh;
                max-width: 100%;
            }

            .audio-play-button {
                width: 42px;
                height: 42px;
            }

            .audio-player-wrapper {
                gap: 10px;
            }
            
            .navigation-section {
                flex-direction: row;
                flex-wrap: wrap;
                padding: 10px;
                margin-top: 8px;
                gap: 8px;
            }

            #question-indicator {
                order: -1;
                width: 100%;
                text-align: center;
                font-size: 16px;
            }
            
            .nav-button {
                flex: 1 1 calc(50% - 8px);
                width: auto;
                font-size: 16px;
                padding: 10px 12px;
            }

            .result-container {
                padding: 20px 12px;
            }

            .result-title {
                font-size: 24px;
            }

            .result-score {
                font-size: 48px;
            }

            .examinee-modal-content {
                margin: 8% auto;
                padding: 18px;
                width: 94%;
            }

            .examinee-modal-header {
                font-size: 22px;
            }

            .examinee-form-group label,
            .examinee-form-group input,
            .examinee-form-group textarea,
            .btn-start-exam {
                font-size: 16px;
            }
        }

        @media (max-width: 480px) {
            .question-text {
                font-size: 18px;
            }

            .option-text {
                font-size: 16px;
            }

            .question-image {
                max-height: 24vh;
            }

            .nav-button {
                flex: 1 1 100%;
            }
        }

        .examinee-modal {
            display: none;
            position: fixed;
            z-index: 10000;
            inset: 0;
            width: 100%;
            height: 100%;
            padding: 1px 0;
            background-color: rgba(0, 0, 0, 0.7);
            overflow: auto;
        }

        .examinee-modal-content {
            background-color: #fff;
            margin: 5% auto;
            padding: 30px;
            border: 1px solid #ddd;
            width: 90%;
            max-width: 680px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .examinee-modal-header {
            font-size: 30px;
            font-weight: bold;
            margin-bottom: 20px;
            color: #2d3748;
            border-bottom: 2px solid #F79D52;
            padding-bottom: 10px;
        }

        .examinee-form-group {
            margin-bottom: 20px;
        }

        .examinee-form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            font-size: 20px;
            color: #333;
        }

        .examinee-form-group input,
        .examinee-form-group textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 4px;
            font-size: 18px;
            transition: border-color 0.2s;
        }

        .examinee-form-group input:focus,
        .examinee-form-group textarea:focus {
            outline: none;
            border-color: #F79D52;
        }

        .examinee-form-group textarea {
            resize: vertical;
            min-height: 80px;
        }

        .examinee-modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 30px;
        }

        .btn-start-exam {
            background-color: #F79D52;
            color: #fff;
            padding: 14px 32px;
            border: none;
            border-radius: 4px;
            font-size: 20px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .btn-start-exam:hover {
            background-color: #e08b3d;
        }

        .btn-start-exam:disabled {
            background-color: #ccc;
            cursor: not-allowed;
        }
    </style>
</head>
<body>
    <div id="imageDialog" class="image-dialog" role="dialog" aria-modal="true" aria-label="画像を拡大表示">
        <button type="button" class="image-dialog-close" id="imageDialogClose" aria-label="画像を閉じる">&times;</button>
        <img id="imageDialogImg" alt="問題画像">
    </div>

    <div id="examineeModal" class="examinee-modal" style="display: block;" role="dialog" aria-modal="true" aria-labelledby="examineeModalTitle">
        <div class="examinee-modal-content">
            <div id="examineeModalTitle" class="examinee-modal-header">受験者情報</div>
            <form id="examineeForm">
                <div class="examinee-form-group">
                    <label for="examinee_name">氏名 <span style="color: red;">*</span></label>
                    <input type="text" id="examinee_name" name="examinee_name" required>
                </div>
                <div class="examinee-form-group">
                    <label for="examinee_email">メールアドレス <span style="color: red;">*</span></label>
                    <input type="email" id="examinee_email" name="examinee_email" required>
                </div>
                <div class="examinee-form-group">
                    <label for="examinee_phone">電話番号</label>
                    <input type="text" id="examinee_phone" name="examinee_phone">
                </div>
                <div class="examinee-form-group">
                    <label for="examinee_notes">備考</label>
                    <textarea id="examinee_notes" name="examinee_notes" placeholder="その他の情報があれば入力してください"></textarea>
                </div>
                <div class="examinee-modal-actions">
                    <button type="submit" class="btn-start-exam" id="btnStartExam">試験を開始</button>
                </div>
            </form>
        </div>
    </div>

    <div class="exam-layout" id="examLayout" style="display: none;">
        <!-- Sidebar -->
        <div class="exam-sidebar collapsed" id="examSidebar">
            <div class="sidebar-header">
                <div class="sidebar-header-text">
                    <div class="sidebar-title">問題タイプ</div>
                    <div class="sidebar-timer" id="sidebar-timer">残り時間: 20:00</div>
                </div>
                <button type="button" class="sidebar-toggle" id="sidebarToggle" aria-expanded="false" aria-controls="questionTypeTabs" title="問題タイプを開く">☰</button>
            </div>
            <div class="question-type-tabs" id="questionTypeTabs">
                @php
                    $toJapaneseLabel = function ($name) {
                        $label = trim((string) $name);
                        if ($label === '') {
                            return $label;
                        }
                        $label = preg_replace('/listening/i', '聴解', $label);
                        $label = preg_replace('/listen/i', '聴解', $label);
                        $label = preg_replace('/vocabulary/i', '文字・語彙', $label);
                        $label = preg_replace('/reading/i', '読解', $label);
                        $label = preg_replace('/grammar/i', '文法', $label);
                        $label = preg_replace('/kanji/i', '漢字', $label);
                        $label = preg_replace('/\s+/', ' ', $label);
                        $label = preg_replace('/([A-Za-z0-9])([\x{3040}-\x{30ff}\x{4e00}-\x{9faf}])/u', '$1 $2', $label);
                        return trim($label);
                    };
                @endphp
                @foreach ($questionsByType as $index => $typeGroup)
                    @php
                        $typeLabel = $toJapaneseLabel($typeGroup['type']->type);
                    @endphp
                    <button type="button" class="type-tab {{ $index === 0 ? 'active' : '' }}" 
                            data-type="{{ $typeGroup['type']->id }}"
                            data-timer="{{ $typeGroup['type']->timer ?? '' }}"
                            title="{{ $typeLabel }}"
                            tabindex="-1"
                            aria-disabled="true">
                        <div>
                            {{ $typeLabel }}
                            @if(count($typeGroup['sub_sections']) > 0)
                                <span style="font-size: 11px; color: #999; font-weight: normal;">
                                    ({{ count($typeGroup['sub_sections']) }}セクション)
                                </span>
                            @endif
                        </div>
                        <span class="type-tab-count">{{ count($typeGroup['pages']) }}</span>
                        @if($typeGroup['type']->timer)
                            <span class="type-tab-timer" id="type-timer-{{ $typeGroup['type']->id }}">タイマー: {{ $typeGroup['type']->timer }}:00</span>
                        @endif
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Main Content -->
        <div class="exam-main">
            <!-- Header -->
            <div class="exam-header">
                <div class="exam-header-content">
                    <div class="exam-title">NATテスト - 試験</div>
                    <div class="timer-display" id="timer">残り時間: 20:00</div>
                </div>
            </div>

            <!-- Main Container -->
            <div class="exam-container">
        <!-- Question Container -->
        <div id="quiz">
            @php
                $globalIndex = 0;
                $isHiddenOption = function ($text) {
                    $plain = trim(html_entity_decode(strip_tags((string) $text), ENT_QUOTES, 'UTF-8'));
                    return $plain === '' || $plain === '-';
                };
            @endphp
            @foreach ($questionsByType as $typeGroup)
                @php
                    $typeQuestionNumber = 1;
                @endphp
                @foreach ($typeGroup['sub_sections'] as $subSectionGroup)
                    @php
                        // For NAT Test category: Always group questions based on sub-section count or question type count
                        // Display questions per page as per count in sub-section or question type
                        $subSection = $subSectionGroup['sub_section'];
                        $subSectionPages = $subSectionGroup['pages'];
                        $shouldGroupOnSamePage = true;
                    @endphp
                    
                    @if($shouldGroupOnSamePage)
                        {{-- Display all questions from this sub-section on the same page --}}
                        <div class="question-container quiz-question hidden sub-section-group"
                             data-type="{{ $typeGroup['type']->id }}"
                             data-timer="{{ $typeGroup['type']->timer ?? '' }}"
                             data-sub-section="{{ $subSection ? $subSection->id : 'none' }}">
                            @if($subSection)
                                <div class="question-section-header">
                                    {{ $toJapaneseLabel($subSection->name) }}
                                    @if(isset($subSectionGroup['chunk_index']) && $subSectionGroup['chunk_index'] > 0)
                                        <span style="font-size: 14px; font-weight: normal; color: #666;">({{ $subSectionGroup['chunk_index'] + 1 }}ページ)</span>
                                    @endif
                                </div>
                            @endif
                            
                            @foreach ($subSectionPages as $page)
                                @php
                                    $questionNumber = $page->listening_number ?? $typeQuestionNumber++;
                                @endphp
                                <div class="question-item"
                                     data-id="{{ $page->id }}"
                                     data-correct="{{ $page->shuffled_correct_answer ?? $page->correct_answer }}"
                                     data-index="{{ $globalIndex }}"
                                     data-question-number="{{ $questionNumber }}">
                                    <div class="question-prompt">
                                        <div class="question-number">{{ $questionNumber }})</div>
                                        <div class="question-text">{!! $page->question !!}</div>
                                    </div>
                                    
                                    <!-- Question Media (Image and Audio) -->
                                    @if($page->page_image || $page->page_html)
                                    <div class="question-media">
                                        @if($page->page_image)
                                            <div class="question-image-container">
                                                <img src="{{ asset($page->page_image) }}" 
                                                     alt="問題画像" 
                                                     class="question-image"
                                                     onerror="this.style.display='none';">
                                            </div>
                                        @endif
                                        
                                        @if($page->page_html)
                                            <div class="question-audio-container">
                                                <div class="audio-player-wrapper">
                                                    <button type="button" 
                                                            class="audio-play-button" 
                                                            onclick="toggleAudio('audio-player-{{ $page->id }}', this)"
                                                            aria-label="音声を再生"
                                                            id="audio-btn-{{ $page->id }}">
                                                        <svg id="play-icon-{{ $page->id }}" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                        </svg>
                                                        <svg id="pause-icon-{{ $page->id }}" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display: none;">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 9v6m4-6v6m7-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                        </svg>
                                                    </button>
                                                    <div style="flex: 1;">
                                                        <div class="audio-label">音声を聞いてください</div>
                                                        <div class="audio-player">
                                                            <audio id="audio-player-{{ $page->id }}" 
                                                                   controls
                                                                   preload="none"
                                                                   style="width: 100%; height: 40px;"
                                                                   onplay="updatePlayButton('{{ $page->id }}', true)"
                                                                   onpause="updatePlayButton('{{ $page->id }}', false)"
                                                                   onended="resetAudioButton('{{ $page->id }}')">
                                                                <source src="{{ asset($page->page_html) }}" type="audio/mpeg">
                                                                <source src="{{ asset($page->page_html) }}" type="audio/wav">
                                                                <source src="{{ asset($page->page_html) }}" type="audio/ogg">
                                                                お使いのブラウザは音声再生に対応していません。
                                                            </audio>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                    @endif
                                    
                                    <div class="options-container">
                                        @php
                                            $shuffledOptions = [];
                                            foreach ([1, 2, 3, 4] as $optionNumber) {
                                                $optionText = trim($page->{'shuffled_option'.$optionNumber} ?? '');
                                                if (!$isHiddenOption($optionText)) {
                                                    $shuffledOptions[] = ['value' => $optionNumber, 'text' => $optionText];
                                                }
                                            }
                                        @endphp
                                        @if(count($shuffledOptions) > 0)
                                            @foreach ($shuffledOptions as $i => $option)
                                                <div class="option-item" data-value="{{ $option['value'] }}">
                                                    <span class="option-label">{{ chr(65 + $i) }}.</span>
                                                    <span class="option-text">{!! $option['text'] !!}</span>
                                                </div>
                                            @endforeach
                                        @endif
                                    </div>
                                </div>
                                @php
                                    $globalIndex++;
                                @endphp
                            @endforeach
                        </div>
                    @else
                        {{-- Display questions individually (one per page) --}}
                        @foreach ($subSectionPages as $page)
                            @php
                                $questionNumber = $page->listening_number ?? $typeQuestionNumber++;
                            @endphp
                            <div class="question-container quiz-question hidden"
                                 data-id="{{ $page->id }}"
                                 data-correct="{{ $page->shuffled_correct_answer ?? $page->correct_answer }}"
                                 data-index="{{ $globalIndex }}"
                                 data-question-number="{{ $questionNumber }}"
                                 data-type="{{ $typeGroup['type']->id }}"
                                 data-timer="{{ $typeGroup['type']->timer ?? '' }}">
                                @if($subSection)
                                    @php
                                        $isFirst = ($page === reset($subSectionPages));
                                    @endphp
                                    @if($isFirst)
                                        <div class="question-section-header">{{ $toJapaneseLabel($subSection->name) }}</div>
                                    @endif
                                @endif
                                <div class="question-prompt">
                                    <div class="question-number">{{ $questionNumber }})</div>
                                    <div class="question-text">{!! $page->question !!}</div>
                                </div>
                                
                                <!-- Question Media (Image and Audio) -->
                                @if($page->page_image || $page->page_html)
                                <div class="question-media">
                                    @if($page->page_image)
                                        <div class="question-image-container">
                                            <img src="{{ asset($page->page_image) }}" 
                                                 alt="問題画像" 
                                                 class="question-image"
                                                 onerror="this.style.display='none';">
                                        </div>
                                    @endif
                                    
                                    @if($page->page_html)
                                        <div class="question-audio-container">
                                            <div class="audio-player-wrapper">
                                                <button type="button" 
                                                        class="audio-play-button" 
                                                        onclick="toggleAudio('audio-player-{{ $page->id }}', this)"
                                                        aria-label="音声を再生"
                                                        id="audio-btn-{{ $page->id }}">
                                                    <svg id="play-icon-{{ $page->id }}" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                    <svg id="pause-icon-{{ $page->id }}" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display: none;">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 9v6m4-6v6m7-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                        </button>
                                                <div style="flex: 1;">
                                                    <div class="audio-label">音声を聞いてください</div>
                                                    <div class="audio-player">
                                                        <audio id="audio-player-{{ $page->id }}" 
                                                               controls
                                                               preload="none"
                                                               style="width: 100%; height: 40px;"
                                                               onplay="updatePlayButton('{{ $page->id }}', true)"
                                                               onpause="updatePlayButton('{{ $page->id }}', false)"
                                                               onended="resetAudioButton('{{ $page->id }}')">
                                                            <source src="{{ asset($page->page_html) }}" type="audio/mpeg">
                                                            <source src="{{ asset($page->page_html) }}" type="audio/wav">
                                                            <source src="{{ asset($page->page_html) }}" type="audio/ogg">
                                                            お使いのブラウザは音声再生に対応していません。
                                                        </audio>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                                @endif
                                
                                <div class="options-container">
                                    @php
                                        $shuffledOptions = [];
                                        foreach ([1, 2, 3, 4] as $optionNumber) {
                                            $optionText = trim($page->{'shuffled_option'.$optionNumber} ?? '');
                                            if (!$isHiddenOption($optionText)) {
                                                $shuffledOptions[] = ['value' => $optionNumber, 'text' => $optionText];
                                            }
                                        }
                                    @endphp
                                    @if(count($shuffledOptions) > 0)
                                        @foreach ($shuffledOptions as $i => $option)
                                            <div class="option-item" data-value="{{ $option['value'] }}">
                                                <span class="option-label">{{ chr(65 + $i) }}.</span>
                                                <span class="option-text">{!! $option['text'] !!}</span>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                            @php
                                $globalIndex++;
                            @endphp
                        @endforeach
                    @endif
                @endforeach
            @endforeach
        </div>

        <!-- Navigation Section -->
        <div class="navigation-section">
            <button class="nav-button btn-previous" id="btn-previous" onclick="previousQuestion()" disabled>前へ</button>
            <div id="question-indicator">
                1ページ
            </div>
            <button class="nav-button btn-next" id="btn-next" onclick="nextQuestion()">次へ</button>
            <button class="nav-button btn-submit hidden" id="btn-submit" onclick="submitExam()">試験を提出</button>
        </div>

        <!-- Result Section -->
        <div id="result" class="hidden">
            <div class="result-container">
                <div class="result-header">
                    <div class="result-title">試験が終了しました</div>
                </div>
                <div class="result-score" id="result-score">0%</div>
                <div class="result-stats">
                    <div class="stat-box">
                        <div class="stat-value" id="stat-total">0</div>
                        <div class="stat-label">問題数</div>
                    </div>
                    <div class="stat-box stat-correct">
                        <div class="stat-value" id="stat-correct">0</div>
                        <div class="stat-label">正解</div>
                    </div>
                    <div class="stat-box stat-incorrect">
                        <div class="stat-value" id="stat-incorrect">0</div>
                        <div class="stat-label">不正解</div>
                    </div>
                </div>
                
                <!-- Incorrect Answers Section -->
                <div class="incorrect-answers-section" id="incorrect-answers-section" style="display: none;">
                    <div class="incorrect-answers-title">不正解の確認</div>
                    <div id="incorrect-answers-list"></div>
                </div>
                
                <div class="result-actions">
                    <a href="{{ route('library.index') }}" class="nav-button btn-next">ライブラリに戻る</a>
                    <a href="{{ route('reader.read', ['book_id' => $book_id]) }}" class="nav-button btn-submit">もう一度受験</a>
                </div>
            </div>
        </div>
    </div>
    </div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const optionGroups = document.querySelectorAll('.options-container');
    const groupWidths = new WeakMap();

    function layoutOptions(group) {
        const width = group.clientWidth;
        groupWidths.set(group, width);
        if (!width || group.children.length !== 4) return;

        // Measure unwrapped answers with their actual fonts, labels and padding.
        group.classList.add('measuring');
        const gap = parseFloat(getComputedStyle(group).columnGap);
        const available = (width - 3 * gap) / 4;
        const needsTwoRows = Array.from(group.children).some(
            item => item.getBoundingClientRect().width > available
        );
        group.classList.remove('measuring');
        group.classList.toggle('two-columns', needsTwoRows);
    }

    const optionObserver = new ResizeObserver(entries => {
        for (const { target } of entries) {
            if (groupWidths.get(target) !== target.clientWidth) layoutOptions(target);
        }
    });
    optionGroups.forEach(group => {
        optionObserver.observe(group);
        group.addEventListener('load', () => layoutOptions(group), true);
    });
    window.addEventListener('resize', () => optionGroups.forEach(layoutOptions));
    document.fonts.ready.then(() => optionGroups.forEach(layoutOptions));

    const questions = document.querySelectorAll(".quiz-question");
    const timerEl = document.getElementById("timer");
    const resultEl = document.getElementById("result");

    // Get all individual question items (including those in grouped containers)
    const allQuestionItems = [];
    questions.forEach((q) => {
        // Check if this is a grouped container
        if (q.classList.contains('sub-section-group')) {
            // Get all question items within this group
            const items = q.querySelectorAll('.question-item');
            items.forEach(item => allQuestionItems.push(item));
        } else {
            // Standalone question container
            allQuestionItems.push(q);
        }
    });
    const totalQuestions = allQuestionItems.length;
    
    // State
    let current = 0;
    let score = 0;
    let answers = {}; // Store user answers: {questionIndex: selectedValue}
    let examStarted = false;
    let examSubmitted = false;
    let examAttemptId = null;
    let timerIntervalId = null;
    let timeSpentByType = {};
    let typeStartTimes = {};

    // Track current question type for timer switching
    let currentQuestionTypeId = null;

    // Per-question-type timer setup
    const questionTypeTimers = {};
    const questionTypeStartTimes = {};
    
    // Initialize timers for each question type
    questions.forEach((q) => {
        const typeId = q.dataset.type;
        const timerMinutes = parseInt(q.dataset.timer) || null;
        
        if (timerMinutes && !questionTypeTimers[typeId]) {
            questionTypeTimers[typeId] = timerMinutes * 60 * 1000; // Convert to milliseconds
        }
    });
    
    // Global timer fallback (20 mins) - fresh start each time
    const totalTime = 20 * 60 * 1000;
    let startTime = 0;
    
    // Reset answers on fresh start
    localStorage.removeItem("answers");
    answers = {};

    function recordCurrentTypeTime() {
        if (!currentQuestionTypeId || !typeStartTimes[currentQuestionTypeId]) {
            return;
        }

        const elapsed = Date.now() - typeStartTimes[currentQuestionTypeId];
        timeSpentByType[currentQuestionTypeId] = (timeSpentByType[currentQuestionTypeId] || 0) + elapsed;
        typeStartTimes[currentQuestionTypeId] = Date.now();
    }

    function showQuestion(index) {
        const questionType = questions[index] ? questions[index].dataset.type : null;
        if (currentQuestionTypeId && currentQuestionTypeId !== questionType) {
            recordCurrentTypeTime();
        }

        // Hide all questions
        questions.forEach((q, i) => {
            q.classList.toggle("hidden", i !== index);
        });
        
        // Show current question
        if (questions[index]) {
            // Check if we're switching to a different question type
            if (currentQuestionTypeId !== questionType) {
                currentQuestionTypeId = questionType;
                typeStartTimes[questionType] = Date.now();
                
                // Get timer for this question type
                const typeTimerMinutes = parseInt(questions[index].dataset.timer) || null;
                
                if (typeTimerMinutes) {
                    // Initialize or reset timer for this question type
                    if (!questionTypeTimers[questionType]) {
                        questionTypeTimers[questionType] = typeTimerMinutes * 60 * 1000;
                    }
                    // Reset timer start time when switching to this question type
                    questionTypeStartTimes[questionType] = Date.now();
                    localStorage.setItem(`quizStartTime_${questionType}`, questionTypeStartTimes[questionType]);
                }
            }
            
            // Update active tab in sidebar
            updateActiveTab(questionType);
            
            // Update timer display for current question type
            updateTimerForQuestionType(questionType);
        }
        
        // Update question indicator
        updateQuestionIndicator(index);
        
        // Update navigation buttons
        updateNavigationButtons(index);
        
        // Restore selected answer if exists
        restoreSelectedAnswer(index);
    }
    
    function updateTimerForQuestionType(typeId) {
        if (!examStarted || examSubmitted) {
            return;
        }

        const timerMinutes = questionTypeTimers[typeId] ? questionTypeTimers[typeId] / 60000 : null;
        
        if (timerMinutes) {
            // Use per-question-type timer
            const startTime = parseInt(localStorage.getItem(`quizStartTime_${typeId}`)) || questionTypeStartTimes[typeId];
            const elapsed = Date.now() - startTime;
            const remaining = questionTypeTimers[typeId] - elapsed;
            
            if (remaining <= 0) {
                // Timer expired for this question type
                submitExam(true);
                return;
            }
            
            const timeStr = formatTime(remaining);
            timerEl.textContent = `残り時間: ${timeStr}`;
            
            // Update sidebar timer for this type
            const typeTimerEl = document.getElementById(`type-timer-${typeId}`);
            if (typeTimerEl) {
                typeTimerEl.textContent = `タイマー: ${timeStr}`;
            }
        } else {
            // Use global timer
            const elapsed = Date.now() - startTime;
            const remaining = totalTime - elapsed;
            
            if (remaining <= 0) {
                submitExam(true);
                return;
            }
            
            const timeStr = formatTime(remaining);
            timerEl.textContent = `残り時間: ${timeStr}`;
        }
        
        // Update sidebar timer
        const sidebarTimer = document.getElementById('sidebar-timer');
        if (sidebarTimer) {
            sidebarTimer.textContent = timerEl.textContent;
        }
    }
    
    function updateQuestionIndicator(index) {
        // Show current page number and total pages (question containers)
        const totalPages = questions.length;
        document.getElementById("question-indicator").textContent = `${index + 1} / ${totalPages}ページ`;
    }
    
    function updateActiveTab(typeId) {
        document.querySelectorAll('.type-tab').forEach(tab => {
            tab.classList.remove('active');
            if (tab.dataset.type == typeId) {
                tab.classList.add('active');
            }
        });
    }
    
    function switchToQuestionType(typeId) {
        // Sidebar is display-only. Question types change only with Next.
        return;
    }

    function isSameQuestionType(indexA, indexB) {
        if (!questions[indexA] || !questions[indexB]) {
            return false;
        }
        return questions[indexA].dataset.type == questions[indexB].dataset.type;
    }
    
    function updateNavigationButtons(index) {
        const btnPrevious = document.getElementById("btn-previous");
        const btnNext = document.getElementById("btn-next");
        const btnSubmit = document.getElementById("btn-submit");
        
        // Use questions.length (number of question containers/pages) instead of totalQuestions
        const totalPages = questions.length;
        
        btnPrevious.disabled = index === 0 || !isSameQuestionType(index, index - 1);
        
        if (index === totalPages - 1) {
            btnNext.classList.add("hidden");
            btnSubmit.classList.remove("hidden");
        } else {
            btnNext.classList.remove("hidden");
            btnSubmit.classList.add("hidden");
        }
    }
    
    function restoreSelectedAnswer(index) {
        const question = questions[index];
        if (!question) {
            return;
        }

        const questionItems = question.classList.contains('sub-section-group')
            ? question.querySelectorAll('.question-item')
            : [question];

        questionItems.forEach((questionItem) => {
            const questionIndex = parseInt(questionItem.dataset.index);
            const selectedValue = Number.isInteger(questionIndex) ? answers[questionIndex] : null;

            questionItem.querySelectorAll(".option-item").forEach(item => {
                item.classList.remove("selected");
            });

            if (selectedValue) {
                const selectedOption = questionItem.querySelector(`[data-value="${selectedValue}"]`);
                if (selectedOption) {
                    selectedOption.classList.add("selected");
                }
            }
        });
    }
    
    function selectAnswer(questionIndex, value) {
        answers[questionIndex] = value;
        localStorage.setItem("answers", JSON.stringify(answers));
        
        // Update visual selection - use allQuestionItems instead of questions
        const questionItem = allQuestionItems[questionIndex];
        if (questionItem) {
            // Remove selected class from all options first
            questionItem.querySelectorAll(".option-item").forEach(item => {
                item.classList.remove("selected");
            });
            // Add selected class to the clicked option
            questionItem.querySelectorAll(".option-item").forEach(item => {
                if (item.dataset.value == value) {
                    item.classList.add("selected");
                }
            });
        }
    }
    
    function previousQuestion() {
        if (current > 0 && isSameQuestionType(current, current - 1)) {
            current--;
            showQuestion(current);
        }
    }
    
    function nextQuestion() {
        // Use questions.length (number of question containers/pages) instead of totalQuestions
        if (current < questions.length - 1) {
            current++;
            showQuestion(current);
        }
    }
    
    async function submitExam(skipConfirm = false) {
        if (examSubmitted || !examAttemptId) {
            return;
        }
        if (!skipConfirm && !confirm("試験を提出しますか？提出後は回答を変更できません。")) {
            return;
        }

        recordCurrentTypeTime();
        examSubmitted = true;
        if (timerIntervalId) {
            clearInterval(timerIntervalId);
        }
        
        score = 0;
        const examAnswers = [];
        allQuestionItems.forEach((q, index) => {
            const correctAnswer = String(q.dataset.correct || '').trim();
            const userAnswer = answers[index] ? String(answers[index]).trim() : null;
            const isCorrect = userAnswer && userAnswer === correctAnswer;

            if (isCorrect) {
                score++;
            }

            const questionContainer = q.closest('.quiz-question');
            const subSectionId = questionContainer ? questionContainer.dataset.subSection : null;
            examAnswers.push({
                page_id: parseInt(q.dataset.id),
                question_type_id: parseInt(questionContainer.dataset.type),
                sub_section_id: subSectionId && subSectionId !== 'none' ? parseInt(subSectionId) : null,
                question_text: q.querySelector('.question-text')?.textContent.trim() || '',
                selected_answer: userAnswer,
                correct_answer: correctAnswer,
                is_correct: isCorrect,
                option1: q.querySelector('[data-value="1"] .option-text')?.innerHTML.trim() || '',
                option2: q.querySelector('[data-value="2"] .option-text')?.innerHTML.trim() || '',
                option3: q.querySelector('[data-value="3"] .option-text')?.innerHTML.trim() || '',
                option4: q.querySelector('[data-value="4"] .option-text')?.innerHTML.trim() || '',
                question_number: Number(q.dataset.questionNumber),
            });
        });

        const incorrect = totalQuestions - score;
        const percentage = (score / totalQuestions * 100).toFixed(2);

        try {
            const response = await fetch("{{ route('exam.submit') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    exam_attempt_id: examAttemptId,
                    answers: examAnswers,
                    total_questions: totalQuestions,
                    correct_answers: score,
                    incorrect_answers: incorrect,
                    score_percentage: percentage,
                    time_spent_by_type: timeSpentByType,
                })
            });

            const data = await response.json();
            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Failed to save exam results.');
            }
        } catch (error) {
            console.error('Error submitting exam:', error);
            alert(error.message || '試験結果を保存できませんでした。もう一度お試しください。');
        }
        
        showResult();
    }
    
    function getOptionText(question, optionValue) {
        const optionItem = question.querySelector(`[data-value="${optionValue}"]`);
        if (optionItem) {
            return optionItem.querySelector('.option-text').innerHTML.trim();
        }
        return '';
    }
    
    function getOptionLabel(optionValue) {
        return String.fromCharCode(64 + parseInt(optionValue)); // A, B, C, D
    }

    function showResult() {
        // Hide quiz
        document.querySelector("#quiz").classList.add("hidden");
        document.querySelector(".navigation-section").classList.add("hidden");
        timerEl.classList.add("hidden");
        
        // Show result
        resultEl.classList.remove("hidden");
        
        const percentage = (score / totalQuestions * 100).toFixed(1);
        const incorrect = totalQuestions - score;
        
        document.getElementById("result-score").textContent = percentage + "%";
        document.getElementById("stat-total").textContent = totalQuestions;
        document.getElementById("stat-correct").textContent = score;
        document.getElementById("stat-incorrect").textContent = incorrect;
        
        // Collect incorrect answers
        const incorrectAnswers = [];
        allQuestionItems.forEach((q, index) => {
            const correctAnswer = q.dataset.correct;
            const userAnswer = answers[index];
            const questionTextEl = q.querySelector('.question-text');
            const questionNumber = Number(q.dataset.questionNumber);
            const questionText = questionTextEl ? questionTextEl.textContent.trim() : '';
            const questionImage = q.querySelector('.question-image');
            const questionAudio = q.querySelector('.question-audio-container audio');
            const imageSrc = questionImage && questionImage.style.display !== 'none'
                ? (questionImage.currentSrc || questionImage.getAttribute('src') || '')
                : '';
            const audioSource = questionAudio ? questionAudio.querySelector('source') : null;
            const audioSrc = questionAudio
                ? (audioSource?.getAttribute('src') || questionAudio.currentSrc || questionAudio.getAttribute('src') || '')
                : '';
            
            // Check if answer is incorrect or not answered
            if (!userAnswer || userAnswer !== correctAnswer) {
                const userAnswerText = userAnswer ? getOptionText(q, userAnswer) : '未回答';
                const correctAnswerText = getOptionText(q, correctAnswer);
                const userAnswerLabel = userAnswer ? getOptionLabel(userAnswer) : 'N/A';
                const correctAnswerLabel = getOptionLabel(correctAnswer);
                
                incorrectAnswers.push({
                    questionNumber: questionNumber,
                    questionText: questionText,
                    imageSrc: imageSrc,
                    audioSrc: audioSrc,
                    userAnswer: userAnswer || '0',
                    userAnswerText: userAnswerText,
                    userAnswerLabel: userAnswerLabel,
                    correctAnswer: correctAnswer,
                    correctAnswerText: correctAnswerText,
                    correctAnswerLabel: correctAnswerLabel
                });
            }
        });
        
        // Display incorrect answers
        console.log('Incorrect answers found:', incorrectAnswers.length);
        displayIncorrectAnswers(incorrectAnswers);
        
        // Clear localStorage
        localStorage.removeItem("currentQ");
        localStorage.removeItem("score");
        localStorage.removeItem("quizStartTime");
        localStorage.removeItem("answers");
    }
    
    function displayIncorrectAnswers(incorrectAnswers) {
        const section = document.getElementById("incorrect-answers-section");
        const list = document.getElementById("incorrect-answers-list");
        
        if (!section || !list) {
            console.error('Incorrect answers section elements not found');
            return;
        }
        
        // Clear previous content
        list.innerHTML = '';
        
        if (incorrectAnswers.length === 0) {
            // Show message if all answers are correct
            section.style.display = 'block';
            list.innerHTML = `
                <div class="no-incorrect">
                    <p style="font-size: 20px; color: #28a745; font-weight: bold; margin-bottom: 10px;">満点です！</p>
                    <p>すべての問題に正解しました。すばらしい結果です。</p>
                </div>
            `;
            return;
        }
        
        // Show section and display incorrect answers
        section.style.display = 'block';
        
        incorrectAnswers.forEach(item => {
            const answerItem = document.createElement('div');
            answerItem.className = 'incorrect-answer-item';
            const mediaHtml = (item.imageSrc || item.audioSrc) ? `
                <div class="question-media incorrect-question-media">
                    ${item.imageSrc ? `
                        <div class="question-image-container">
                            <img src="${escapeHtml(item.imageSrc)}" alt="問題画像" class="question-image">
                        </div>
                    ` : ''}
                    ${item.audioSrc ? `
                        <div class="question-audio-container">
                            <div class="audio-player-wrapper">
                                <div style="flex: 1;">
                                    <div class="audio-label">音声を聞いてください</div>
                                    <div class="audio-player">
                                        <audio controls preload="metadata" src="${escapeHtml(item.audioSrc)}"></audio>
                                    </div>
                                </div>
                            </div>
                        </div>
                    ` : ''}
                </div>
            ` : '';
            answerItem.innerHTML = `
                <div class="incorrect-question-header">
                    <div class="incorrect-question-number">${item.questionNumber}).</div>
                </div>
                <div class="incorrect-question-text">${escapeHtml(item.questionText)}</div>
                ${mediaHtml}
                <div class="answer-comparison">
                    <div class="answer-box your-answer-box">
                        <div class="answer-label your-answer-label">あなたの回答</div>
                        <div class="answer-value">
                            <strong>${item.userAnswerLabel}.</strong> ${item.userAnswer === '0' ? escapeHtml(item.userAnswerText) : item.userAnswerText}
                        </div>
                    </div>
                    <div class="answer-box correct-answer-box">
                        <div class="answer-label correct-answer-label">正解</div>
                        <div class="answer-value">
                            <strong>${item.correctAnswerLabel}.</strong> ${item.correctAnswerText}
                        </div>
                    </div>
                </div>
            `;
            list.appendChild(answerItem);
        });
    }
    
    // Helper function to escape HTML to prevent XSS
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function formatTime(ms) {
        const m = Math.floor(ms / 60000);
        const s = Math.floor((ms % 60000) / 1000);
        return `${m}:${s < 10 ? "0" : ""}${s}`;
    }

    function updateTimer() {
        if (!examStarted || examSubmitted) {
            return;
        }

        if (questions[current]) {
            const currentTypeId = questions[current].dataset.type;
            updateTimerForQuestionType(currentTypeId);
        } else {
            // Fallback to global timer
        const elapsed = Date.now() - startTime;
        const remaining = totalTime - elapsed;
        if (remaining <= 0) {
                submitExam();
            return;
            }
            const timeStr = formatTime(remaining);
            timerEl.textContent = `残り時間: ${timeStr}`;
            const sidebarTimer = document.getElementById('sidebar-timer');
            if (sidebarTimer) {
                sidebarTimer.textContent = `残り時間: ${timeStr}`;
            }
        }
    }

    // Handle option clicks - attach to each question item individually
    allQuestionItems.forEach((questionItem, index) => {
        const optionItems = questionItem.querySelectorAll(".option-item");
        optionItems.forEach(item => {
            item.addEventListener("click", function(e) {
                if (e.target.closest("img")) {
                    return;
                }
                e.preventDefault();
                e.stopPropagation();
                selectAnswer(index, this.dataset.value);
            });
        });
    });

    const imageDialog = document.getElementById("imageDialog");
    const imageDialogImg = document.getElementById("imageDialogImg");
    const imageDialogClose = document.getElementById("imageDialogClose");

    function openImageDialog(src, alt) {
        if (!src || !imageDialog || !imageDialogImg) {
            return;
        }
        imageDialogImg.src = src;
        imageDialogImg.alt = alt || "拡大画像";
        imageDialog.classList.add("open");
    }

    function closeImageDialog() {
        if (!imageDialog || !imageDialogImg) {
            return;
        }
        imageDialog.classList.remove("open");
        imageDialogImg.removeAttribute("src");
    }

    document.addEventListener("click", function(e) {
        const img = e.target.closest("img");
        if (!img || img.id === "imageDialogImg") {
            return;
        }
        if (!img.closest(".question-container, .question-text, .option-text, .answer-value, #result")) {
            return;
        }
        e.preventDefault();
        e.stopPropagation();
        openImageDialog(img.currentSrc || img.src, img.alt);
    });

    if (imageDialogClose) {
        imageDialogClose.addEventListener("click", function(e) {
            e.preventDefault();
            closeImageDialog();
        });
    }

    if (imageDialog) {
        imageDialog.addEventListener("click", function(e) {
            if (e.target === imageDialog) {
                closeImageDialog();
            }
        });
    }

    document.addEventListener("keydown", function(e) {
        if (e.key === "Escape") {
            closeImageDialog();
        }
    });

    const examSidebar = document.getElementById('examSidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');

    function setSidebarCollapsed(collapsed) {
        if (!examSidebar || !sidebarToggle) {
            return;
        }
        examSidebar.classList.toggle('collapsed', collapsed);
        sidebarToggle.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
        sidebarToggle.title = collapsed ? '問題タイプを開く' : '問題タイプを閉じる';
        sidebarToggle.textContent = collapsed ? '☰' : '⟨';
    }

    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function() {
            setSidebarCollapsed(!examSidebar.classList.contains('collapsed'));
        });
    }

    setSidebarCollapsed(true);

    function startExam() {
        examStarted = true;
        startTime = Date.now();
        localStorage.setItem("quizStartTime", startTime);
        current = 0;
        currentQuestionTypeId = null;
        timeSpentByType = {};
        typeStartTimes = {};
        document.getElementById('examineeModal').style.display = 'none';
        document.getElementById('examLayout').style.display = 'flex';
        setSidebarCollapsed(true);
        showQuestion(0);
        timerIntervalId = setInterval(updateTimer, 1000);
    }
    
    // Audio control functions
    window.toggleAudio = function(audioId, button) {
        const audioElement = document.getElementById(audioId);
        if (!audioElement) return;
        
        if (audioElement.paused) {
            // Stop all other audios
            document.querySelectorAll('audio').forEach(a => {
                if (a !== audioElement && !a.paused) {
                    a.pause();
                    a.currentTime = 0;
                    // Reset all buttons
                    const pageId = a.id.replace('audio-player-', '');
                    resetAudioButton(pageId);
                }
            });
            
            audioElement.play();
            const pageId = audioId.replace('audio-player-', '');
            updatePlayButton(pageId, true);
        } else {
            audioElement.pause();
            const pageId = audioId.replace('audio-player-', '');
            updatePlayButton(pageId, false);
        }
    };
    
    window.updatePlayButton = function(pageId, isPlaying) {
        const button = document.getElementById('audio-btn-' + pageId);
        const playIcon = document.getElementById('play-icon-' + pageId);
        const pauseIcon = document.getElementById('pause-icon-' + pageId);
        
        if (!button || !playIcon || !pauseIcon) return;
        
        if (isPlaying) {
            button.classList.add('playing');
            playIcon.style.display = 'none';
            pauseIcon.style.display = 'block';
    } else {
            button.classList.remove('playing');
            playIcon.style.display = 'block';
            pauseIcon.style.display = 'none';
        }
    };
    
    window.resetAudioButton = function(pageId) {
        const button = document.getElementById('audio-btn-' + pageId);
        const playIcon = document.getElementById('play-icon-' + pageId);
        const pauseIcon = document.getElementById('pause-icon-' + pageId);
        
        if (!button || !playIcon || !pauseIcon) return;
        
        button.classList.remove('playing');
        playIcon.style.display = 'block';
        pauseIcon.style.display = 'none';
    };
    
    // Make functions globally accessible
    window.previousQuestion = function() {
        previousQuestion();
    };
    
    window.nextQuestion = function() {
        nextQuestion();
    };

    window.switchToQuestionType = switchToQuestionType;
    window.submitExam = submitExam;

    document.getElementById('examineeForm').addEventListener('submit', async function(event) {
        event.preventDefault();

        const startButton = document.getElementById('btnStartExam');
        startButton.disabled = true;

        try {
            const response = await fetch("{{ route('exam.start') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    examinee_name: document.getElementById('examinee_name').value,
                    examinee_email: document.getElementById('examinee_email').value,
                    examinee_phone: document.getElementById('examinee_phone').value,
                    examinee_notes: document.getElementById('examinee_notes').value,
                    book_id: {{ $book_id }},
                })
            });

            const data = await response.json();
            if (!response.ok || !data.success || !data.exam_attempt_id) {
                throw new Error(data.message || 'Failed to start exam. Please try again.');
            }

            examAttemptId = data.exam_attempt_id;
            startExam();
        } catch (error) {
            console.error('Error starting exam:', error);
            alert(error.message || '試験を開始できませんでした。もう一度お試しください。');
            startButton.disabled = false;
        }
    });

});
</script>

</body>
</html>
