<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index()
    {
        $comments = Comment::with('user')->latest()->get(); // Ambil semua komentar dengan user
        return view('comments.index', compact('comments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'message' => 'required|string|max:1000',
        ]);

        Comment::create([
            'user_id' => auth()->id(),
            'name' => $request->name,
            'message' => $request->message,
        ]);

        return back()->with('success', 'Komentar berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $comment = Comment::findOrFail($id);
        // Cek akses: Staf hanya bisa edit miliknya, admin semua
        if (!auth()->user()->hasRole('admin') && (!auth()->user()->hasRole('staf') || $comment->user_id !== auth()->id())) {
            abort(403);
        }
        return view('comments.edit', compact('comment'));
    }

    public function update(Request $request, $id)
    {
        $comment = Comment::findOrFail($id);
        // Cek akses: Staf hanya bisa edit miliknya, admin semua
        if (!auth()->user()->hasRole('admin') && (!auth()->user()->hasRole('staf') || $comment->user_id !== auth()->id())) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'message' => 'required|string|max:1000',
        ]);

        $comment->update($request->only(['name', 'message']));
        return redirect()->route('dashboard')->with('success', 'Komentar berhasil diupdate!');
    }

    public function destroy($id)
    {
        $comment = Comment::findOrFail($id);
        // Hanya admin yang bisa hapus
        if (!auth()->user()->hasRole('admin')) {
            abort(403);
        }

        $comment->delete();
        return back()->with('success', 'Komentar berhasil dihapus!');
    }
}
