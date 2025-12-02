<?php

namespace App\Services\Post;

use App\Models\Post;
use App\Repositories\Post\PostRepository;
use App\Traits\FileManager;

class PostService
{
    use FileManager;

    public function __construct(private PostRepository $repo) {}

    public function all(array $filters = [])
    {
        return $this->repo->all($filters);
    }

    public function create(array $data, int $userId): Post
    {
        $data['user_id'] = $userId;

        if (!empty($data['image'])) {
            $data['image'] = $this->uploadFile($data['image'], 'posts');
        }

        return $this->repo->create($data);
    }

    public function update(Post $post, array $data): ?Post
    {
        if (!empty($data['image'])) {
            $this->deleteFile($post->image);
            $data['image'] = $this->uploadFile($data['image'], 'posts');
        }

        return $this->repo->update($post, $data);
    }

    public function delete(Post $post): bool
    {
        $this->deleteFile($post->image);
        $this->repo->delete($post);
        return true;
    }

    public function find(int $id): ?Post
    {
        return $this->repo->findById($id);
    }
}
