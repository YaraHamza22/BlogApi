<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use Illuminate\Http\Request;

use App\Http\Resources\CategoryResource;
use App\Services\CategoryService;

class CategoryController extends Controller
{
    protected CategoryService $service;

    public function __construct(CategoryService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        $categories = $this->service->getAll();

        return $this->successResponse(
            CategoryResource::collection($categories),
            'Categories fetched successfully.'
        );
    }

    public function store(StoreCategoryRequest $request)
    {
        $category = $this->service->create($request->validated());

        return $this->successResponse(
            new CategoryResource($category),
            'Category created successfully.',
            201
        );
    }

    public function update(UpdateCategoryRequest $request, int $id)
    {
        $category = $this->service->update($id, $request->validated());

        return $this->successResponse(
            new CategoryResource($category),
            'Category updated successfully.'
        );
    }
     public function destroy(int $id)
    {
        $this->service->delete($id);

        return $this->successResponse(
            null,
            'Category deleted successfully.'
        );
    }


}
