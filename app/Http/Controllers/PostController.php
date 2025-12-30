<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PostController extends Controller
{
    /**
     * Display a listing of the posts.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        // Start query
        $query = Post::query();

        // Search functionality
        if ($request->has('search') && trim($request->search) != '') {
            $search = trim($request->input('search'));
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%");
            });
        }

        // Sorting (optional - newest first by default)
        $sortBy = $request->get('sort', 'newest');
        switch($sortBy) {
            case 'oldest':
                $query->oldest();
                break;
            case 'title_asc':
                $query->orderBy('title', 'asc');
                break;
            case 'title_desc':
                $query->orderBy('title', 'desc');
                break;
            default:
                $query->latest();
        }

        // Pagination with query string for search
        $posts = $query->paginate(6)->withQueryString();

        return view('posts.index', compact('posts'));
    }

    /**
     * Show the form for creating a new post.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('posts.create');
    }

    /**
     * Store a newly created post in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // Enhanced validation
        $validator = Validator::make($request->all(), [
            'title' => ['required', 'string', 'min:3', 'max:200'],
            'content' => ['required', 'string', 'min:10'],
            'author' => ['required', 'string', 'min:2', 'max:100']
        ], [
            'title.required' => 'Please enter a post title',
            'title.min' => 'Title should be at least 3 characters',
            'content.required' => 'Please write some content',
            'content.min' => 'Content should be at least 10 characters',
            'author.required' => 'Please enter author name',
            'author.min' => 'Author name should be at least 2 characters'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Create post with success message
        Post::create($request->all());

        return redirect()->route('posts.index')
            ->with('success', 'Post created successfully!');
    }

    /**
     * Display the specified post.
     *
     * @param  \App\Models\Post  $post
     * @return \Illuminate\Http\Response
     */
    public function show(Post $post)
    {
        // Optional: Increment view count
        // $post->increment('views');

        return view('posts.show', compact('post'));
    }

    /**
     * Show the form for editing the specified post.
     *
     * @param  \App\Models\Post  $post
     * @return \Illuminate\Http\Response
     */
    public function edit(Post $post)
    {
        return view('posts.edit', compact('post'));
    }

    /**
     * Update the specified post in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Post  $post
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Post $post)
    {
        // Enhanced validation
        $validator = Validator::make($request->all(), [
            'title' => ['required', 'string', 'min:3', 'max:200'],
            'content' => ['required', 'string', 'min:10'],
            'author' => ['required', 'string', 'min:2', 'max:100']
        ], [
            'title.required' => 'Please enter a post title',
            'title.min' => 'Title should be at least 3 characters',
            'content.required' => 'Please write some content',
            'content.min' => 'Content should be at least 10 characters',
            'author.required' => 'Please enter author name',
            'author.min' => 'Author name should be at least 2 characters'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Update post with success message
        $post->update($request->all());

        return redirect()->route('posts.index')
            ->with('success', 'Post updated successfully!');
    }

    /**
     * Remove the specified post from storage.
     *
     * @param  \App\Models\Post  $post
     * @return \Illuminate\Http\Response
     */
    public function destroy(Post $post)
    {
        $postTitle = $post->title;
        $post->delete();

        return redirect()->route('posts.index')
            ->with('success', "Post '{$postTitle}' deleted successfully!");
    }
}
