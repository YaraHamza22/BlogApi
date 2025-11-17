<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostRequest;
use App\Http\Resources\PostResource;
use App\Http\Resources\PostDetailsResource;
use App\Services\PostService;
use Illuminate\Http\Request;

class PostController extends Controller
{
    protected PostService $service;

    public function __construct(PostService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        $posts = $this->service->getAllPosts();

        return $this->successResponse(
            PostResource::collection($posts),
            'Posts fetched successfully.'
        );
    }

    public function paginated(Request $request)
    {
        $perPage = $request->query('per_page', 10);

        $posts = $this->service->getPaginatedPosts($perPage);

        return $this->paginateResponse(
            PostResource::collection($posts),
            $posts,
            'Paginated posts fetched successfully.'
        );
    }

    public function store(PostRequest $request)
    {
        $post = $this->service->createPost($request->validated());

        return $this->successResponse(
            new PostResource($post),
            'Post created successfully.',
            201
        );
    }

    public function show(int $id)
    {
        $post = $this->service->getPostById($id);

        return $this->successResponse(
            new PostDetailsResource($post),
            'Post details fetched successfully.'
        );
    }

    public function update(PostRequest $request, int $id)
    {
        $post = $this->service->updatePost($id, $request->validated());

        return $this->successResponse(
            new PostResource($post),
            'Post updated successfully.'
        );
    }

    public function destroy(int $id)
    {
        $this->service->deletePost($id);

        return $this->successResponse(
            null,
            'Post deleted successfully.'
        );
    }
}
