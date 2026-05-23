<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PenanggungJawab;
use Illuminate\Http\Request;

class AdminPenanggungJawabController extends Controller
{
    public function index()
    {
        $list = PenanggungJawab::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.penanggung-jawab.index', compact('list'));
    }

    public function create()
    {
        return view('admin.penanggung-jawab.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pj' => 'required|string|max:255',
            'no_kontak' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
        ]);

        PenanggungJawab::create($request->only(['nama_pj', 'no_kontak', 'email']));

        return redirect()->route('admin.penanggung-jawab.index')->with('success', 'Penanggung jawab berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $pj = PenanggungJawab::findOrFail($id);
        return view('admin.penanggung-jawab.edit', compact('pj'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_pj' => 'required|string|max:255',
            'no_kontak' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
        ]);

        $pj = PenanggungJawab::findOrFail($id);
        $pj->update($request->only(['nama_pj', 'no_kontak', 'email']));

        return redirect()->route('admin.penanggung-jawab.index')->with('success', 'Penanggung jawab berhasil diupdate.');
    }

    public function destroy($id)
    {
        $pj = PenanggungJawab::findOrFail($id);
        $pj->delete();

        return redirect()->route('admin.penanggung-jawab.index')->with('success', 'Penanggung jawab berhasil dihapus.');
    }
}