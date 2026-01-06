<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $comments = Comment::latest()->get();
        if ($request->user()->hasRole('admin')) {
            return view('admin.dashboard', compact('comments'));
        } elseif ($request->user()->hasRole('staf')) {
            return view('staf.dashboard', compact('comments'));
        } else {
            return view('user.dashboard', compact('comments'));
        }
    }
}
