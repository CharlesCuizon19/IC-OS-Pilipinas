<?php

namespace App\Http\Controllers;

use App\Models\authors;
use App\Models\authors_channel;
use App\Models\blogs;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\files;
use App\Models\images;
use App\Models\categories;
use App\Models\blog_images;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class BlogsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $blogs = blogs::with(['categories', 'images', 'images.files'])->get();
        return view('admin.pages.blogs.blog', compact('blogs'));
    }

    public function store(Request $request)
    {
        try {

            DB::beginTransaction();

            //get the current user id
            $user = auth()->user();

            $category = new categories();

            $category->description = $request->input('description');
            $category->save();

            $files = new files();

            if ($request->has('file')) {
                $file = $request->file('file');
                $fileName = time() . '.' . $file->getClientOriginalExtension();
                $filePath = $file->move(public_path('uploads'), $fileName);
                $filePath = 'uploads/' . $fileName;
                $files->image_path = $filePath;
                $files->save();
            }

            $image = new images();

            $image->uploaded_by_id = $user->id ?? null;
            $image->alt_text = $request->input('alt_text') ?? null;
            $image->file_id = $files->id;
            $image->save();

            $blog = new blogs();

            $blog->category_id = $category->id;
            $blog->slug = $request->input('slug');
            $blog->title = $request->input('title');
            $blog->context = $request->input('context');
            $blog->date_issued = $request->input('date_issued');
            $blog->read_duration = $request->input('read_duration');
            $blog->cover_image_id = $image->id;

            $blog->save();

            $authors = new authors();

            foreach ($request->input('authors', []) as $authorName) {
                // Skip empty or invalid author names
                if (empty($authorName) || !is_string($authorName) || strlen(trim($authorName)) === 0) {
                    continue;
                }

                // Trim the author name to avoid issues with whitespace
                $authorName = trim($authorName);

                // Check if the author already exists
                $existingAuthor = authors::where('name', $authorName)->first();

                if (!$existingAuthor) {
                    // Create new author
                    try {
                        $existingAuthor = authors::create([
                            'name' => $authorName
                        ]);
                    } catch (\Exception $e) {
                        // Log the error and skip this author
                        Log::error("Failed to create author: {$authorName}", ['error' => $e->getMessage()]);
                        continue;
                    }
                }

                // Ensure the author has an ID
                if (!$existingAuthor->id) {
                    Log::error("Author ID is null for author: {$authorName}");
                    continue;
                }

                // Create entry in authors_channels
                authors_channel::create([
                    'author_id' => $existingAuthor->id,
                    'blog_id' => $blog->id
                ]);
            }

            /**
             * MULTIPLE RELATED IMAGES
             */
            if ($request->hasFile('files')) {
                foreach ($request->file('files') as $uploaded) {
                    // Save to files table
                    $fileRecord = new files();
                    $fileName = time() . '_' . uniqid() . '.' . $uploaded->getClientOriginalExtension();
                    $uploaded->move(public_path('uploads'), $fileName);
                    $filePath = 'uploads/' . $fileName;
                    $fileRecord->image_path = $filePath;
                    $fileRecord->save();

                    // Save to images table
                    $imageRecord = new images();
                    $imageRecord->uploaded_by_id = $user->id ?? null;
                    $imageRecord->alt_text = null; // or use $request->input('alt_texts')[$i] if form sends multiple
                    $imageRecord->file_id = $fileRecord->id;
                    $imageRecord->save();

                    // Link to blog through blog_images
                    $blogImage = new blog_images();
                    $blogImage->image_id = $imageRecord->id;
                    $blogImage->blog_id = $blog->id;
                    $blogImage->type = 'related'; // you can adjust as needed
                    $blogImage->caption = 'null';   // or pull from form input
                    $blogImage->save();
                }
            }

            DB::commit();

            return redirect()->route('show.blogs')->with('success', 'Blog created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Blog store failed', [
                'message' => $e->getMessage(),
            ]);

            return view('admin.pages.blogs.createBlog')->with('error', 'Error in creating blog. Please try again. ');
        }
    }


    public function update(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            // Get current user
            $user = auth()->user();

            // Load blog
            $blog = blogs::findOrFail($id);

            // Update Category
            $category = $blog->category_id ? categories::find($blog->category_id) : new categories();
            $category->description = $request->input('description', $category->description ?? '');
            $category->save();

            // Update blog's category_id if it was newly created
            if (!$blog->category_id) {
                $blog->category_id = $category->id;
            }

            // Handle Thumbnail Image
            if ($request->hasFile('file')) {
                // Delete old cover image if exists
                if ($blog->cover_image_id) {
                    $oldImage = images::find($blog->cover_image_id);
                    if ($oldImage && $oldImage->file_id) {
                        $oldFile = files::find($oldImage->file_id);
                        if ($oldFile && file_exists(public_path($oldFile->image_path))) {
                            unlink(public_path($oldFile->image_path));
                            $oldFile->delete();
                        }
                        $oldImage->delete();
                    }
                }

                // Save new file
                $file = $request->file('file');
                $fileName = time() . '.' . $file->getClientOriginalExtension();
                $filePath = $file->move(public_path('uploads'), $fileName);
                $filePath = 'uploads/' . $fileName;

                $files = new files();
                $files->image_path = $filePath;
                $files->save();

                // Save new image
                $image = new images();
                $image->uploaded_by_id = $user->id ?? null;
                $image->alt_text = $request->input('alt_text') ?? null;
                $image->file_id = $files->id;
                $image->save();

                $blog->cover_image_id = $image->id;
            } else {
                // Update alt_text if provided and image exists
                if ($blog->cover_image_id && $request->filled('alt_text')) {
                    $image = images::find($blog->cover_image_id);
                    if ($image) {
                        $image->alt_text = $request->input('alt_text', $image->alt_text);
                        $image->save();
                    }
                }
            }

            // Update Blog
            $blog->slug = $request->input('slug') ?? $blog->slug;
            $blog->title = $request->input('title') ?? $blog->title;
            $blog->context = $request->input('context') ?? $blog->context;
            $blog->date_issued = $request->input('date_issued') ?? $blog->date_issued;
            $blog->read_duration = $request->input('read_duration') ?? $blog->read_duration;
            $blog->save();

            // Handle Authors
            // Clear existing authors
            authors_channel::where('blog_id', $blog->id)->delete();

            // Process authors from the hidden authors[] input
            $authorNames = $request->input('authors', []);
            if (is_string($authorNames)) {
                $authorNames = json_decode($authorNames, true) ?? [];
            }

            foreach ($authorNames as $authorName) {
                // Skip empty or invalid author names
                if (empty($authorName) || !is_string($authorName) || strlen(trim($authorName)) === 0) {
                    continue;
                }

                // Trim the author name
                $authorName = trim($authorName);

                // Check if the author already exists
                $existingAuthor = authors::where('name', $authorName)->first();

                if (!$existingAuthor) {
                    // Create new author
                    try {
                        $existingAuthor = authors::create([
                            'name' => $authorName
                        ]);
                    } catch (\Exception $e) {
                        Log::error("Failed to create author: {$authorName}", ['error' => $e->getMessage()]);
                        continue;
                    }
                }

                // Create entry in authors_channels one by one
                if ($existingAuthor->id) {
                    authors_channel::create([
                        'author_id' => $existingAuthor->id,
                        'blog_id' => $blog->id
                    ]);
                }
            }

            // Process new author from new_author input (if provided)
            $newAuthorName = $request->input('new_author');
            if (!empty($newAuthorName) && is_string($newAuthorName) && strlen(trim($newAuthorName)) > 0) {
                $newAuthorName = trim($newAuthorName);

                // Check if the new author already exists
                $existingAuthor = authors::where('name', $newAuthorName)->first();

                if (!$existingAuthor) {
                    // Create new author
                    try {
                        $existingAuthor = authors::create([
                            'name' => $newAuthorName
                        ]);
                    } catch (\Exception $e) {
                        Log::error("Failed to create author: {$newAuthorName}", ['error' => $e->getMessage()]);
                    }
                }

                // Create entry in authors_channels for new author
                if ($existingAuthor && $existingAuthor->id) {
                    authors_channel::create([
                        'author_id' => $existingAuthor->id,
                        'blog_id' => $blog->id
                    ]);
                }
            }

            // Handle Related Images
            $existingImages = json_decode($request->input('existing_images', '[]'), true) ?? [];
            $currentImagePaths = $blog->blog_images()->with('images.files')->get()->pluck('images.files.image_path')->filter()->toArray();

            // Delete related images not in existing_images
            foreach ($currentImagePaths as $path) {
                $fullPath = asset($path);
                if (!in_array($fullPath, $existingImages)) {
                    $blogImage = $blog->blog_images()->whereHas('images.files', fn($q) => $q->where('image_path', $path))->first();
                    if ($blogImage) {
                        $image = $blogImage->images;
                        if ($image && $image->file_id) {
                            $file = files::find($image->file_id);
                            if ($file && file_exists(public_path($file->image_path))) {
                                unlink(public_path($file->image_path));
                            }
                            $file?->delete();
                        }
                        $image?->delete();
                        $blogImage->delete();
                    }
                }
            }

            // Save new related images
            if ($request->hasFile('files')) {
                foreach ($request->file('files') as $uploaded) {
                    // Save to files table
                    $fileRecord = new files();
                    $fileName = time() . '_' . uniqid() . '.' . $uploaded->getClientOriginalExtension();
                    $filePath = $uploaded->move(public_path('uploads'), $fileName);
                    $filePath = 'uploads/' . $fileName;
                    $fileRecord->image_path = $filePath;
                    $fileRecord->save();

                    // Save to images table
                    $imageRecord = new images();
                    $imageRecord->uploaded_by_id = $user->id ?? null;
                    $imageRecord->alt_text = null; // Can be extended if alt_texts provided
                    $imageRecord->file_id = $fileRecord->id;
                    $imageRecord->save();

                    // Link to blog through blog_images
                    $blogImage = new blog_images();
                    $blogImage->image_id = $imageRecord->id;
                    $blogImage->blog_id = $blog->id;
                    $blogImage->type = 'related';
                    $blogImage->caption = null;
                    $blogImage->save();
                }
            }

            DB::commit();

            return redirect()->route('show.blogs')->with('success', 'Blog updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Blog update failed', [
                'message' => $e->getMessage(),
                'id' => $id,
            ]);

            return view('admin.pages.blogs.updateBlog')->with('error', 'Error in updating blog. Please try again.');
        }
    }



    public function destroy(blogs $id)
    {
        try {
            DB::beginTransaction();

            // Get related records
            $category = $id->categories;
            $image = $id->images;
            $file = $image ? $image->files : null;

            // Delete the physical file from storage if it exists
            if ($file && $file->image_path && Storage::exists($file->image_path)) {
                Storage::delete($file->image_path);
            }

            // Delete related records
            if ($file) {
                $file->delete();
            }
            if ($image) {
                $image->delete();
            }
            if ($category) {
                $category->delete();
            }

            // Delete the blog
            $id->delete();

            DB::commit();

            return redirect()->route('show.blogs')->with('success', 'Blog deleted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Blog deletion failed', [
                'message' => $e->getMessage(),
            ]);

            return back()->withErrors(['error' => 'An error occurred while deleting the blog. Please try again.']);
        }
    }

    public function deleteImage($id)
    {
        $image = blog_images::findOrFail($id);

        // Delete file from storage if needed
        if ($image->files && file_exists(public_path($image->files->image_path))) {
            unlink(public_path($image->files->image_path));
        }

        // Delete the database record
        $image->delete();

        return back()->with('success', 'Image deleted successfully!');
    }
}
