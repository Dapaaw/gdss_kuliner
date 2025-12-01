<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Alternatif; 
use Illuminate\Http\Request;

class AlternativeController extends Controller
{
    public function index()
    {
        $alternatives = Alternatif::all();
        return view('alternatives.index', compact('alternatives'));
    }

    public function create()
    {
        return view('alternatives.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|unique:alternatives,code',
            'name' => 'required',
        ]);

        Alternatif::create($request->all());

        return redirect()->route('alternatives.index')->with('success', 'Data Alternatif berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $alternative = Alternatif::findOrFail($id);
        return view('alternatives.edit', compact('alternative'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'code' => 'required|unique:alternatives,code,' . $id,
            'name' => 'required',
        ]);

        $alt = Alternatif::findOrFail($id);
        $alt->update($request->all());

        return redirect()->route('alternatives.index')->with('success', 'Data Alternatif berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $alt = Alternatif::findOrFail($id);
        $alt->delete();

        return redirect()->route('alternatives.index')->with('success', 'Data Alternatif berhasil dihapus.');
    }
}