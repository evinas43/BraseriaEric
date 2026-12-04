<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Dish;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'clientsCount' => User::where('role', User::ROLE_CLIENT)->count(),
            'categoriesCount' => Category::count(),
            'dishesCount' => Dish::count(),
        ]);
    }
}
