<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Image;
use Intervention\Image\Laravel\Facades\Image as InterventionImage; // Pastikan import benar

class ImageController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'images' => 'required|array|max:5',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user = $request->user();
        $currentImages = $user->images()->count();
        $remainingSlots = 5 - $currentImages;

        if ($remainingSlots <= 0) {
            return back()->withErrors(['images' => 'Maksimal 5 gambar sudah tercapai.']);
        }

        $uploadedCount = min(count($request->file('images')), $remainingSlots);

        for ($i = 0; $i < $uploadedCount; $i++) {
            $file = $request->file('images')[$i];
            $originalFilename = time() . '_' . $i . '.' . $file->getClientOriginalExtension();

            // Simpan gambar asli
            $originalPath = $file->storeAs('images', $originalFilename, 'public');

            // Resize dan simpan thumbnail
            $thumbnailFilename = 'thumb_' . $originalFilename;
            $thumbnailPath = 'thumbnails/' . $thumbnailFilename;

            $image = InterventionImage::read($file); // Baca file
            $image->cover(300, 300); // Resize ke 300x300
            $image->save(storage_path('app/public/' . $thumbnailPath));

            // Simpan ke database
            Image::create([
                'user_id' => $user->id,
                'filename' => $originalFilename,
                'path' => $originalPath,
                'thumbnail_path' => $thumbnailPath,
            ]);
        }

        return back()->with('success', 'Gambar berhasil diupload dan di-resize!');
    }

    public function destroy($id)
    {
        $image = Image::findOrFail($id);

        if ($image->user_id !== auth()->id()) {
            abort(403);
        }

        // Hapus gambar asli jika ada dan bukan null
        if (!empty($image->path) && Storage::disk('public')->exists($image->path)) {
            Storage::disk('public')->delete($image->path);
        }

        // Hapus thumbnail jika ada dan bukan null
        if (!empty($image->thumbnail_path) && Storage::disk('public')->exists($image->thumbnail_path)) {
            Storage::disk('public')->delete($image->thumbnail_path);
        }

        $image->delete();

        return back()->with('success', 'Gambar dan thumbnail berhasil dihapus!');
    }



    public function showPage(Request $request)
    {
        $images = $request->user()->images;
        return view('dashboard.images', compact('images'));
    }
}
