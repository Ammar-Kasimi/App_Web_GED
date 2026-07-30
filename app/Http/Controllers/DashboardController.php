<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Document;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $totalDocuments = Document::count();
        $totalCategories = Category::count();

        if (Auth::user()->isAdmin()) {
            // Admin sees stats for everyone
            $totalUsers = User::count();
            $myDocuments = Document::where('user_id', Auth::id())->count();
        } else {
            // Normal user only sees their own document count
            $totalUsers = null;
            $myDocuments = Document::where('user_id', Auth::id())->count();
        }

        // Last 5 documents added (visible to everyone)
        $recentDocuments = Document::with(['category', 'user'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalDocuments',
            'totalCategories',
            'totalUsers',
            'myDocuments',
            'recentDocuments'
        ));
    }
}
