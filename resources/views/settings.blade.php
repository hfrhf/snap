<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Settings - SnapCopy</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        .glass-effect {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-900 via-purple-900 to-gray-900 min-h-screen text-white">
    
    <!-- Header -->
    <header class="py-6 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-pink-500 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <h1 class="text-2xl font-bold">SnapCopy Settings</h1>
            </div>
            <a href="{{ route('generator.index') }}" class="px-4 py-2 bg-white bg-opacity-10 hover:bg-opacity-20 rounded-lg transition-all duration-200 flex items-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                <span>Back to Generator</span>
            </a>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
        
        <!-- Success Message -->
        @if(session('success'))
        <div class="mb-6 bg-green-500 bg-opacity-20 border border-green-500 rounded-lg p-4 flex items-center space-x-3">
            <svg class="w-6 h-6 text-green-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <p class="text-green-300">{{ session('success') }}</p>
        </div>
        @endif

        <!-- Settings Form -->
        <div class="glass-effect rounded-2xl p-8">
            <h2 class="text-2xl font-semibold mb-2">API Configuration</h2>
            <p class="text-gray-400 mb-8">Configure your Google Gemini API key to enable AI-powered description generation.</p>

            <form method="POST" action="{{ route('settings.update') }}" class="space-y-6">
                @csrf

                <!-- API Key Input -->
                <div>
                    <label for="gemini_api_key" class="block text-sm font-medium mb-2">
                        Google Gemini API Key
                        <span class="text-red-400">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="gemini_api_key" 
                        name="gemini_api_key" 
                        value="{{ old('gemini_api_key', $apiKey) }}"
                        class="w-full bg-gray-800 border @error('gemini_api_key') border-red-500 @else border-gray-700 @enderror rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500 transition-all font-mono text-sm"
                        placeholder="AIzaSy..."
                        required
                    >
                    @error('gemini_api_key')
                        <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Info Box -->
                <div class="bg-blue-500 bg-opacity-10 border border-blue-500 rounded-lg p-4">
                    <div class="flex items-start space-x-3">
                        <svg class="w-6 h-6 text-blue-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div class="text-sm text-blue-200">
                            <p class="font-semibold mb-2">How to get your API Key:</p>
                            <ol class="list-decimal list-inside space-y-1 ml-2">
                                <li>Visit <a href="https://aistudio.google.com/app/apikey" target="_blank" class="underline hover:text-blue-100">Google AI Studio</a></li>
                                <li>Sign in with your Google account</li>
                                <li>Click "Get API Key" or "Create API Key"</li>
                                <li>Copy your key and paste it above</li>
                            </ol>
                            <p class="mt-3 text-xs text-blue-300">
                                <strong>Note:</strong> Your API key is stored securely and never shared. This is a BYOK (Bring Your Own Key) system.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="flex justify-end space-x-4">
                    <a href="{{ route('generator.index') }}" class="px-6 py-3 bg-gray-700 hover:bg-gray-600 rounded-lg transition-all duration-200">
                        Cancel
                    </a>
                    <button type="submit" class="px-6 py-3 bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 rounded-lg transition-all duration-200 transform hover:scale-105 font-semibold">
                        Save Settings
                    </button>
                </div>
            </form>
        </div>

        <!-- Additional Info -->
        <div class="mt-8 glass-effect rounded-2xl p-8">
            <h3 class="text-xl font-semibold mb-4">About SnapCopy</h3>
            <div class="space-y-3 text-gray-300 text-sm">
                <p>
                    <strong class="text-white">SnapCopy</strong> is a self-hosted AI-powered product description generator that uses Google's Gemini 1.5 Flash model with vision capabilities.
                </p>
                <p>
                    <strong class="text-white">Features:</strong>
                </p>
                <ul class="list-disc list-inside ml-4 space-y-1">
                    <li>Multi-language support (9+ languages)</li>
                    <li>4 different writing tones</li>
                    <li>Image analysis using AI vision</li>
                    <li>HTML-formatted output ready for e-commerce</li>
                    <li>One-click copy to clipboard</li>
                </ul>
                <p class="mt-4">
                    <strong class="text-white">Privacy:</strong> All processing happens on your server. Images are sent directly to Google's API and are not stored permanently.
                </p>
            </div>
        </div>
    </main>
</body>
</html>
