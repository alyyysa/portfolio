<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;
use Illuminate\Http\Request;
use App\Models\Project;
use Illuminate\Support\Str;

class ProjectController extends Controller
{

    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');
        $perPage = $request->input('perPage', 10);

        $projects = Project::with('category', 'technologies')
            ->when($search, fn ($query, $search) =>
                $query->where(fn ($w) =>
                    $w->where('title', 'like', '%' . $search . '%')
                      ->orWhere('description', 'like', '%' . $search . '%')
                )
            )
            ->when($status, fn ($query, $status) =>
                $query->where('status', $status)
            )
            ->orderBy('created_at', 'desc')
            ->paginate($perPage)
            ->withQueryString();

        return view('projects.index', compact('projects', 'search', 'status', 'perPage'));
    }
    
    public function create()
    {
        return view('projects.create');
    }

    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id'    => 'nullable|exists:categories,id',
            'title'          => 'required|string|min:5|max:200|unique:projects,title',
            'description'    => 'required|string|min:10',
            'project_date'   => 'nullable|date',
            'technologies'   => 'nullable|array',
            'technologies.*' => 'exists:technologies,id',
            'thumbnail'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048|dimensions:min_width=400,min_height=300',
        ], [
            'thumbnail.dimensions' => 'Ukuran gambar thumbnail minimal 400x300 piksel.',
        ]);

        $validated['slug'] = Str::slug($validated['title']);

        $technologyIds = $validated['technologies'] ?? [];
        unset($validated['technologies']);

        if ($request->hasFile('thumbnail')) {
             $validated['thumbnail'] = $request->file('thumbnail')
                ->store('projects/thumbnails', 'public');
         }

        $project = Project::create($validated);
        $project->technologies()->attach($technologyIds);

        Cache::forget('portfolio.featured');

        return redirect()->route('projects.index')
            ->with('success', 'Proyek berhasil ditambahkan.');
    }

    
    public function show(string $id)
    {
        $data = array(
            'id' => "projects",
            'projects' => Project::findOrFail($id),
        );
        $data['projects']->load('images');
        return view('projects.show')->with($data);
    }

    
    public function edit(string $id)
    {
        $projects = Project::findOrFail($id);
        $data = [
            'projects' => $projects,
        ];
        return view('projects.edit', $data);
    }

    
    public function update(Request $request, string $id)
    {
        $validatedData = $request->validate([
            'category_id'    => 'nullable|exists:categories,id',
            'title'          => 'required|string|min:5|max:255|unique:projects,title,' . $id,
            'description'    => 'required|string|min:10',
            'project_date'   => 'nullable|date',
            'technologies'   => 'nullable|array',
            'technologies.*' => 'exists:technologies,id',
            'thumbnail'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048|dimensions:min_width=400,min_height=300',
        ], [
            'thumbnail.dimensions' => 'Ukuran gambar thumbnail minimal 400x300 piksel.',
        ]);

        $validatedData['slug'] = Str::slug($validatedData['title']);

        $technologyIds = $validatedData['technologies'] ?? [];
        unset($validatedData['technologies']);

        $projects = Project::findOrFail($id);
        if ($request->hasFile('thumbnail')) {
            if ($projects->thumbnail) {
                Storage::disk('public')->delete($projects->thumbnail);
            }
            $validatedData['thumbnail'] = $request->file('thumbnail')
                ->store('projects/thumbnails', 'public');
        }
        $projects->update($validatedData);
        $projects->technologies()->sync($technologyIds);

        Cache::forget('portfolio.featured');

        return redirect()->route('projects.index')
        ->with('success', 'Proyek berhasil diperbarui.');
    }

    
    public function destroy(string $id)
    {
        $projects = Project::findOrFail($id);

        if ($projects->thumbnail) {
            Storage::disk('public')->delete($projects->thumbnail);
        }

        foreach ($projects->images as $image) {
            Storage::disk('public')->delete($image->image);
        }

        $projects->delete();

        Cache::forget('portfolio.featured');

        return redirect()->back()->with('success', 'Proyek berhasil dihapus.');
    }

    public function trash()
    {
        $projects = Project::onlyTrashed()->orderBy('deleted_at', 'desc')->get();
        return view('projects.trash', compact('projects'));
    }
    
    public function restore($id)
    {
        Project::onlyTrashed()->findOrFail($id)->restore();
        return redirect()->route('projects.trash')->with('success', 'Project berhasil dikembalikan.');
    }
    
    public function forceDelete($id)
    {
        Project::onlyTrashed()->findOrFail($id)->forceDelete();
        return redirect()->route('projects.trash')->with('success', 'Project dihapus permanen.');
    }
}
