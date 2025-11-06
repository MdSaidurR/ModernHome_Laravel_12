<?php

namespace App\Http\Controllers\Admin;

use App\Models\Blog;
use App\Http\Controllers\Controller;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    private function authorizeAdmin()
    {
        if (Auth::user()->utype !== 'Admin') {
            abort(403);
        }
    }

    public function index(Request $request)
    {
        $this->authorizeAdmin();

        $query = Blog::query();
        if ($request->filled('keyword')) {
            $query->where('title', 'like', '%' . $request->keyword . '%');
        }

        $blogs = $query->latest('id')->paginate(60);

        return view('admin.blog.list', compact('blogs'));
    }

    public function create()
    {
        $this->authorizeAdmin();

        return view('admin.blog.create');
    }

    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $request->validate([
            'image' => 'required|image|mimes:png,jpg,jpeg,webp|max:2048',
            'author' => 'required|string',
            'category' => 'required|string',
            'status' => 'required|string|in:draft,publish',
            'title' => 'required|string',
            'subtitle' => 'nullable|string',
            'slug' => 'required|unique:blogs,slug',
            'description' => 'nullable|string',
            'caption' => 'nullable|string',
            'alt' => 'required|string',
        ]);

        $description = $request->description;

        $dom = new \DomDocument();
        libxml_use_internal_errors(true);
        $dom->loadHtml(mb_convert_encoding($description, 'HTML-ENTITIES', 'UTF-8'), LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();

        $images = $dom->getElementsByTagName('img');
        foreach ($images as $index => $img) {
            $src = $img->getAttribute('src');
            if (strpos($src, 'data:image') === 0) {
                list($type, $data) = explode(';', $src);
                list(, $data) = explode(',', $data);
                $imageData = base64_decode($data);

                $imageName = 'desc_' . time() . '_' . $index . '.png';
                $uploadPath = '/admin-assets/uploads/blogImg/' . $imageName;
                $fullPath = public_path($uploadPath);

                file_put_contents($fullPath, $imageData);
                $img->setAttribute('src', $uploadPath);
            }
        }

        $description = mb_convert_encoding($dom->saveHTML(), 'UTF-8', 'HTML-ENTITIES');

        $blog = new Blog();
        $blog->author = $request->author;
        $blog->category = $request->category;
        $blog->status = $request->status;
        $blog->title = $request->title;
        $blog->subtitle = $request->subtitle;
        $blog->slug = $request->slug;
        $blog->description = $description;
        $blog->caption = $request->caption;
        $blog->alt = $request->alt;
        $blog->user_id = auth()->id();

        if ($request->hasFile('image')) {
            $file_name = 'blog_' . Carbon::now()->timestamp . '.' . $request->file('image')->getClientOriginalExtension();
            $this->GenerateImage($request->file('image'), $file_name);
            $blog->image = $file_name;
        }

        $blog->save();

        return redirect()->route('admin.blog.list')->with('status', 'Blog has been added successfully.');
    }

    public function edit($id)
    {
        $this->authorizeAdmin();

        $blog = Blog::findOrFail($id);

        return view('admin.blog.edit', compact('blog'));
    }

    public function update(Request $request, $id)
    {
        $this->authorizeAdmin();

        $request->validate([
            'image' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
            'author' => 'required|string',
            'category' => 'required|string',
            'status' => 'required|string|in:draft,publish',
            'title' => 'required|string',
            'subtitle' => 'nullable|string',
            'slug' => 'required|string|unique:blogs,slug,' . $id,
            'description' => 'nullable|string',
            'caption' => 'nullable|string',
            'alt' => 'required|string',
        ]);

        $blog = Blog::findOrFail($id);

        $oldDescription = $blog->description;
        $newDescription = $request->description;

        $dom = new \DomDocument();
        libxml_use_internal_errors(true);
        $dom->loadHtml(mb_convert_encoding($newDescription, 'HTML-ENTITIES', 'UTF-8'), LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();

        $images = $dom->getElementsByTagName('img');
        $usedImagePaths = [];

        foreach ($images as $index => $img) {
            $src = $img->getAttribute('src');
            if (strpos($src, 'data:image') === 0) {
                list($type, $data) = explode(';', $src);
                list(, $data) = explode(',', $data);
                $imageData = base64_decode($data);

                $imageName = 'desc_' . time() . '_' . $index . '.png';
                $uploadPath = '/admin-assets/uploads/blogImg/' . $imageName;
                $fullPath = public_path($uploadPath);

                file_put_contents($fullPath, $imageData);
                $img->setAttribute('src', $uploadPath);
                $usedImagePaths[] = $uploadPath;
            } else {
                $usedImagePaths[] = $src;
            }
        }

        $updatedDescription = mb_convert_encoding($dom->saveHTML(), 'UTF-8', 'HTML-ENTITIES');

        $this->deleteUnusedDescriptionImages($oldDescription, $usedImagePaths);

        $blog->author = $request->author;
        $blog->category = $request->category;
        $blog->status = $request->status;
        $blog->title = $request->title;
        $blog->subtitle = $request->subtitle;
        $blog->slug = $request->slug;
        $blog->description = $updatedDescription;
        $blog->caption = $request->caption;
        $blog->alt = $request->alt;

        if ($request->hasFile('image')) {
            if ($blog->image && File::exists(public_path('admin-assets/uploads/BlogImg/' . $blog->image))) {
                File::delete(public_path('admin-assets/uploads/blogImg/' . $blog->image));
            }

            $file_name = Carbon::now()->timestamp . '.' . $request->file('image')->extension();
            $this->GenerateImage($request->file('image'), $file_name);
            $blog->image = $file_name;
        }

        $blog->save();

        return redirect()->route('admin.blog.list')->with('status', 'News post has been updated successfully.');
    }

    public function show($category, $id)
        {
            $this->authorizeAdmin();

            $singleNews = Blog::findOrFail($id);

            if ($singleNews->category !== $category) {
                abort(404);
            }

            return view('admin.blog.singleNewsDetails', compact('singleNews'));
        }

     public function updateStatus($id)
        {
            $blog = Blog::find($id);

            if ($blog) {

                $blog->status = 'draft';
                $blog->save();

                return response()->json(['status' => true, 'message' => 'Blog has been deleted successfully']);
            }

            return response()->json(['status' => false, 'message' => 'Blog is not found']);
        }


    private function deleteUnusedDescriptionImages($oldDescription, $newImagePaths = [])
    {
        $dom = new \DomDocument();
        libxml_use_internal_errors(true);
        $dom->loadHtml(mb_convert_encoding($oldDescription, 'HTML-ENTITIES', 'UTF-8'));
        libxml_clear_errors();

        $images = $dom->getElementsByTagName('img');

        foreach ($images as $img) {
            $src = $img->getAttribute('src');
            $fullPath = public_path($src);
            if (strpos($src, '/admin-assets/uploads/blogImg/') !== false && !in_array($src, $newImagePaths)) {
                if (File::exists($fullPath)) {
                    File::delete($fullPath);
                }
            }
        }
    }

     public function GenerateImage($imageFile, $imageName)
        {
            $manager = new ImageManager(new Driver());
            $image = $manager->read($imageFile);

            $destination = public_path('admin-assets/uploads/blogImg');

            if (!is_dir($destination)) {
                mkdir($destination, 0755, true);
            }

            $size = [870, 583];

            $image->cover($size[0], $size[1])
                ->save($destination . '/' . $imageName);
        }
}
