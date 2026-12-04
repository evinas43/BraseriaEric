<?php

namespace App\Http\Controllers;

use App\Models\Category;

class MenuController extends Controller
{
    public function index()
    {
        $categories = Category::with('dishes')
            ->whereHas('dishes')
            ->orderBy('position')
            ->get();

        return view('menu', compact('categories'));
    }
}
