<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\SubcategoryResource;
use App\Http\Resources\TagResource;
use App\Models\Category;
use App\Models\Subcategory;
use App\Models\Tag;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function categories()
    {
        return CategoryResource::collection(Category::where('status','active')->orderBy('name')->get());
    }

    public function subcategories(Request $request)
    {
        $q = Subcategory::query()->where('status','active');
        if ($request->filled('category_id')) $q->where('category_id', $request->category_id);
        return SubcategoryResource::collection($q->orderBy('name')->get());
    }

    public function tags()
    {
        return TagResource::collection(Tag::where('status','active')->orderBy('name')->get());
    }
}
