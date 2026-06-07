<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class DocumentController extends Controller
{
    public function index(Request $request): View
    {
        $projectId = $request->get('project_id');
        if ($projectId) {
            $documents = Document::with(['project', 'uploadedBy'])->where('project_id', $projectId)->latest()->paginate(15);
            $project = Project::findOrFail($projectId);
        } else {
            $documents = Document::with(['project', 'uploadedBy'])->latest()->paginate(15);
            $project = null;
        }
        $projects = Project::orderBy('name')->get();
        return view('documents.index', compact('documents', 'project', 'projects'));
    }

    public function create(Request $request): View
    {
        $projects = Project::orderBy('name')->get();
        $selectedProjectId = $request->get('project_id');
        return view('documents.form', compact('projects', 'selectedProjectId'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'file' => 'required|file|max:10240',
            'category' => 'nullable|string|max:255',
        ]);

        $file = $request->file('file');
        $filePath = $file->store('documents', 'public');

        Document::create([
            'project_id' => $validated['project_id'],
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'file_path' => $filePath,
            'file_type' => $file->getClientOriginalExtension(),
            'file_size' => $file->getSize(),
            'uploaded_by' => Auth::id(),
            'category' => $validated['category'] ?? null,
            'version' => 1,
        ]);

        return redirect('/documents')->with('success', 'Document uploaded successfully!');
    }

    public function show(Document $document): View
    {
        $document->load(['project', 'uploadedBy']);
        return view('documents.show', compact('document'));
    }

    public function edit(Document $document): View
    {
        $projects = Project::orderBy('name')->get();
        return view('documents.form', compact('document', 'projects'));
    }

    public function update(Request $request, Document $document): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'category' => 'nullable|string|max:255',
        ]);

        if ($request->hasFile('file')) {
            $request->validate(['file' => 'file|max:10240']);
            Storage::disk('public')->delete($document->file_path);
            $file = $request->file('file');
            $filePath = $file->store('documents', 'public');
            $validated['file_path'] = $filePath;
            $validated['file_type'] = $file->getClientOriginalExtension();
            $validated['file_size'] = $file->getSize();
            $validated['version'] = $document->version + 1;
        }

        $document->update($validated);

        return redirect("/documents/{$document->id}")->with('success', 'Document updated successfully!');
    }

    public function destroy(Document $document): RedirectResponse
    {
        Storage::disk('public')->delete($document->file_path);
        $document->delete();
        return redirect('/documents')->with('success', 'Document deleted successfully!');
    }

    public function download(Document $document)
    {
        return Storage::disk('public')->download($document->file_path, $document->name);
    }
}
