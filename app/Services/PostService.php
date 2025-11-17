<?php

namespace App\Services;
use App\Models\Post;
use Illuminate\Pagination\LengthAwarePaginator;

class PostService
{
   
    /*جلب كل المقالات*/
    public function getAllPosts(){
        return Post::with(['user','category'])->latest()->get();
    }
    /*جلب المقالات مع pagination*/
    public function getPaginatedPosts(int $perPage = 10):LengthAwarePaginator
    {
        return Post::with(['user','category'])
        ->latest()
        ->paginate($perPage);
    }

    public function createPost(array $data){
        return Post::create([
            'title' => $data['title'],
            'content' => $data['content'],
            'category_id' => $data['category_id'],
            'user_id'=> auth()->id(),
        ]);
    }

    public function getPostById(int $id):Post
    {
        return Post::with(['user','category','comments.user'])->findOrFail($id);
    }

    public function updatePost(int $id,array $data):Post{
        $post = Post::findOrFail($id);

        if($post->user_id !== auth()->id()){
            abort(403,'Unauthorized to update this post.');
        }
        $post->update([
            'title' => $data['title'] ?? $post->title,
            'content' => $data['content'] ?? $post->content,
            'category_id'=> $data['category_id'] ?? $post->category_id,
        ]);
        return $post->fresh(['user','category']);
    }

    public function deletePost(int $id):bool{
        $post = Post::findOrFail($id);

        if($post->user_id !== auth()->id()){
            abort(403,'Unauthorized to delete this post.');
        }
        return $post->delete();
    }

}
