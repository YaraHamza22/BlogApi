<?php

namespace App\Http\Controllers;
use App\Http\Requests\StoreCommentRequest;
use App\Http\Requests\UpdateCommentRequest;
use App\Http\Resources\CommentResource;
use App\Services\CommentService;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    protected CommentService $service;

    public function __construct(CommentService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        $comments = $this->service->getAll();

        return $this->successResponse(
            CommentResource::collection($comments),
            'Comments fetched successfully.'
        );
    }

    public function getByPost($postId)
    {
        $comments = $this->service->getByPost($postId);

        return $this->successResponse(
            CommentResource::collection($comments),
            'Post comments fetched successfully.'
        );
    }

    public function show(int $id)
    {
        $comment = $this->service->getOne($id);

        return $this->successResponse(
            new CommentResource($comment),
            'Comment details fetched successfully.'
        );
    }

    public function store(StoreCommentRequest $request)
    {
        $comment = $this->service->add($request->validated());

        return $this->successResponse(
            new CommentResource($comment),
            'Comment added successfully.',
            201
        );
    }

    public function update(UpdateCommentRequest $request, int $id)
    {
        $comment = $this->service->update($id, $request->validated());

        return $this->successResponse(
            new CommentResource($comment),
            'Comment updated successfully.'
        );
    }

    public function destroy(int $id)
    {
        $this->service->destroy($id);

        return $this->successResponse(
            null,
            'Comment deleted successfully.'
        );
    }
    public function pending(){
        $comment = $this->service->getPending();
        return $this->successResponse(
            CommentResource::collection($comment),
            'pending comments fetched successfully'
        );
    }

    public function approve(int $id)
{
    $comment = $this->service->approve($id);

    return $this->successResponse(
        new CommentResource($comment),
        'Comment approved successfully.'
    );
}
}
