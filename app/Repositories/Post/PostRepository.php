<?php

namespace App\Repositories\Post;

use App\Models\Post;

class PostRepository
{
    public function all(array $filters = [])
    {
        $userId = optional(auth()->user())->id;

        $query = Post::filter($filters)
            ->where(function($q) use ($userId) {
                $q->whereNotNull('published_at');
                if ($userId) {
                    $q->orWhere('user_id', $userId);
                }
            })
            ->orderBy('published_at', 'desc');

        return $query->paginate(20);
    }

    public function create(array $data): Post
    {
        return Post::create($data);
    }

    public function update(Post $post, array $data): Post
    {
        $post->update($data);
        return $post;
    }

    public function delete(Post $post): void
    {
        $post->delete();
    }

    public function findById(int $id): ?Post
    {
        return Post::find($id);
    }
}
