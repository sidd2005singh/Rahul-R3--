<?php

namespace App\Http\Controllers\Api;

use App\Models\Category;
use App\Models\CategoryGroup;
use App\Models\CategorySubGroup;
use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryGroupResource;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\CategorySubGroupResource;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, $sub_group = null)
    {
        if ($sub_group) {
            $categories = Category::where('category_sub_group_id', $sub_group)
                ->with(['coverImage', 'coverImage'])
                ->orderBy('order', 'asc')
                ->active()->get();
        } else {
            $categories = Category::with(['coverImage', 'coverImage'])
                ->orderBy('order', 'asc')
                ->active()->get();
        }

        return CategoryResource::collection($categories);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function categoryGroup()
    {
        $categories = CategoryGroup::with(['coverImage'])
            ->orderBy('order', 'asc')
            ->active()->get();

        return CategoryGroupResource::collection($categories);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function categorySubGroup(Request $request, $group = null)
    {
        if ($group) {
            $categories = CategorySubGroup::where('category_group_id', $group)
                ->with(['coverImage'])
                ->orderBy('order', 'asc')
                ->active()->get();
        } else {
            $categories = CategorySubGroup::with(['coverImage'])
                ->orderBy('order', 'asc')
                ->active()->get();
        }

        return CategorySubGroupResource::collection($categories);
    }

    public function featuredCategories()
    {
        $categories = get_featured_category();

        return CategoryResource::collection($categories);
    }

    public function trendingCategories()
    {
        $categories = get_trending_categories();

        return CategoryResource::collection($categories);
    }
}
