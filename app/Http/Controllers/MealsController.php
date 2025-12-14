<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Meals;
// use Illuminate\Container\Attributes\Storage;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class MealsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $meals = Meals::with('category')->latest()->get();
        return view('meals.index', compact('meals'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('meals.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'price' => 'required|numeric',
            'category_id' => 'required|exists:categories,id',
            'image' => 'image|mimes:png,jpg,jpeg|max:2048'
        ]);

        $image = $request->file('image')?->store('meals', 'public');

        Meals::create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'category_id' => $request->category_id,
            'image' => $image
        ]);

        session()->flash('success', 'Meal Created successfully');
        return redirect()->route('meals.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Meals $meals)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Meals $meal)
    {
        $categories = Category::all();
        return view('meals.edit', compact('meal', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Meals $meal)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'price' => 'required|numeric',
            'image' => 'nullable|mimes:png,jpg,jpeg|max:2048'
        ]);
        if ($request->hasFile('image')) {
            // حذف الصورة القديمة لو موجودة
            if ($meal->image) {
                Storage::disk('public')->delete($meal->image);
            }

            // تخزين الصورة الجديدة
            $image = $request->file('image')->store('meals', 'public');
            $meal->image = $image;
        }


        $meal->update([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'category_id' => $request->category_id
        ]);

        session()->flash('success', 'Meal updated successfully.');
        return redirect()->route('meals.index');
    }

    /*
        Remove the specified resource from storage.
     */
    public function destroy(Meals $meal)
    {
        if ($meal->image) {
            Storage::disk('public')->delete($meal->image);
        }
        $meal->delete();

        session()->flash('success', 'Meal deleted successfully.');
        return redirect()->route('meals.index');
    }
}
