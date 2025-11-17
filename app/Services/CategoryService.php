<?php

namespace App\Services;
use App\Models\Category;


class CategoryService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function getAll()
    {
        return Category::latest()->get();
    }

    public function create(array $data)
    {
        return Category::create([
            'name' => $data['name'],
        ]);
    }

    public function update(int $id, array $data)
    {
        $category = Category::findOrFail($id);
        $category->update($data);

        return $category;
    }

    public function delete(int $id)
    {
        $category = Category::findOrFail($id);
        return $category->delete();
    }

}
