<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;

class ContentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (!auth()->user()->hasAnyRoles('admin') && !auth()->user()->can('root-dev', '')) {
                abort(403, 'Unauthorized action.');
            }
            return $next($request);
        });
    }

    public function saveContent(Request $request)
    {
        try {
            $section = $request->input('section');
            $data = $request->input('data');
            
            // Validate the request
            $request->validate([
                'section' => 'required|string',
                'data' => 'required|array'
            ]);
            
            // Store the content in cache or database
            $contentKey = "welcome_content_{$section}";
            Cache::put($contentKey, $data, now()->addDays(30));
            
            // Also save to a JSON file for persistence
            $contentFile = storage_path("app/content/welcome_{$section}.json");
            $directory = dirname($contentFile);
            
            if (!file_exists($directory)) {
                mkdir($directory, 0755, true);
            }
            
            file_put_contents($contentFile, json_encode($data, JSON_PRETTY_PRINT));
            
            return response()->json([
                'success' => true,
                'message' => 'Content saved successfully'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error saving content: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getContent($section)
    {
        try {
            // Try to get from cache first
            $contentKey = "welcome_content_{$section}";
            $content = Cache::get($contentKey);
            
            if (!$content) {
                // Try to get from file
                $contentFile = storage_path("app/content/welcome_{$section}.json");
                if (file_exists($contentFile)) {
                    $content = json_decode(file_get_contents($contentFile), true);
                    Cache::put($contentKey, $content, now()->addDays(30));
                }
            }
            
            return response()->json([
                'success' => true,
                'content' => $content
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error loading content: ' . $e->getMessage()
            ], 500);
        }
    }
} 