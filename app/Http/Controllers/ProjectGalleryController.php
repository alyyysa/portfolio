<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProjectGalleryController extends Controller
{
    public function store(Request $request, Project $project)
    {
        $request->validate([
            'images'   => 'required|array|max:10',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $currentImagesCount = $project->images()->count();
        $newImagesCount = is_array($request->file('images')) ? count($request->file('images')) : 0;

        if ($currentImagesCount + $newImagesCount > 10) {
            return back()->withErrors([
                'images' => 'Maksimal 10 gambar per project. Saat ini sudah ada ' . $currentImagesCount . ' gambar, sehingga tidak dapat menambah ' . $newImagesCount . ' gambar lagi.',
            ]);
        }

        foreach ($request->file('images') as $file) {
            $project->images()->create([
                'image' => $file->store('projects/gallery', 'public'),
            ]);
        }

        return back()->with('success', 'Gambar berhasil diupload!');
    }

    public function update(Request $request, Project $project, ProjectImage $image)
    {
        abort_if($image->project_id !== $project->id, 404);

        $validated = $request->validate([
            'caption' => 'nullable|string|max:255',
        ]);

        $image->update($validated);

        return back()->with('success', 'Caption gambar berhasil diperbarui!');
    }

    public function destroy(Project $project, ProjectImage $image)
    {
        abort_if($image->project_id !== $project->id, 404);

        Storage::disk('public')->delete($image->image);
        $image->delete();

        return back()->with('success', 'Gambar berhasil dihapus!');
    }
}