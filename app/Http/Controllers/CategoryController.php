<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\category;
use App\Http\Controllers\Controller;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //fetch all categories from the database
        $categories = Category::latest()->get();
        return response()->json(['data' => $categories,
        'message' => 'Categories fetched successfully',
        'status' => 'success',
        ],200);
    }
 
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //insert a new category into the database
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100|unique:categories,name',
            'description' => 'nullable|string',
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //show a specific category by its id
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //update a specific category by its id
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //disable a specific category by its id
    }
}
