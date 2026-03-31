<?php

namespace App\Http\Controllers\Admin\CustomerServices\Blogs;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Models\Blog;

class BlogsController extends Controller
{
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $admin = Auth::guard('admin')->user();
        if (!$admin) {
            return redirect()->route('login')->with('error', 'Unauthorized access.');
        }
        $settings =\App\Models\Settings::first();
        return view('Blogs.create', compact('admin', 'settings'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'titleAr' => 'required|string|max:255',
            'contentAr' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'video' => 'nullable|mimes:mp4,ogx,oga,ogv,ogg,webm|max:50000',
            'is_published' => 'nullable|boolean',
        ], [
            'title.required' => 'English title is required',
            'titleAr.required' => 'Arabic title is required',
            'image.max' => 'The image must not be larger than 2MB',
            'video.max' => 'The video must not be larger than 50MB',
        ]);

        // Prevent uploading both image and video
        if ($request->hasFile('image') && $request->hasFile('video')) {
            return back()->withInput()->withErrors(['error' => 'Cannot upload both image and video. Please choose only one.']);
        }

        DB::beginTransaction();
        try {
            $mediaData = $this->handleMediaUpload($request);

            Blog::create([
                'title' => $validatedData['title'],
                'content' => $validatedData['content'],
                'titleAr' => $validatedData['titleAr'],
                'contentAr' => $validatedData['contentAr'],
                'image' => $mediaData['image'] ?? null,
                'video' => $mediaData['video'] ?? null,
                'author_id' => Auth::guard('admin')->id(),
                'is_published' => $request->boolean('is_published'),
                'published_at' => $request->boolean('is_published') ? now() : null,
            ]);

            DB::commit();
            Log::info('Blog created successfully');

            return redirect()->back()->with('success', 'Blog created successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Blog creation error: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Error creating blog: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing blogs.
     */
    public function createEditBlog(Request $request)
    { 
        $admin = Auth::guard('admin')->user();
        
        if (!$admin) {
            return redirect()->route('login')->with('error', 'Unauthorized access.');
        }

        $searchQuery = $request->input('search');
        $blogs = Blog::search($searchQuery)
            ->with('admin')
            ->orderBy('created_at', 'desc')
            ->paginate(15)
            ->appends(['search' => $searchQuery]);
        $settings =\App\Models\Settings::first();

        return view('Blogs.EditBlog', [
            'blogs' => $blogs,
            'admin' => $admin,
            'searchQuery' => $searchQuery,
            'settings' => $settings,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $admin = Auth::guard('admin')->user();
        if (!$admin) {
            return redirect()->route('login')->with('error', 'Unauthorized access.');
        }
                $settings =\App\Models\Settings::first();

        $blog = Blog::findOrFail($id); 
        return view('Blogs.UpdateBlog', compact('blog', 'admin', 'settings'));
    }

    /**
     * Update the specified blog in storage.
     */
    public function update(Request $request, string $id)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'titleAr' => 'required|string|max:255',
            'contentAr' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'video' => 'nullable|mimes:mp4,ogx,oga,ogv,ogg,webm|max:50000',
            'is_published' => 'nullable|boolean',
        ], [
            'title.required' => 'English title is required',
            'titleAr.required' => 'Arabic title is required',
            'image.max' => 'The image must not be larger than 2MB',
            'video.max' => 'The video must not be larger than 50MB',
        ]);

        DB::beginTransaction();
        try {
            $blog = Blog::findOrFail($id);
            
            // Handle file uploads
            $mediaData = $this->handleMediaUpload($request, $blog);
            
            // Update media fields if new files were uploaded
            if (isset($mediaData['image'])) {
                $validatedData['image'] = $mediaData['image'];
                $validatedData['video'] = null;
            } elseif (isset($mediaData['video'])) {
                $validatedData['video'] = $mediaData['video'];
                $validatedData['image'] = null;
            }
            
            // Update publication status
            $validatedData['is_published'] = $request->boolean('is_published');
            $validatedData['published_at'] = $validatedData['is_published'] ? now() : null;

            $blog->update($validatedData);

            DB::commit();
            Log::info('Blog updated successfully', ['id' => $id]);

            return redirect()
                ->back()
                ->with('success', 'Blog updated successfully');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Blog update error: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Error updating blog: ' . $e->getMessage());
        }
    }

    /**
     * Handle media upload for both create and update
     */
    protected function handleMediaUpload(Request $request, Blog $blog = null)
    {
        $data = [];
        
        // Prevent both image and video upload
        if ($request->hasFile('image') && $request->hasFile('video')) {
            throw new \Exception('Cannot upload both image and video');
        }

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old media if updating
            if ($blog) {
                $this->deleteOldMedia($blog);
            }
            
            $file = $request->file('image');
            $filename = 'blog_'.time().'_'.uniqid().'.'.$file->extension();
            $path = $file->storeAs('blogs', $filename, 'public');
            
            $data['image'] = $filename;
        }

        // Handle video upload
        if ($request->hasFile('video')) {
            // Delete old media if updating
            if ($blog) {
                $this->deleteOldMedia($blog);
            }
            
            $file = $request->file('video');
            $filename = 'blog_'.time().'_'.uniqid().'.'.$file->extension();
            $path = $file->storeAs('blogs', $filename, 'public');
            
            $data['video'] = $filename;
        }

        return $data;
    }

    /**
     * Delete old media files
     */
    protected function deleteOldMedia(Blog $blog)
    {
        if ($blog->image) {
            Storage::disk('public')->delete('blogs/'.$blog->image);
        }
        if ($blog->video) {
            Storage::disk('public')->delete('blogs/'.$blog->video);
        }
    }

    /**
     * Remove the specified blog from storage.
     */
    public function destroy(string $id)
    {
        try {
            DB::beginTransaction();

            $blog = Blog::findOrFail($id);
            
            // Delete associated media files
            $this->deleteOldMedia($blog);
            
            $blog->delete();

            DB::commit();
            Log::info('Blog deleted successfully', ['id' => $id]);

            return redirect()
                ->back()
                ->with('success', 'Blog deleted successfully');
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Blog deletion error: ' . $e->getMessage());
            return back()->with('error', 'Error deleting blog: ' . $e->getMessage());
        }
    }
}