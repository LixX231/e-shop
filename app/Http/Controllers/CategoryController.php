<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('title', 'ASC')->get();
        
        return view('categories.index', compact('categories'));
    }

    public function show(Category $category)
    {
        $categories = Category::all();

        $products = Product::where('category_id', $category->id)->orderBy('created_at', 'DESC')->get();
        
        return view('categories.show', compact('category', 'products', 'categories'));
    }
}