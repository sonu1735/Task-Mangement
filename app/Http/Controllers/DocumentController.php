<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DocumentController extends Controller
{
    public function index(Request $request)
    {
        $documents = $request->user()->documents()->latest()->get();
        return view('documents.index', compact('documents'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:jpeg,png,jpg,gif,pdf|max:10240', // 10MB max
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $originalName = $file->getClientOriginalName();
            $mimeType = $file->getMimeType();
            $size = $file->getSize();

            $path = $file->store('documents', 'public');

            $document = $request->user()->documents()->create([
                'original_name' => $originalName,
                'filename' => basename($path),
                'mime_type' => $mimeType,
                'path' => $path,
                'size' => $size,
            ]);

            return response()->json([
                'success' => true,
                'document' => $document,
                'url' => asset('storage/' . $path)
            ]);
        }

        return response()->json(['success' => false, 'message' => 'No file uploaded'], 400);
    }

    public function destroy(Request $request, string $id)
    {
        $document = $request->user()->documents()->findOrFail($id);

        if (\Storage::disk('public')->exists($document->path)) {
            \Storage::disk('public')->delete($document->path);
        }

        $document->delete();

        return redirect()->back()->with('success', 'Document deleted successfully.');
    }
}
