<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Order;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Only admins should see the statistics dashboard.
        if (! $user || ! $user->isAdmin()) {
            return redirect()->route('home');
        }

        $totalBooks = Book::count();
        $totalCategories = Category::count();
        $totalOrders = Order::count();
        $completedOrders = Order::where('status', 'completed')->count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $totalCustomers = User::where('role', 'customer')->count();

        return view('dashboard', compact(
            'totalBooks',
            'totalCategories',
            'totalOrders',
            'completedOrders',
            'pendingOrders',
            'totalCustomers'
        ));
    }
}

