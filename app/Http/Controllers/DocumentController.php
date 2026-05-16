<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Document;

class DocumentController extends Controller
{
    public function index()
    {
        $document = Document::first();

        if (!$document) {

            $document = Document::create([
                'title' => 'Dokumen Pertama',
                'content' => ''
            ]);
        }

        return view('editor', compact('document'));
    }

    public function save(Request $request, $id)
    {
        $document = Document::findOrFail($id);

        $document->content = $request->content;
        $document->last_edited_by = 'Nisa';

        $document->save();

        return response()->json([
            'success' => true
        ]);
    }
}