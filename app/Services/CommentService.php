<?php

namespace App\Services;
use App\Models\Comment;


class CommentService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
    public function getAll(){
        return comment::with(['user'])->latest()->get();
    }
    public function getByPost(int $postId){
        return comment::where('post_id',$postId)->with(['user'])->latest()->get();
    }
    public function getOne(int $id){
        return comment::with(['user'])->findOrFail($id);
    }
    public function add(array $data){
        return Comment::create([
            'body' => $data['body'],
            'post_id' => $data['post_id'],
            'status' => 'pending',
            'user_id'=> auth()->id()
        ]);
    }
    public function update(int $id, array $data){
     $comment = Comment::findOrFail($id);
     if($comment->user_id !== auth()->id()){
        abort(403,'Unauthorized.');
     }
     $comment->update([
        'body' => $data['body'] ?? $comment->body,
     ]);
     return $comment->fresh(['user']);
    }
    public function destroy(int $id){
        $comment = Comment::findOrFail($id);
        if($comment->user->id !== auth()->id()){
            abort(403,'Unauthorized.');
        }
        return $comment->delete();
    }
    public function getPending(){
        return Comment::where('status','pending')->with(['user','post'])->latest()->get();
    }
    public function approve(int $id){
        $comment = Comment::findOrFail($id);
        $comment->update(['status'=> 'approved']);
        return $comment->fresh(['user','post']);
    }


}
