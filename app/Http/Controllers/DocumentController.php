<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Document;
use App\Events\DocumentUpdated;

class DocumentController extends Controller
{
    public function documents()
    {
        $documents = Document::latest()->get();

        return view('documents', compact('documents'));
    }

    public function create()
    {
        $document = Document::create([
            'title' => 'Untitled Document',
            'content' => '',
            'last_edited_by' => auth()->user()->name
        ]);

        return redirect('/editor/' . $document->id);
    }

    public function index($id)
    {
        $document = Document::findOrFail($id);

        return view('editor', compact('document'));
    }

    public function save(Request $request, $id)
    {
        $document = Document::findOrFail($id);

        $document->content = $request->content;

        $document->last_edited_by = auth()->user()->name;

        $document->save();
        broadcast(new DocumentUpdated(
        $document->id,
        $request->content,
        
        auth()->user()->name
    ))->toOthers();

        return response()->json([
            'success' => true
        ]);
    }
}