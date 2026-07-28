<?php

namespace App\Services;

use App\Models\Category;

class CategoryService extends BaseService
{
    protected array  $searchable = ['name', 'description'];
    protected array  $sortable   = ['name', 'created_at', 'updated_at'];

    protected function model(): string
    {
        return Category::class;
    }

    public function create(array $data): Category
    {
        return Category::create($data);
    }

    public function update(Category $category, array $data): Category
    {
        $category->update($data);
        return $category;
    }

    public function delete(Category $category): void
    {
        $category->delete();
    }
}
