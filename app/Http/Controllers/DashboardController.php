<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $pendingReviews = \App\Models\Review::where('approved', false)->count();
        $lowStockProducts = \App\Models\Product::whereRaw('stock <= low_stock_threshold')->count();
        
        return view('admin.dashboard', compact('pendingReviews', 'lowStockProducts'));
    }

    public function userDashboard()
    {
        return view('user.dashboard');
    }

    public function users(Request $request)
    {
        $query = \App\Models\User::query();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('active')) {
            $active = $request->boolean('active');
            $query->where('active', $active);
        }

        if ($request->boolean('trashed')) {
            $query->onlyTrashed();
        }

        $users = $query->orderBy('id')->paginate(20)->withQueryString();
        return view('admin.users.index', compact('users'));
    }

    public function restore($id)
    {
        $user = \App\Models\User::withTrashed()->findOrFail($id);
        if ($user->trashed()) {
            $user->restore();
        }
        return redirect()->route('admin.dashboard.users')->with('status','User restored.');
    }
}