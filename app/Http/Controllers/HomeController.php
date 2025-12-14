<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Meal;
use App\Models\Category;
use App\Models\Meals;

class HomeController extends Controller
{
    public function index()
    {
        $meals = Meals::with('category')->latest()->get();
        $categories = Category::all();
        return view('home', compact('meals', 'categories'));
    }

    public function category($id)
    {
        $meals = Meals::where('category_id', $id)->get();
        $categories = Category::all();
        return view('home', compact('meals', 'categories'));
    }
}
