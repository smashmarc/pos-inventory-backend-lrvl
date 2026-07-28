<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\StoreCategoryRequest;
use App\Http\Requests\V1\UpdateCategoryRequest;
use App\Http\Resources\V1\CategoryResource;
use App\Models\Category;
use App\Services\CategoryService;
use Illuminate\Http\JsonResponse;

class CategoryController extends Controller
{
    public function __construct(private CategoryService $categoryService) {}

    public function index(): JsonResponse
    {
        $this->authorize('viewAny', Category::class);

        $categories = $this->categoryService->paginate(
            perPage: request()->integer('per_page', 15),
            search:  request()->string('search')->toString(),
            sort:    request()->string('sort')->toString() ?: null,
            order:   request()->string('order', 'desc')->toString(),
        );

        return CategoryResource::collection($categories)
            ->additional(['status' => true, 'message' => ''])
            ->response();
    }

    public function store(StoreCategoryRequest $request): JsonResponse
    {
        $this->authorize('create', Category::class);

        $category = $this->categoryService->create($request->validated());

        return (new CategoryResource($category))
            ->additional(['status' => true, 'message' => 'Category created successfully.'])
            ->response()
            ->setStatusCode(201);
    }

    public function show(Category $category): JsonResponse
    {
        $this->authorize('view', $category);

        return (new CategoryResource($category))
            ->additional(['status' => true, 'message' => ''])
            ->response();
    }

    public function update(UpdateCategoryRequest $request, Category $category): JsonResponse
    {
        $this->authorize('update', $category);

        $category = $this->categoryService->update($category, $request->validated());

        return (new CategoryResource($category))
            ->additional(['status' => true, 'message' => 'Category updated successfully.'])
            ->response();
    }

    public function destroy(Category $category): JsonResponse
    {
        $this->authorize('delete', $category);

        $this->categoryService->delete($category);

        return $this->deleted('Category deleted successfully.');
    }
}
