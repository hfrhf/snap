<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SnapCopy - AI Product Description Generator</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .glass-effect {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .drop-zone {
            transition: all 0.3s ease;
        }
        .drop-zone.dragover {
            border-color: #667eea;
            background: rgba(102, 126, 234, 0.1);
            transform: scale(1.02);
        }
        .spinner {
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top: 3px solid white;
            width: 24px;
            height: 24px;
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-900 via-purple-900 to-gray-900 min-h-screen text-white">
    
    <!-- Header -->
    <header class="py-6 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-pink-500 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <h1 class="text-2xl font-bold">SnapCopy</h1>
            </div>
            <a href="{{ route('settings.index') }}" class="px-4 py-2 bg-white bg-opacity-10 hover:bg-opacity-20 rounded-lg transition-all duration-200 flex items-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                <span>Settings</span>
            </a>
        </div>
    </header>

    <!-- API Key Alert -->
    @if(!$hasApiKey)
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-6">
        <div class="bg-yellow-500 bg-opacity-20 border border-yellow-500 rounded-lg p-4 flex items-start space-x-3">
            <svg class="w-6 h-6 text-yellow-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
            </svg>
            <div>
                <h3 class="font-semibold text-yellow-300">API Key Required</h3>
                <p class="text-yellow-100 text-sm mt-1">Please configure your Google Gemini API key in <a href="{{ route('settings.index') }}" class="underline font-medium">Settings</a> to start generating descriptions.</p>
            </div>
        </div>
    </div>
    @endif

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
        <div class="grid lg:grid-cols-2 gap-8">
            
            <!-- Left Column: Input Section -->
            <div class="space-y-6">
                <div class="glass-effect rounded-2xl p-8">
                    <h2 class="text-xl font-semibold mb-6">Upload Product Image</h2>
                    
                    <!-- Drop Zone -->
                    <div id="dropZone" class="drop-zone border-2 border-dashed border-gray-600 rounded-xl p-8 text-center cursor-pointer hover:border-purple-500 transition-all">
                        <input type="file" id="imageInput" accept="image/*" class="hidden">
                        <div id="uploadPrompt">
                            <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                            </svg>
                            <p class="text-lg font-medium mb-2">Drop your image here</p>
                            <p class="text-sm text-gray-400">or click to browse</p>
                            <p class="text-xs text-gray-500 mt-2">Supports: JPG, PNG, GIF, WebP (Max 10MB)</p>
                        </div>
                        <div id="imagePreview" class="hidden">
                            <img id="previewImg" src="" alt="Preview" class="max-h-64 mx-auto rounded-lg shadow-lg">
                            <button type="button" id="removeImage" class="mt-4 text-sm text-red-400 hover:text-red-300">Remove Image</button>
                        </div>
                    </div>

                    <!-- Language Selector -->
                    <div class="mt-6">
                        <label class="block text-sm font-medium mb-2">Language</label>
                        <select id="language" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500 transition-all">
                            <option value="English">English</option>
                            <option value="Arabic">العربية (Arabic)</option>
                            <option value="French">Français (French)</option>
                            <option value="Spanish">Español (Spanish)</option>
                            <option value="German">Deutsch (German)</option>
                            <option value="Italian">Italiano (Italian)</option>
                            <option value="Portuguese">Português (Portuguese)</option>
                            <option value="Chinese">中文 (Chinese)</option>
                            <option value="Japanese">日本語 (Japanese)</option>
                        </select>
                    </div>

                    <!-- Tone Selector -->
                    <div class="mt-6">
                        <label class="block text-sm font-medium mb-2">Tone</label>
                        <select id="tone" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500 transition-all">
                            <option value="professional">Professional & Trustworthy</option>
                            <option value="enthusiastic">Enthusiastic & Hype</option>
                            <option value="minimalist">Minimalist & Clean</option>
                            <option value="humorous">Humorous & Witty</option>
                        </select>
                    </div>

                    <!-- Generate Button -->
                    <button id="generateBtn" class="w-full mt-6 bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white font-semibold py-4 rounded-lg transition-all duration-200 transform hover:scale-105 disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none flex items-center justify-center space-x-2">
                        <span id="btnText">Generate Description</span>
                        <div id="btnSpinner" class="spinner hidden"></div>
                    </button>
                </div>
            </div>

            <!-- Right Column: Output Section -->
            <div class="space-y-6">
                <div class="glass-effect rounded-2xl p-8">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-xl font-semibold">Generated Description</h2>
                        <button id="copyBtn" class="hidden px-4 py-2 bg-green-600 hover:bg-green-700 rounded-lg transition-all duration-200 flex items-center space-x-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                            </svg>
                            <span>Copy</span>
                        </button>
                    </div>

                    <!-- Placeholder -->
                    <div id="outputPlaceholder" class="text-center py-16">
                        <svg class="w-20 h-20 mx-auto text-gray-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <p class="text-gray-400">Your generated description will appear here</p>
                    </div>

                    <!-- Output Content -->
                    <div id="outputContent" class="hidden prose prose-invert max-w-none">
                        <div id="generatedHtml" class="bg-gray-800 bg-opacity-50 rounded-lg p-6"></div>
                    </div>

                    <!-- Error Display -->
                    <div id="errorDisplay" class="hidden bg-red-500 bg-opacity-20 border border-red-500 rounded-lg p-4">
                        <p class="text-red-300 text-sm" id="errorMessage"></p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        // CSRF Token Setup
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        // Elements
        const dropZone = document.getElementById('dropZone');
        const imageInput = document.getElementById('imageInput');
        const uploadPrompt = document.getElementById('uploadPrompt');
        const imagePreview = document.getElementById('imagePreview');
        const previewImg = document.getElementById('previewImg');
        const removeImageBtn = document.getElementById('removeImage');
        const generateBtn = document.getElementById('generateBtn');
        const btnText = document.getElementById('btnText');
        const btnSpinner = document.getElementById('btnSpinner');
        const outputPlaceholder = document.getElementById('outputPlaceholder');
        const outputContent = document.getElementById('outputContent');
        const generatedHtml = document.getElementById('generatedHtml');
        const copyBtn = document.getElementById('copyBtn');
        const errorDisplay = document.getElementById('errorDisplay');
        const errorMessage = document.getElementById('errorMessage');
        const languageSelect = document.getElementById('language');
        const toneSelect = document.getElementById('tone');

        let selectedFile = null;

        // Drop Zone Click
        dropZone.addEventListener('click', () => {
            if (!imagePreview.classList.contains('hidden')) return;
            imageInput.click();
        });

        // File Input Change
        imageInput.addEventListener('change', (e) => {
            handleFile(e.target.files[0]);
        });

        // Drag and Drop
        dropZone.addEventListener('dragover', (e) => {
            e.preventDefault();
            dropZone.classList.add('dragover');
        });

        dropZone.addEventListener('dragleave', () => {
            dropZone.classList.remove('dragover');
        });

        dropZone.addEventListener('drop', (e) => {
            e.preventDefault();
            dropZone.classList.remove('dragover');
            handleFile(e.dataTransfer.files[0]);
        });

        // Handle File
        function handleFile(file) {
            if (!file || !file.type.startsWith('image/')) {
                showError('Please select a valid image file');
                return;
            }

            if (file.size > 10 * 1024 * 1024) {
                showError('Image size must be less than 10MB');
                return;
            }

            selectedFile = file;
            const reader = new FileReader();
            reader.onload = (e) => {
                previewImg.src = e.target.result;
                uploadPrompt.classList.add('hidden');
                imagePreview.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        }

        // Remove Image
        removeImageBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            selectedFile = null;
            imageInput.value = '';
            uploadPrompt.classList.remove('hidden');
            imagePreview.classList.add('hidden');
            previewImg.src = '';
        });

        // Generate Description
        generateBtn.addEventListener('click', async () => {
            if (!selectedFile) {
                showError('Please upload an image first');
                return;
            }

            // Hide previous results
            outputPlaceholder.classList.add('hidden');
            outputContent.classList.add('hidden');
            errorDisplay.classList.add('hidden');
            copyBtn.classList.add('hidden');

            // Show loading state
            generateBtn.disabled = true;
            btnText.textContent = 'Generating...';
            btnSpinner.classList.remove('hidden');

            const formData = new FormData();
            formData.append('image', selectedFile);
            formData.append('language', languageSelect.value);
            formData.append('tone', toneSelect.value);

            try {
                const response = await fetch('{{ route("generator.generate") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    generatedHtml.innerHTML = data.content;
                    outputContent.classList.remove('hidden');
                    outputContent.classList.add('fade-in');
                    copyBtn.classList.remove('hidden');
                } else {
                    showError(data.error || 'Failed to generate description');
                }
            } catch (error) {
                showError('Network error. Please try again.');
                console.error('Error:', error);
            } finally {
                generateBtn.disabled = false;
                btnText.textContent = 'Generate Description';
                btnSpinner.classList.add('hidden');
            }
        });

        // Copy to Clipboard
        copyBtn.addEventListener('click', async () => {
            const htmlContent = generatedHtml.innerHTML;
            
            try {
                await navigator.clipboard.writeText(htmlContent);
                const originalText = copyBtn.innerHTML;
                copyBtn.innerHTML = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span>Copied!</span>';
                
                setTimeout(() => {
                    copyBtn.innerHTML = originalText;
                }, 2000);
            } catch (error) {
                showError('Failed to copy to clipboard');
            }
        });

        // Show Error
        function showError(message) {
            errorMessage.textContent = message;
            errorDisplay.classList.remove('hidden');
            outputPlaceholder.classList.add('hidden');
            outputContent.classList.add('hidden');
            
            setTimeout(() => {
                errorDisplay.classList.add('hidden');
                if (outputContent.classList.contains('hidden')) {
                    outputPlaceholder.classList.remove('hidden');
                }
            }, 5000);
        }
    </script>
</body>
</html>
