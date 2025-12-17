<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Services\GeminiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class GeneratorController extends Controller
{
    /**
     * Display the main generator interface
     */
    public function index()
    {
        $apiKey = Setting::get('gemini_api_key');
        
        return view('generator', [
            'hasApiKey' => !empty($apiKey)
        ]);
    }

    /**
     * Generate product description
     */
    public function generate(Request $request)
    {
        // Validate the request
        $validator = Validator::make($request->all(), [
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
            'language' => 'required|string',
            'tone' => 'required|string|in:professional,enthusiastic,minimalist,humorous'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => $validator->errors()->first()
            ], 422);
        }

        // Check if API key is configured
        $apiKey = Setting::get('gemini_api_key');
        if (empty($apiKey)) {
            return response()->json([
                'success' => false,
                'error' => 'Please configure your Gemini API key in settings first.'
            ], 400);
        }

        try {
            // Get the uploaded image
            $image = $request->file('image');
            
            // Convert image to base64
            $imageData = file_get_contents($image->getRealPath());
            $base64Image = base64_encode($imageData);

            // Initialize Gemini service
            $geminiService = new GeminiService($apiKey);

            // Generate description
            $result = $geminiService->generateDescription(
                $base64Image,
                $request->input('language'),
                $request->input('tone')
            );

            if (!$result['success']) {
                return response()->json([
                    'success' => false,
                    'error' => $result['error']
                ], 500);
            }

            return response()->json([
                'success' => true,
                'content' => $result['content']
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'An unexpected error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display settings page
     */
    public function settings()
    {
        $apiKey = Setting::get('gemini_api_key', '');
        
        return view('settings', [
            'apiKey' => $apiKey
        ]);
    }

    /**
     * Update settings
     */
    public function updateSettings(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'gemini_api_key' => 'required|string|min:20'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        Setting::set('gemini_api_key', $request->input('gemini_api_key'));

        return redirect()->route('settings.index')->with('success', 'API Key saved successfully!');
    }
}
