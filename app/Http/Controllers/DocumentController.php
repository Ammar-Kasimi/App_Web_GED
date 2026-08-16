<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Document;
use App\Models\DocumentVersion;
use App\Notifications\DocumentActionNotification;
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

        // Visibility: non-admins only see public documents + their own private ones
        if (!Auth::user()->isAdmin()) {
            $query->where(function ($q) {
                $q->where('is_public', true)
                  ->orWhere('user_id', Auth::id());
            });
        }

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

        // Filter by file type (mime_type)
        if ($request->filled('mime_type')) {
            $query->where('mime_type', $request->mime_type);
        }

        // Filter: favorites only
        if ($request->boolean('favorites')) {
            $query->whereHas('favoritedBy', function ($q) {
                $q->where('users.id', Auth::id());
            });
        }

        // Sorting
        $sort = $request->get('sort', 'latest'); // default: newest first
        switch ($sort) {
            case 'title_asc':
                $query->orderBy('title', 'asc');
                break;
            case 'title_desc':
                $query->orderBy('title', 'desc');
                break;
            case 'size_asc':
                $query->orderBy('file_size', 'asc');
                break;
            case 'size_desc':
                $query->orderBy('file_size', 'desc');
                break;
            default:
                $query->latest();
        }

        $documents = $query->get();
        $categories = Category::all();

        // Distinct file types currently in the database, for the filter dropdown
        $mimeTypes = Document::select('mime_type')->distinct()->pluck('mime_type');

        // IDs of documents the current user has favorited, for the star icon state
        $favoriteIds = Auth::user()->favoriteDocuments()->pluck('documents.id')->toArray();

        return view('documents.index', compact('documents', 'categories', 'mimeTypes', 'favoriteIds'));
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

        $document = Document::create([
            'title' => $data['title'],
            'category_id' => $data['category_id'],
            'user_id' => Auth::id(),
            'file_path' => $path,
            'original_name' => $uploadedFile->getClientOriginalName(),
            'mime_type' => $uploadedFile->getMimeType(),
            'file_size' => $uploadedFile->getSize(),
            'is_public' => $request->boolean('is_public', true),
        ]);

        ActivityLog::log('document_created', 'a ajouté le document "' . $document->title . '"');

        return redirect()->route('documents.index')->with('success', 'Document ajouté.');
    }

    public function show(Document $document)
    {
        Gate::authorize('view', $document);

        return view('documents.show', compact('document'));
    }

    // Preview a PDF or image inline in the browser instead of downloading it
    public function preview(Document $document)
    {
        Gate::authorize('view', $document);

        $previewableTypes = ['application/pdf', 'image/png', 'image/jpeg', 'image/jpg'];

        if (!in_array($document->mime_type, $previewableTypes)) {
            abort(404, 'Aperçu disponible uniquement pour les PDF et les images.');
        }

        return Storage::response($document->file_path, $document->original_name, [
            'Content-Type' => $document->mime_type,
            'Content-Disposition' => 'inline; filename="' . $document->original_name . '"',
        ]);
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

        $data['is_public'] = $request->boolean('is_public');

        // If a new file was uploaded, archive the current file as a version, then replace it
        if ($request->hasFile('file')) {
            $nextVersion = $document->versions()->max('version_number') + 1;

            DocumentVersion::create([
                'document_id' => $document->id,
                'edited_by' => Auth::id(),
                'version_number' => $nextVersion,
                'file_path' => $document->file_path,
                'original_name' => $document->original_name,
                'mime_type' => $document->mime_type,
                'file_size' => $document->file_size,
            ]);

            // Note: the old file itself is kept on disk (not deleted) so old versions stay downloadable

            $uploadedFile = $request->file('file');
            $data['file_path'] = $uploadedFile->store('documents');
            $data['original_name'] = $uploadedFile->getClientOriginalName();
            $data['mime_type'] = $uploadedFile->getMimeType();
            $data['file_size'] = $uploadedFile->getSize();
        }

        $document->update($data);

        ActivityLog::log('document_updated', 'a modifié le document "' . $document->title . '"');

        // Notify the owner if an admin edited someone else's document
        if (Auth::id() !== $document->user_id) {
            $document->user->notify(new DocumentActionNotification(
                Auth::user()->name . ' a modifié votre document "' . $document->title . '"'
            ));
        }

        return redirect()->route('documents.index')->with('success', 'Document modifié.');
    }

    public function destroy(Document $document)
    {
        Gate::authorize('delete', $document);

        $title = $document->title;
        $owner = $document->user;
        $wasDeletedByOther = Auth::id() !== $document->user_id;

        // Delete the current file and every archived version's file too
        Storage::delete($document->file_path);
        foreach ($document->versions as $version) {
            Storage::delete($version->file_path);
        }

        $document->delete(); // cascades: deletes versions + favorites rows automatically

        ActivityLog::log('document_deleted', 'a supprimé le document "' . $title . '"');

        if ($wasDeletedByOther) {
            $owner->notify(new DocumentActionNotification(
                Auth::user()->name . ' a supprimé votre document "' . $title . '"'
            ));
        }

        return redirect()->route('documents.index')->with('success', 'Document supprimé.');
    }

    public function download(Document $document)
    {
        Gate::authorize('view', $document);

        return Storage::download($document->file_path, $document->original_name);
    }

    // Toggle favorite on/off for the current user
    public function toggleFavorite(Document $document)
    {
        Gate::authorize('view', $document);

        $user = Auth::user();

        if ($user->favoriteDocuments()->where('documents.id', $document->id)->exists()) {
            $user->favoriteDocuments()->detach($document->id);
        } else {
            $user->favoriteDocuments()->attach($document->id);
        }

        return back();
    }

    // List a document's past versions
    public function versions(Document $document)
    {
        Gate::authorize('update', $document);

        return view('documents.versions', compact('document'));
    }

    // Download one specific old version
    public function downloadVersion(DocumentVersion $version)
    {
        Gate::authorize('update', $version->document);

        return Storage::download($version->file_path, $version->original_name);
    }

    // Export the (filtered) document list as a CSV file - opens directly in Excel
    public function exportExcel(Request $request)
    {
        $query = Document::with(['category', 'user']);

        if (!Auth::user()->isAdmin()) {
            $query->where(function ($q) {
                $q->where('is_public', true)->orWhere('user_id', Auth::id());
            });
        }

        if ($request->filled('title')) {
            $query->where('title', 'like', '%' . $request->title . '%');
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->filled('author')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->author . '%');
            });
        }
        if ($request->filled('mime_type')) {
            $query->where('mime_type', $request->mime_type);
        }

        $documents = $query->latest()->get();

        $callback = function () use ($documents) {
            $file = fopen('php://output', 'w');

            // En-têtes des colonnes
            fputcsv($file, ['Titre', 'Catégorie', 'Auteur', 'Type', 'Taille (KB)', 'Visibilité', 'Date d\'ajout']);

            foreach ($documents as $doc) {
                fputcsv($file, [
                    $doc->title,
                    $doc->category->name,
                    $doc->user->name,
                    $doc->mime_type,
                    number_format($doc->file_size / 1024, 2),
                    $doc->is_public ? 'Public' : 'Privé',
                    $doc->created_at->format('d/m/Y H:i'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="documents.csv"',
        ]);
    }

    // Export the (filtered) document list as a PDF report
    // Requires: sail composer require barryvdh/laravel-dompdf
    public function exportPdf(Request $request)
    {
        $query = Document::with(['category', 'user']);

        if (!Auth::user()->isAdmin()) {
            $query->where(function ($q) {
                $q->where('is_public', true)->orWhere('user_id', Auth::id());
            });
        }

        if ($request->filled('title')) {
            $query->where('title', 'like', '%' . $request->title . '%');
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->filled('author')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->author . '%');
            });
        }
        if ($request->filled('mime_type')) {
            $query->where('mime_type', $request->mime_type);
        }

        $documents = $query->latest()->get();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('documents.export-pdf', compact('documents'));

        return $pdf->download('documents.pdf');
    }
}
