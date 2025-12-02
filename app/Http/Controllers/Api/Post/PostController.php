<?php

namespace App\Http\Controllers\Api\Post;

use App\Http\Controllers\Controller;
use App\Http\Requests\Post\PostRequest;
use App\Http\Resources\Post\PostResource;
use App\Models\Post;
use App\Services\Post\PostService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class PostController extends Controller
{
    use ApiResponse;

    public function __construct(private PostService $service) {}

    public function index(Request $request)
    {
        $posts = $this->service->all($request->only('title'));
        return $this->success($posts->through(fn($post) => new PostResource($post)));
    }

    public function store(PostRequest $request)
    {
        $post = $this->service->create($request->validated(), auth()->id());
        return $this->success(new PostResource($post), 'Post created successfully');
    }

    public function show(Post $post)
    {
        return $this->success(new PostResource($post));
    }

    public function update(PostRequest $request, Post $post)
    {
        $post = $this->service->update($post, $request->validated());
        return $this->success(new PostResource($post), 'Post updated successfully');
    }

    public function destroy(Post $post)
    {
        $this->service->delete($post);
        return $this->success(null, 'Post deleted successfully');
    }
}
