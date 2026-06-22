<?php

namespace Modules\Site\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogTag;
use App\Models\Category;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    /**
     * Display a listing of the blogs.
     */
    public function index(Request $request)
    {
        // dd('aaa');
        $query = Blog::with(['category', 'tags', 'added_by'])
                    ->where('is_published', true)
                    ->orderBy('published_date', 'desc');

        if ($request->has('category') && $request->category) {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        if ($request->has('tag') && $request->tag) {
            $query->whereHas('tags', function($q) use ($request) {
                $q->where('slug', $request->tag);
            });
        }

        $blogs = $query->paginate(12);
        $categories = Category::where('type', 'blog')->get();
        $popularTags = BlogTag::withCount('blogs')->orderBy('blogs_count', 'desc')->limit(10)->get();
        $recentBlogs = Blog::where('is_published', true)
                            ->orderBy('published_date', 'desc')
                            ->limit(3)
                            ->get();

        return view('site::pages.blogs.index', compact('blogs', 'categories', 'popularTags', 'recentBlogs'));
    }

    /**
     * Display the specified blog.
     */
    public function show($id)
    {
        $blog = Blog::with(['category', 'tags', 'added_by', 'comments' => function($query) {
                    $query->where('is_approved', true)->orderBy('created_at', 'desc');
                }])
                ->where('is_published', true)
                ->findOrFail($id);
        // dd($blog->tags);

        $categories = Category::where('type', 'blog')->get();
        $popularTags = BlogTag::withCount('blogs')->orderBy('blogs_count', 'desc')->limit(10)->get();
        $recentBlogs = Blog::where('is_published', true)
                        ->where('id', '!=', $blog->id)
                        ->orderBy('published_date', 'desc')
                        ->limit(3)
                        ->get();

        return view('site::pages.blogs.show', compact('blog', 'categories', 'popularTags', 'recentBlogs'));
    }

    public function storeComment(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'comment' => 'required|string|min:10',
        ]);

        $blog = Blog::where('is_published', true)->findOrFail($id);

        $blog->comments()->create([
            'name' => $request->name,
            'email' => $request->email,
            'comment' => $request->comment,
            'is_approved' => true,
        ]);

        return redirect()->back()->with('success', __('ms_lang.comment_submitted'));
    }


}
