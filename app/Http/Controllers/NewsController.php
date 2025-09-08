<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Http\Response;

class NewsController extends Controller
{
    public function publicIndex(Request $request)
    {
        $news = News::where('is_published', true)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(9)
            ->withQueryString();

        return view('news', compact('news'));
    }

    public function publicShow(string $slug)
    {
        $post = News::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        return view('news-show', compact('post'));
    }

    public function serveImage($path)
    {
        // Log the request for debugging
        Log::info('Image request for path: ' . $path);
        
        // Security: Only allow specific image paths
        $allowedPaths = ['news/thumbnails/'];
        
        // Check if the path starts with allowed directories
        $isAllowed = false;
        foreach ($allowedPaths as $allowedPath) {
            if (str_starts_with($path, $allowedPath)) {
                $isAllowed = true;
                break;
            }
        }
        
        if (!$isAllowed) {
            Log::warning('Access denied for path: ' . $path);
            abort(403, 'Access denied');
        }
        
        // Check if file exists
        if (!Storage::disk('public')->exists($path)) {
            Log::warning('File not found: ' . $path);
            abort(404, 'Image not found');
        }
        
        // Get file contents
        $file = Storage::disk('public')->get($path);
        $fullPath = Storage::disk('public')->path($path);
        $mimeType = mime_content_type($fullPath);
        
        Log::info('Serving image: ' . $path . ' (MIME: ' . $mimeType . ')');
        
        // Return image with proper headers
        return response($file, 200)
            ->header('Content-Type', $mimeType)
            ->header('Cache-Control', 'public, max-age=31536000'); // Cache for 1 year
    }

    public function index(Request $request)
    {
        $q = trim((string) $request->input('q', ''));

        $news = News::with('author')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('title', 'like', "%$q%")
                        ->orWhere('excerpt', 'like', "%$q%")
                        ->orWhere('content', 'like', "%$q%");
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('superadmin.news', compact('news', 'q'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:news,slug'],
            'excerpt' => ['nullable', 'string'],
            'content' => ['required', 'string'],
            'is_published' => ['sometimes', 'boolean'],
            'thumbnail_file' => ['nullable', 'image', 'max:2048'],
        ]);

        $data['author_id'] = Auth::id();
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
        }
        if (!empty($data['is_published'])) {
            $data['published_at'] = now();
        }

        // Handle thumbnail upload
        if ($request->hasFile('thumbnail_file')) {
            $file = $request->file('thumbnail_file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('news/thumbnails', $filename, 'public');
            $data['thumbnail_url'] = $path; // Store just the path, not the full URL
        }

        News::create($data);

        return back()->with('success', 'News created.');
    }

    public function update(Request $request, News $news)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:news,slug,' . $news->id],
            'excerpt' => ['nullable', 'string'],
            'content' => ['required', 'string'],
            'is_published' => ['nullable', 'boolean'],
            'thumbnail_file' => ['nullable', 'image', 'max:2048'],
        ]);

        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
        }
        
        // Convert checkbox value to boolean
        $data['is_published'] = (bool) ($data['is_published'] ?? false);
        
        $wasPublished = (bool) $news->is_published;
        $nowPublished = (bool) $data['is_published'];
        if (!$wasPublished && $nowPublished && empty($news->published_at)) {
            $data['published_at'] = now();
        }
        if ($wasPublished && !$nowPublished) {
            $data['published_at'] = null;
        }

        // Handle thumbnail upload
        if ($request->hasFile('thumbnail_file')) {
            // Delete old thumbnail if it's a local file
            if ($news->thumbnail_url && !str_starts_with($news->thumbnail_url, 'http')) {
                Storage::disk('public')->delete($news->thumbnail_url);
            }
            
            $file = $request->file('thumbnail_file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('news/thumbnails', $filename, 'public');
            $data['thumbnail_url'] = $path; // Store just the path, not the full URL
        }

        // Ensure we don't accidentally clear the thumbnail when no new file is uploaded
        // Only update with provided keys
        $news->fill($data);
        $news->save();

        return back()->with('success', 'News updated.');
    }

    public function destroy(News $news)
    {
        $news->delete();
        return back()->with('success', 'News deleted.');
    }

    public function togglePublish(News $news)
    {
        $news->is_published = !$news->is_published;
        $news->published_at = $news->is_published ? now() : null;
        $news->save();
        return back()->with('success', 'Publish status updated.');
    }
}


