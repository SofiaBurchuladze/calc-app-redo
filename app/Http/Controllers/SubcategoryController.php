<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subcategory;
use App\Models\Category;

class SubcategoryController extends Controller
{
    // Show all subcategories (index page)
    public function index()
    {
        $subcategories = Subcategory::with('category')->get();
        return view('subcategories.index', compact('subcategories'));
    }

    // Show add form
    public function create()
    {
        $categories = Category::all();
        return view('subcategories.create', compact('categories'));
    }

    // Store new subcategory
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'start_reading' => 'nullable|integer',
            'end_reading' => 'nullable|integer',
            'fee_per_unit' => 'nullable|numeric',
        ]);

        $subcategory = Subcategory::create($data);
        $subcategory->calculateUsage();

        return redirect()->route('subcategories.index')->with('success', 'Added successfully');
    }

    // Show edit form
    public function edit(Subcategory $subcategory)
    {
        $categories = Category::all();
        return view('subcategories.edit', compact('subcategory', 'categories'));
    }

    // Update existing subcategory
    public function update(Request $request, Subcategory $subcategory)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'start_reading' => 'nullable|integer',
            'end_reading' => 'nullable|integer',
            'fee_per_unit' => 'nullable|numeric',
        ]);

        $subcategory->update($data);
        $subcategory->calculateUsage();

        return redirect()->route('subcategories.index')->with('success', 'Updated successfully');
    }

    // Delete subcategory
    public function destroy(Subcategory $subcategory)
    {
        $subcategory->delete();
        return redirect()->route('subcategories.index')->with('success', 'Deleted successfully');
    }
}
