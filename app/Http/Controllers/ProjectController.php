<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;

class ProjectController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HOMEPAGE (FEATURED PROJECTS)
    |--------------------------------------------------------------------------
    */
    public function featured()
    {
        $projects = Project::latest()->get();

        return view('welcome', compact('projects'));
    }

    /*
    |--------------------------------------------------------------------------
    | STORE PROJECT (CREATE + UPLOAD IMAGE + FILE)
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png',
            'file' => 'nullable',
        ]);

        $imagePath = null;
        $filePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('projects', 'public');
        }

        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('files', 'public');
        }

        Project::create([
            'title' => $request->title,
            'description' => $request->description,
            'image' => $imagePath,
            'file' => $filePath,
        ]);

        return redirect('/projects');
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE PROJECT (EDIT SAVE)
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, $id)
    {
        $project = Project::findOrFail($id);

        $request->validate([
            'title' => 'required',
            'description' => 'required',
        ]);

        $data = [
            'title' => $request->title,
            'description' => $request->description,
        ];

        // OPTIONAL: update image if new one uploaded
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('projects', 'public');
        }

        // OPTIONAL: update file if new one uploaded
        if ($request->hasFile('file')) {
            $data['file'] = $request->file('file')->store('files', 'public');
        }

        $project->update($data);

        return redirect('/projects');
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE PROJECT
    |--------------------------------------------------------------------------
    */
    public function destroy($id)
    {
        $project = Project::findOrFail($id);
        $project->delete();

        return redirect('/projects');
    }
}