<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Attachment;

class AttachmentController extends Controller
{
    public function upload(Request $request, Post $post)
    {
        $request->validate([
            'file' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048'
        ]);

        $file = $request->file('file');

        $path = $file->store('attachments', 'public');

        Attachment::create([
            'post_id' => $post->id,
            'filename' => basename($path),
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
            'path' => $path
        ]);

        return back()->with('success', 'Archivo subido correctamente');
    }
}