<?php

namespace App\Http\Controllers;

use App\Models\CafeTable;
use Illuminate\Http\Request;

class TableController extends Controller
{
    public function index()
    {
        $tables = CafeTable::orderBy('nomor_meja')->get();
        return view('tables.index', compact('tables'));
    }

    public function create()
    {
        return view('tables.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nomor_meja' => ['required', 'string', 'max:30', 'unique:tables,nomor_meja'],
            'kapasitas' => ['required', 'integer', 'min:1', 'max:20'],
            'status' => ['required', 'in:available,reserved,occupied'],
        ]);

        CafeTable::create($data);
        return redirect()->route('tables.index')->with('success', 'Meja berhasil ditambahkan.');
    }

    public function edit(CafeTable $table)
    {
        return view('tables.edit', compact('table'));
    }

    public function update(Request $request, CafeTable $table)
    {
        $data = $request->validate([
            'nomor_meja' => ['required', 'string', 'max:30', 'unique:tables,nomor_meja,' . $table->id],
            'kapasitas' => ['required', 'integer', 'min:1', 'max:20'],
            'status' => ['required', 'in:available,reserved,occupied'],
        ]);

        $table->update($data);
        return redirect()->route('tables.index')->with('success', 'Status meja diperbarui.');
    }

    public function destroy(CafeTable $table)
    {
        $table->delete();
        return redirect()->route('tables.index')->with('success', 'Meja berhasil dihapus.');
    }
}