<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    // List + search
    public function index(Request $request)
    {
        $query = Document::with(['category', 'user']);

        // Search by title
        if ($request->filled('title')) {
            $query->where('title', 'like', '%' . $request->title . '%');
        }

        // Filter by category
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Search by author name
        if ($request->filled('author')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->author . '%');
            });
        }

        $documents = $query->latest()->get();
        $categories = Category::all();

        return view('documents.index', compact('documents', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();

        return view('documents.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'file' => 'required|file|mimes:pdf,doc,docx,xls,xlsx,png,jpg,jpeg|max:10240', // max 10MB
        ]);

        $uploadedFile = $request->file('file');
        $path = $uploadedFile->store('documents'); // stored in storage/app/documents

        Document::create([
            'title' => $data['title'],
            'category_id' => $data['category_id'],
            'user_id' => Auth::id(),
            'file_path' => $path,
            'original_name' => $uploadedFile->getClientOriginalName(),
            'mime_type' => $uploadedFile->getMimeType(),
            'file_size' => $uploadedFile->getSize(),
        ]);

        return redirect()->route('documents.index')->with('success', 'Document ajouté.');
    }

    public function show(Document $document)
    {
        return view('documents.show', compact('document'));
    }

    public function edit(Document $document)
    {
        Gate::authorize('update', $document);

        $categories = Category::all();

        return view('documents.edit', compact('document', 'categories'));
    }

    public function update(Request $request, Document $document)
    {
        Gate::authorize('update', $document);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'file' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,png,jpg,jpeg|max:10240',
        ]);

        // If a new file was uploaded, replace the old one
        if ($request->hasFile('file')) {
            Storage::delete($document->file_path);

            $uploadedFile = $request->file('file');
            $data['file_path'] = $uploadedFile->store('documents');
            $data['original_name'] = $uploadedFile->getClientOriginalName();
            $data['mime_type'] = $uploadedFile->getMimeType();
            $data['file_size'] = $uploadedFile->getSize();
        }

        $document->update($data);

        return redirect()->route('documents.index')->with('success', 'Document modifié.');
    }

    public function destroy(Document $document)
    {
        Gate::authorize('delete', $document);

        Storage::delete($document->file_path);
        $document->delete();

        return redirect()->route('documents.index')->with('success', 'Document supprimé.');
    }

    public function download(Document $document)
    {
        return Storage::download($document->file_path, $document->original_name);
    }
}
