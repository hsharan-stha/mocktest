<x-app-layout>
    <style>
        .pages-filter-bar {
            background: transparent;
            border: none;
            border-radius: 0;
            padding: 0 0 16px;
            box-shadow: none;
            border-bottom: 1px solid #e5e7eb;
        }
        .pages-filter-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
            margin-bottom: 16px;
        }
        .pages-filter-heading {
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }
        .pages-filter-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: #eef2ff;
            color: #4338ca;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .pages-filter-icon svg {
            width: 18px;
            height: 18px;
        }
        .pages-filter-heading h3 {
            margin: 0;
            font-size: 16px;
            font-weight: 600;
            color: #111827;
            line-height: 1.3;
        }
        .pages-filter-heading p {
            margin: 2px 0 0;
            font-size: 13px;
            color: #6b7280;
        }
        .pages-filter-count {
            background: transparent;
            border: 1px solid #d1d5db;
            border-radius: 999px;
            padding: 6px 12px;
            font-size: 13px;
            color: #4b5563;
            white-space: nowrap;
        }
        .pages-filter-count strong {
            color: #111827;
        }
        .pages-filter-controls {
            display: grid;
            grid-template-columns: minmax(0, 1.3fr) minmax(0, 1.3fr) auto;
            gap: 12px;
            align-items: end;
        }
        .pages-filter-field label {
            display: block;
            margin-bottom: 6px;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.02em;
            text-transform: uppercase;
            color: #6b7280;
        }
        .pages-filter-field select {
            width: 100%;
            height: 42px;
            padding: 0 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background: #fff;
            color: #0f172a;
            font-size: 14px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }
        .pages-filter-field select:focus {
            outline: none;
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
        }
        .pages-filter-field select:disabled {
            background: #f1f5f9;
            color: #94a3b8;
            cursor: not-allowed;
        }
        .pages-filter-actions button {
            height: 42px;
            padding: 0 16px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            background: transparent;
            color: #374151;
            font-size: 14px;
            font-weight: 600;
            white-space: nowrap;
        }
        .pages-filter-actions button:hover {
            background: #f9fafb;
            border-color: #9ca3af;
        }
        @media (prefers-color-scheme: dark) {
            .pages-filter-bar {
                border-bottom-color: #4b5563;
            }
            .pages-filter-heading h3,
            .pages-filter-count strong {
                color: #f9fafb;
            }
            .pages-filter-heading p,
            .pages-filter-field label,
            .pages-filter-count {
                color: #d1d5db;
            }
            .pages-filter-count {
                border-color: #6b7280;
            }
            .pages-filter-field select {
                background: #111827;
                border-color: #6b7280;
                color: #f9fafb;
            }
            .pages-filter-field select:disabled {
                background: #1f2937;
                color: #9ca3af;
            }
            .pages-filter-actions button {
                border-color: #9ca3af;
                color: #f9fafb;
            }
            .pages-filter-actions button:hover {
                background: #374151;
                border-color: #d1d5db;
            }
        }
        .page-serial {
            min-width: 28px;
            height: 28px;
            border-radius: 999px;
            background: #eef2ff;
            color: #3730a3;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
        }
        .page-item {
            min-width: 0;
        }
        .page-item .flex-1 {
            min-width: 0;
        }
        @media (max-width: 1400px) {
            .entry-layout-equal .pages-filter-controls {
                grid-template-columns: 1fr 1fr;
            }
            .entry-layout-equal .pages-filter-actions {
                grid-column: 1 / -1;
            }
        }
        @media (max-width: 768px) {
            .pages-filter-header,
            .pages-filter-controls,
            .entry-layout-equal .pages-filter-controls {
                display: flex;
                flex-direction: column;
                align-items: stretch;
            }
            .pages-filter-count {
                align-self: flex-start;
            }
            .pages-filter-actions button {
                width: 100%;
            }
        }
    </style>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Pages of') }} {{ $book->name }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-[1600px] mx-auto sm:px-6 lg:px-8">
            @include('pages.partials.html-mode-preview')
            <div class="entry-layout entry-layout-equal">
            <div class="entry-main">

            @if (session('success'))
                <div class="mb-4 text-green-600 font-medium">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 text-red-600 font-medium">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 shadow overflow-hidden sm:rounded-lg p-6 mb-5">
                <div class="pages-filter-bar">
                    <div class="pages-filter-header">
                        <div class="pages-filter-heading">
                            <span class="pages-filter-icon" aria-hidden="true">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 4.5h18M6.75 12h10.5M10.5 19.5h3" />
                                </svg>
                            </span>
                            <div>
                                <h3>Filter questions</h3>
                                <p>Choose a question type, then a sub-section if needed.</p>
                            </div>
                        </div>
                        <div class="pages-filter-count">
                            Showing <strong id="pages-visible-count">{{ $pages->count() }}</strong> of {{ $pages->count() }}
                        </div>
                    </div>
                    <div class="pages-filter-controls">
                        <div class="pages-filter-field">
                            <label for="pages_filter_type_id">Question type</label>
                            <select id="pages_filter_type_id">
                                <option value="">All question types</option>
                                <option value="none">No question type</option>
                                @foreach($questionTypes as $questionType)
                                    <option value="{{ $questionType->id }}">
                                        {{ $questionType->type }} ({{ $questionType->typecode }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="pages-filter-field">
                            <label for="pages_filter_sub_section_id">Sub-section</label>
                            <select id="pages_filter_sub_section_id" disabled>
                                <option value="">All sub-sections</option>
                            </select>
                        </div>
                        <div class="pages-filter-actions">
                            <button type="button" id="pages_filter_clear">
                                Clear filters
                            </button>
                        </div>
                    </div>
                </div>
                <ul class="space-y-3 mt-4" id="pages-list">
                    @forelse($pages as $page)
                        <li
                            class="page-item flex justify-between items-center border-b pb-2"
                            data-type-id="{{ $page->type_id ?? '' }}"
                            data-sub-section-id="{{ $page->sub_section_id ?? '' }}"
                        >
                            <span class="page-serial">{{ $loop->iteration }}</span>
                            <div class="flex-1 ml-4">
                                <span class="text-blue-600 hover:underline dark:text-blue-400 cursor-pointer">
                                    Page {{ $page->pageno }}: {{ $page->question ?? 'No Question' }}
                                </span>
                                @if($page->questionType)
                                    <span class="ml-2 text-xs px-2 py-1 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded">
                                        {{ $page->questionType->type }}
                                    </span>
                                @endif
                                @if($page->subSection)
                                    <span class="ml-2 text-xs px-2 py-1 bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 rounded">
                                        {{ $page->subSection->name }}
                                    </span>
                                @endif
                            </div>
                            <div class="space-x-2 flex items-center">
                                <a href="{{ route('pages.edit', $page) }}" 
                                   class="text-blue-600 hover:text-blue-800 dark:text-blue-400" 
                                   title="Edit">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </a>
                                <form action="{{ route('pages.destroy', $page) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete it?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800" title="Delete">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-7" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </button>
                                </form>                                
                            </div>
                        </li>
                    @empty
                        <li class="text-gray-500" id="pages-empty-default">No pages found.</li>
                    @endforelse
                    <li class="text-gray-500 hidden" id="pages-filter-empty">No pages match this filter.</li>
                </ul>
            </div>

            <!-- Add Question Form -->
            <div class="bg-white dark:bg-gray-800 shadow overflow-hidden sm:rounded-lg p-6 mb-5">
                <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-100">Add New Question</h3>
                <form action="{{ route('pages.store') }}" method="POST" enctype="multipart/form-data" id="questionForm">
                    @csrf
                    <input type="hidden" name="book_id" value="{{ $book->id }}"/>

                    <div class="space-y-4">
                        <!-- Question Field -->
                        <div>
                            <label for="question" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Question <span class="text-red-500">*</span>
                            </label>
                            <textarea
                                name="question"
                                id="question"
                                rows="3"
                                required
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-gray-100"
                                placeholder="Enter your question here..."
                            >{{ old('question') }}</textarea>
                        </div>

                        <!-- Options Grid -->
                        <div class="grid grid-cols-1 md:grid-cols-1 gap-4">
                            <div>
                                <label for="option1" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Option 1 <span class="text-red-500">*</span>
                                </label>
                                <textarea
                                    name="option1"
                                    id="option1"
                                    rows="2"
                                    required
                                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-gray-100"
                                    placeholder="Enter option 1 (HTML allowed)"
                                >{{ old('option1') }}</textarea>
                            </div>

                            <div>
                                <label for="option2" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Option 2 <span class="text-red-500">*</span>
                                </label>
                                <textarea
                                    name="option2"
                                    id="option2"
                                    rows="2"
                                    required
                                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-gray-100"
                                    placeholder="Enter option 2 (HTML allowed)"
                                >{{ old('option2') }}</textarea>
                            </div>

                            <div>
                                <label for="option3" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Option 3 <span class="text-red-500">*</span>
                                </label>
                                <textarea
                                    name="option3"
                                    id="option3"
                                    rows="2"
                                    required
                                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-gray-100"
                                    placeholder="Enter option 3 (HTML allowed)"
                                >{{ old('option3') }}</textarea>
                            </div>

                            <div>
                                <label for="option4" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Option 4 <span class="text-red-500">*</span>
                                </label>
                                <textarea
                                    name="option4"
                                    id="option4"
                                    rows="2"
                                    required
                                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-gray-100"
                                    placeholder="Enter option 4 (HTML allowed)"
                                >{{ old('option4') }}</textarea>
                            </div>
                        </div>

                        <!-- Correct Answer -->
                        <div>
                            <label for="correct_answer" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Correct Answer <span class="text-red-500">*</span>
                            </label>
                            <select
                                name="correct_answer"
                                id="correct_answer"
                                required
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-gray-100"
                            >
                                <option value="">Select correct answer</option>
                                <option value="1" {{ old('correct_answer') == '1' ? 'selected' : '' }}>Option 1</option>
                                <option value="2" {{ old('correct_answer') == '2' ? 'selected' : '' }}>Option 2</option>
                                <option value="3" {{ old('correct_answer') == '3' ? 'selected' : '' }}>Option 3</option>
                                <option value="4" {{ old('correct_answer') == '4' ? 'selected' : '' }}>Option 4</option>
                            </select>
                        </div>

                        <!-- Category Filter -->
                        <div>
                            <label for="question_type_category_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Category Filter (Optional)
                            </label>
                            <select
                                id="question_type_category_id"
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-gray-100"
                            >
                                <option value="">All categories</option>
                                @foreach($categories as $category)
                                    <option
                                        value="{{ $category->id }}"
                                        data-category-name="{{ strtolower($category->name) }}"
                                        {{ $book->category_id == $category->id ? 'selected' : '' }}
                                    >
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">This only filters the question type list and is not saved.</p>
                        </div>

                        <!-- Type Field -->
                        <div>
                            <label for="type_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Question Type (Optional)
                            </label>
                            <select
                                name="type_id"
                                id="type_id"
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-gray-100"
                            >
                                <option value="">Select question type (Optional)</option>
                                @foreach($questionTypes as $questionType)
                                    <option
                                        value="{{ $questionType->id }}"
                                        data-search-text="{{ strtolower($questionType->type . ' ' . $questionType->typecode) }}"
                                        data-category-id="{{ $questionType->category_id ?? '' }}"
                                        {{ old('type_id') == $questionType->id ? 'selected' : '' }}
                                    >
                                        {{ $questionType->type }} ({{ $questionType->typecode }})
                                    </option>
                                @endforeach
                            </select>
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Optional: Categorize the question type</p>
                        </div>

                        <!-- Sub-Section Field (Dynamic) -->
                        <div id="sub-section-container" style="display: none;">
                            <label for="sub_section_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Sub-Section (Optional)
                            </label>
                            <select
                                name="sub_section_id"
                                id="sub_section_id"
                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:text-gray-100"
                            >
                                <option value="">Select sub-section (Optional)</option>
                            </select>
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Optional: Select a sub-section for this question type</p>
                        </div>

                        <!-- File Uploads (Optional) -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Image Upload -->
                            <div>
                                <label for="page_image" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Question Image (Optional)
                                </label>
                                <input
                                    type="file"
                                    name="page_image"
                                    id="page_image"
                                    accept="image/*"
                                    class="block w-full text-sm text-gray-900 dark:text-gray-300
                                           file:mr-4 file:py-2 file:px-4
                                           file:rounded-full file:border-0
                                           file:text-sm file:font-semibold
                                           file:bg-blue-50 file:text-blue-700
                                           hover:file:bg-blue-100
                                           dark:file:bg-gray-600 dark:file:text-gray-200"
                                />
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Supported formats: JPG, PNG, GIF</p>
                                <div id="image-preview" class="mt-2 hidden">
                                    <img id="image-preview-img" src="" alt="Preview" class="max-w-xs rounded-md border border-gray-300 dark:border-gray-600">
                                </div>
                            </div>

                            <!-- Audio Upload -->
                            <div>
                                <label for="page_audio" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Question Audio (Optional)
                                </label>
                                <input
                                    type="file"
                                    name="page_audio"
                                    id="page_audio"
                                    accept="audio/*"
                                    class="block w-full text-sm text-gray-900 dark:text-gray-300
                                           file:mr-4 file:py-2 file:px-4
                                           file:rounded-full file:border-0
                                           file:text-sm file:font-semibold
                                           file:bg-blue-50 file:text-blue-700
                                           hover:file:bg-blue-100
                                           dark:file:bg-gray-600 dark:file:text-gray-200"
                                />
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Supported formats: MP3, WAV, OGG</p>
                                <div id="audio-preview" class="mt-2 hidden">
                                    <audio id="audio-preview-player" controls class="w-full">
                                        <source id="audio-preview-source" src="" type="audio/mpeg">
                                        Your browser does not support the audio element.
                                    </audio>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="flex justify-end">
                            <button
                                type="submit"
                                class="bg-gradient-to-r from-primary-600 to-primary-700 hover:from-primary-700 hover:to-primary-800 text-white font-bold py-2 px-6 rounded-lg shadow-md hover:shadow-lg transition-all"
                            >
                                Add Question
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Upload Questions Excel Form -->
            <div class="bg-white dark:bg-gray-600 shadow overflow-hidden sm:rounded-lg p-6 max-w-md mx-auto">
                <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-100">Upload Questions Excel</h3>
                <form action="{{ route('pages.uploadExcel') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="book_id" value="{{ $book->id }}"/>

                    <label for="excel_file" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Select Excel file (.xlsx or .xls) with columns: <br>
                        <small>question, option1, option2, option3, option4, correct_answer</small>
                    </label>

                    <input
                        type="file"
                        name="excel_file"
                        id="excel_file"
                        accept=".xlsx,.xls"
                        required
                        class="block w-full text-sm text-gray-900 dark:text-gray-300
                               file:mr-4 file:py-2 file:px-4
                               file:rounded-full file:border-0
                               file:text-sm file:font-semibold
                               file:bg-blue-50 file:text-blue-700
                               hover:file:bg-blue-100
                               mb-4"
                    >

                    <button type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
                    >
                        Upload Questions
                    </button>
                </form>
            </div>

            </div>

            <aside class="entry-side">
                <div class="bg-white dark:bg-gray-800 shadow overflow-hidden sm:rounded-lg p-4 mb-5">
                    <div class="html-mode-panel">
                        <div class="html-mode-panel-header">
                            <h4>HTML display</h4>
                            <label class="html-mode-toggle">
                                <input type="checkbox" id="addFormHtmlModeToggle" checked>
                                HTML mode
                            </label>
                        </div>
                        <p class="html-mode-help">Live preview of the add form.</p>
                        <div class="html-mode-item">
                            <span class="html-mode-label">Question</span>
                            <div class="html-mode-content" id="addPreviewQuestion"></div>
                            <div class="html-mode-options">
                                <div>
                                    <span class="html-mode-label">Option 1</span>
                                    <div class="html-mode-content" id="addPreviewOption1"></div>
                                </div>
                                <div>
                                    <span class="html-mode-label">Option 2</span>
                                    <div class="html-mode-content" id="addPreviewOption2"></div>
                                </div>
                                <div>
                                    <span class="html-mode-label">Option 3</span>
                                    <div class="html-mode-content" id="addPreviewOption3"></div>
                                </div>
                                <div>
                                    <span class="html-mode-label">Option 4</span>
                                    <div class="html-mode-content" id="addPreviewOption4"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 shadow overflow-hidden sm:rounded-lg p-4 mb-5">
                    <div class="html-mode-panel">
                        <div class="html-mode-panel-header">
                            <h3>HTML display</h3>
                            <label class="html-mode-toggle">
                                <input type="checkbox" id="pagesHtmlModeToggle" checked>
                                HTML mode
                            </label>
                        </div>
                        <p class="html-mode-help">Saved questions and options.</p>
                        <div id="pages-html-preview-list">
                            @forelse($pages as $page)
                                <div
                                    class="html-mode-item pages-html-preview-item"
                                    data-type-id="{{ $page->type_id ?? '' }}"
                                    data-sub-section-id="{{ $page->sub_section_id ?? '' }}"
                                >
                                    <span class="html-mode-label">Page {{ $page->pageno }} · Question</span>
                                    <div class="html-mode-content" data-html-source="question"></div>
                                    <div class="html-mode-options">
                                        <div>
                                            <span class="html-mode-label">Option 1</span>
                                            <div class="html-mode-content" data-html-source="option1"></div>
                                        </div>
                                        <div>
                                            <span class="html-mode-label">Option 2</span>
                                            <div class="html-mode-content" data-html-source="option2"></div>
                                        </div>
                                        <div>
                                            <span class="html-mode-label">Option 3</span>
                                            <div class="html-mode-content" data-html-source="option3"></div>
                                        </div>
                                        <div>
                                            <span class="html-mode-label">Option 4</span>
                                            <div class="html-mode-content" data-html-source="option4"></div>
                                        </div>
                                    </div>
                                    <script type="application/json" class="pages-html-preview-data">{!! json_encode([
                                        'question' => $page->question,
                                        'option1' => $page->option1,
                                        'option2' => $page->option2,
                                        'option3' => $page->option3,
                                        'option4' => $page->option4,
                                    ], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
                                </div>
                            @empty
                                <p class="text-gray-500">No pages found.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </aside>
            </div>

        </div>
    </div>

    <script>
        // Image preview
        document.getElementById('page_image')?.addEventListener('change', function(e) {
            const file = e.target.files[0];
            const preview = document.getElementById('image-preview');
            const previewImg = document.getElementById('image-preview-img');
            
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    preview.classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            } else {
                preview.classList.add('hidden');
            }
        });

        // Audio preview
        document.getElementById('page_audio')?.addEventListener('change', function(e) {
            const file = e.target.files[0];
            const preview = document.getElementById('audio-preview');
            const previewPlayer = document.getElementById('audio-preview-player');
            const previewSource = document.getElementById('audio-preview-source');
            
            if (file) {
                const url = URL.createObjectURL(file);
                previewSource.src = url;
                previewPlayer.load();
                preview.classList.remove('hidden');
            } else {
                preview.classList.add('hidden');
            }
        });

        // Form validation
        document.getElementById('questionForm')?.addEventListener('submit', function(e) {
            const correctAnswer = document.getElementById('correct_answer').value;
            if (!correctAnswer) {
                e.preventDefault();
                alert('Please select the correct answer');
                return false;
            }
        });

        // Dynamic sub-section loading
        const categoryFilterSelect = document.getElementById('question_type_category_id');
        const typeIdSelect = document.getElementById('type_id');
        const subSectionContainer = document.getElementById('sub-section-container');
        const subSectionSelect = document.getElementById('sub_section_id');
        const pagesFilterTypeSelect = document.getElementById('pages_filter_type_id');
        const pagesFilterSubSectionSelect = document.getElementById('pages_filter_sub_section_id');
        const pagesFilterClearButton = document.getElementById('pages_filter_clear');
        const pagesVisibleCount = document.getElementById('pages-visible-count');
        const pagesFilterEmpty = document.getElementById('pages-filter-empty');
        const pageItems = Array.from(document.querySelectorAll('.page-item'));
        const questionForm = document.getElementById('questionForm');
        const bookId = {{ $book->id }};
        const cacheKey = `mocktest_pages_ui_${bookId}`;
        const hasOldInput = {{ old('type_id') || old('sub_section_id') || $errors->any() ? 'true' : 'false' }};
        const oldSubSectionId = @json(old('sub_section_id'));
        const questionTypeSubSections = @json($questionTypes->mapWithKeys(function ($questionType) {
            return [$questionType->id => $questionType->subSections->map(function ($subSection) {
                return ['id' => $subSection->id, 'name' => $subSection->name];
            })->values()];
        }));
        const originalTypeOptions = Array.from(typeIdSelect?.options || []).map(option => ({
            value: option.value,
            text: option.text,
            searchText: option.dataset.searchText || '',
            categoryId: option.dataset.categoryId || ''
        }));
        let restoringUi = false;
        let scrollSaveTimer = null;

        if ('scrollRestoration' in history) {
            history.scrollRestoration = 'manual';
        }

        function readCache() {
            try {
                return JSON.parse(localStorage.getItem(cacheKey) || '{}') || {};
            } catch (error) {
                return {};
            }
        }

        function writeCache(partial) {
            const next = Object.assign({}, readCache(), partial);
            localStorage.setItem(cacheKey, JSON.stringify(next));
        }

        function saveScrollPosition() {
            if (restoringUi) {
                return;
            }

            writeCache({
                scrollY: window.scrollY || window.pageYOffset || 0
            });
        }

        function restoreScrollPosition() {
            const cache = readCache();
            if (typeof cache.scrollY === 'number') {
                window.scrollTo(0, cache.scrollY);
            }
        }

        function saveUiCache() {
            if (restoringUi) {
                return;
            }

            writeCache({
                filterTypeId: pagesFilterTypeSelect?.value || '',
                filterSubSectionId: pagesFilterSubSectionSelect?.value || '',
                formCategoryId: categoryFilterSelect?.value || '',
                formTypeId: typeIdSelect?.value || '',
                formSubSectionId: subSectionSelect?.value || '',
                scrollY: window.scrollY || window.pageYOffset || 0
            });
        }

        function populateFilterSubSections(questionTypeId, selectedSubSectionId) {
            if (!pagesFilterSubSectionSelect) {
                return;
            }

            pagesFilterSubSectionSelect.innerHTML = '<option value="">All sub-sections</option>';

            if (!questionTypeId || questionTypeId === 'none') {
                pagesFilterSubSectionSelect.value = '';
                pagesFilterSubSectionSelect.disabled = true;
                return;
            }

            pagesFilterSubSectionSelect.disabled = false;

            const subSections = questionTypeSubSections[questionTypeId] || [];
            pagesFilterSubSectionSelect.insertAdjacentHTML('beforeend', '<option value="none">No sub-section</option>');

            subSections.forEach(subSection => {
                const option = document.createElement('option');
                option.value = String(subSection.id);
                option.textContent = subSection.name;
                pagesFilterSubSectionSelect.appendChild(option);
            });

            if (selectedSubSectionId) {
                pagesFilterSubSectionSelect.value = selectedSubSectionId;
                if (pagesFilterSubSectionSelect.value !== String(selectedSubSectionId)) {
                    pagesFilterSubSectionSelect.value = '';
                }
            }
        }

        function applyPagesFilter() {
            const selectedTypeId = pagesFilterTypeSelect?.value || '';
            const selectedSubSectionId = pagesFilterSubSectionSelect?.value || '';
            let visibleCount = 0;

            pageItems.forEach(item => {
                const itemTypeId = item.dataset.typeId || '';
                const itemSubSectionId = item.dataset.subSectionId || '';
                let matchesType = true;
                let matchesSubSection = true;

                if (selectedTypeId === 'none') {
                    matchesType = itemTypeId === '';
                } else if (selectedTypeId) {
                    matchesType = itemTypeId === selectedTypeId;
                }

                if (selectedSubSectionId === 'none') {
                    matchesSubSection = itemSubSectionId === '';
                } else if (selectedSubSectionId) {
                    matchesSubSection = itemSubSectionId === selectedSubSectionId;
                }

                const isVisible = matchesType && matchesSubSection;
                item.style.display = isVisible ? '' : 'none';
                if (isVisible) {
                    visibleCount += 1;
                    const serialEl = item.querySelector('.page-serial');
                    if (serialEl) {
                        serialEl.textContent = String(visibleCount);
                    }
                }
            });

            if (pagesVisibleCount) {
                pagesVisibleCount.textContent = String(visibleCount);
            }

            if (pagesFilterEmpty) {
                pagesFilterEmpty.classList.toggle('hidden', pageItems.length === 0 || visibleCount > 0);
            }
        }

        function filterQuestionTypes() {
            if (!typeIdSelect || !categoryFilterSelect) {
                return;
            }

            const selectedCategoryOption = categoryFilterSelect.options[categoryFilterSelect.selectedIndex];
            const selectedCategoryId = selectedCategoryOption?.value || '';
            const currentValue = typeIdSelect.value;

            typeIdSelect.innerHTML = '';

            originalTypeOptions.forEach(optionData => {
                const shouldShow = !selectedCategoryId
                    || optionData.value === ''
                    || optionData.categoryId === selectedCategoryId;

                if (shouldShow) {
                    const option = document.createElement('option');
                    option.value = optionData.value;
                    option.textContent = optionData.text;
                    option.dataset.searchText = optionData.searchText;
                    option.dataset.categoryId = optionData.categoryId;

                    if (optionData.value === currentValue) {
                        option.selected = true;
                    }

                    typeIdSelect.appendChild(option);
                }
            });

            if (typeIdSelect.value !== currentValue) {
                typeIdSelect.value = '';
                subSectionSelect.innerHTML = '<option value="">Select sub-section (Optional)</option>';
                subSectionContainer.style.display = 'none';
            }
        }

        function loadFormSubSections(questionTypeId, selectedSubSectionId) {
            subSectionSelect.innerHTML = '<option value="">Select sub-section (Optional)</option>';

            if (!questionTypeId) {
                subSectionContainer.style.display = 'none';
                return Promise.resolve();
            }

            subSectionContainer.style.display = 'block';

            return fetch(`{{ route('pages.get-sub-sections') }}?question_type_id=${questionTypeId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.length > 0) {
                        data.forEach(subSection => {
                            const option = document.createElement('option');
                            option.value = subSection.id;
                            option.textContent = subSection.name;
                            if (selectedSubSectionId && String(selectedSubSectionId) === String(subSection.id)) {
                                option.selected = true;
                            }
                            subSectionSelect.appendChild(option);
                        });
                    } else {
                        subSectionSelect.innerHTML = '<option value="">No sub-sections available</option>';
                    }
                })
                .catch(error => {
                    console.error('Error fetching sub-sections:', error);
                    subSectionSelect.innerHTML = '<option value="">Error loading sub-sections</option>';
                });
        }

        function restoreCachedUi() {
            const cache = readCache();
            restoringUi = true;

            if (pagesFilterTypeSelect && cache.filterTypeId) {
                pagesFilterTypeSelect.value = cache.filterTypeId;
                if (pagesFilterTypeSelect.value !== String(cache.filterTypeId)) {
                    pagesFilterTypeSelect.value = '';
                }
            }

            populateFilterSubSections(pagesFilterTypeSelect?.value || '', cache.filterSubSectionId || '');
            applyPagesFilter();

            if (!hasOldInput) {
                if (categoryFilterSelect && typeof cache.formCategoryId === 'string') {
                    categoryFilterSelect.value = cache.formCategoryId;
                }

                filterQuestionTypes();

                if (typeIdSelect && cache.formTypeId) {
                    typeIdSelect.value = cache.formTypeId;
                    if (typeIdSelect.value !== String(cache.formTypeId)) {
                        typeIdSelect.value = '';
                    }
                }
            } else {
                filterQuestionTypes();
            }

            const selectedFormTypeId = typeIdSelect?.value || '';
            const selectedFormSubSectionId = hasOldInput
                ? (oldSubSectionId || '')
                : (cache.formSubSectionId || '');

            return loadFormSubSections(selectedFormTypeId, selectedFormSubSectionId).finally(() => {
                restoringUi = false;
                restoreScrollPosition();
                requestAnimationFrame(() => {
                    restoreScrollPosition();
                    setTimeout(restoreScrollPosition, 50);
                });
            });
        }

        categoryFilterSelect?.addEventListener('change', function() {
            filterQuestionTypes();
            saveUiCache();
        });

        typeIdSelect?.addEventListener('change', function() {
            loadFormSubSections(this.value, '').then(saveUiCache);
        });

        subSectionSelect?.addEventListener('change', saveUiCache);

        pagesFilterTypeSelect?.addEventListener('change', function() {
            populateFilterSubSections(this.value, '');
            applyPagesFilter();
            saveUiCache();
        });

        pagesFilterSubSectionSelect?.addEventListener('change', function() {
            applyPagesFilter();
            saveUiCache();
        });

        pagesFilterClearButton?.addEventListener('click', function() {
            if (pagesFilterTypeSelect) {
                pagesFilterTypeSelect.value = '';
            }
            populateFilterSubSections('', '');
            applyPagesFilter();
            saveUiCache();
        });

        questionForm?.addEventListener('submit', saveUiCache);
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', saveUiCache);
        });

        window.addEventListener('scroll', function() {
            if (scrollSaveTimer) {
                clearTimeout(scrollSaveTimer);
            }
            scrollSaveTimer = setTimeout(saveScrollPosition, 120);
        }, { passive: true });

        window.addEventListener('beforeunload', saveUiCache);
        window.addEventListener('pagehide', saveUiCache);

        restoreCachedUi();

        function renderPagesHtmlPreview() {
            const htmlModeOn = document.getElementById('pagesHtmlModeToggle')?.checked ?? true;
            document.querySelectorAll('.pages-html-preview-item').forEach(item => {
                let data = {};
                try {
                    data = JSON.parse(item.querySelector('.pages-html-preview-data')?.textContent || '{}');
                } catch (error) {
                    data = {};
                }
                item.querySelectorAll('[data-html-source]').forEach(field => {
                    window.MocktestHtmlMode.render(field, data[field.dataset.htmlSource] || '', htmlModeOn);
                });
            });
        }

        function renderAddFormHtmlPreview() {
            const htmlModeOn = document.getElementById('addFormHtmlModeToggle')?.checked ?? true;
            window.MocktestHtmlMode.render(document.getElementById('addPreviewQuestion'), document.getElementById('question')?.value || '', htmlModeOn);
            window.MocktestHtmlMode.render(document.getElementById('addPreviewOption1'), document.getElementById('option1')?.value || '', htmlModeOn);
            window.MocktestHtmlMode.render(document.getElementById('addPreviewOption2'), document.getElementById('option2')?.value || '', htmlModeOn);
            window.MocktestHtmlMode.render(document.getElementById('addPreviewOption3'), document.getElementById('option3')?.value || '', htmlModeOn);
            window.MocktestHtmlMode.render(document.getElementById('addPreviewOption4'), document.getElementById('option4')?.value || '', htmlModeOn);
        }

        document.getElementById('pagesHtmlModeToggle')?.addEventListener('change', renderPagesHtmlPreview);
        document.getElementById('addFormHtmlModeToggle')?.addEventListener('change', renderAddFormHtmlPreview);
        ['question', 'option1', 'option2', 'option3', 'option4'].forEach(id => {
            document.getElementById(id)?.addEventListener('input', renderAddFormHtmlPreview);
        });

        renderPagesHtmlPreview();
        renderAddFormHtmlPreview();
    </script>
</x-app-layout>
