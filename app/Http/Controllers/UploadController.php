<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Upload;

class UploadController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:jpg,jpeg,png,doc,docx|max2048'
        ]);

        //simpan file
        $path =$request->file('file')->store('uploads','public');

        //simpan database
        Upload::create([
            'filename' => $request->file('file')->getClientOriginalName(),
            'filepath' => $path,
            'user_id' => auth()->id(), //hubungkan ke user login
        ]);

        return back()->with('success','File berhasil  di upload!');
    }

    public function destroy(Upload $upload)
    {
        //hanya pemilik file atau admin yang boleh hapus
        if ($upload->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403, 'Anda tidak berhak menghapus file ini.');
        }

        \Storage::delete('public/' . $upload->filepath);
        $upload->delete();

        return back()->with('success','File berhasil di hapus!');
    }
}
