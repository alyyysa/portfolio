<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;

class ProjectController extends Controller
{

    public function index(Request $request)
    {
        $search = $request->input('search');
        $perPage = $request->input('perPage', 10);
        $projects = Project::when($search, function ($query, $search) {
            return $query->where('title', 'like', '%' . $search . '%');
            })
            ->orderBy('created_at', 'desc')
            ->paginate($perPage)
            ->appends(['search' => $search, 'perPage' => $perPage]);
            
        return view('projects.index', compact('projects', 'search', 'perPage'));
    }
    
    public function create()
    {
        return view('projects.create');
    }

    
    public function store(Request $request)
    {
        $request->validate([
        'title' => 'required|string|min:5|max:200',
        'description' => 'required|string|min:10',
        ]);
        Project::create($request->only(['title', 'description']));
        return redirect()->route('projects.index')
        ->with('success', 'Proyek berhasil ditambahkan.');
    }

    
    public function show(string $id)
    {
        $data = array(
            'id' => "projects",
            'projects' => Project::find($id)
        );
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
        'title' => 'required|string|min:5|max:255',
        'description' => 'required|string|min:10',
        ]);
        $projects = Project::findOrFail($id);
        $projects->update($validatedData);
        return redirect()->route('projects.index')
        ->with('success', 'Proyek berhasil diperbarui.');
    }

    
    public function destroy(string $id)
    {
        $projects = Project::findOrFail($id);
        $projects->delete();
        return redirect()->route('projects.index')
        ->with('success', 'Proyek berhasil dihapus.');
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
