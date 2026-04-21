<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use Illuminate\Http\Request;

class JurusanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $jurusans = Jurusan::when($search, function ($query, $search) {
                $query->where('nama_jurusan', 'like', "%{$search}%")
                      ->orWhere('akreditasi', 'like', "%{$search}%");
            })
            ->orderBy('nama_jurusan')
            ->paginate(10)
            ->withQueryString();

        return view('jurusan.index', compact('jurusans', 'search'));
    }

    public function create()
    {
        return view('jurusan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_jurusan' => 'required|string|max:255|unique:jurusans,nama_jurusan',
            'akreditasi'   => 'required|in:A,B,C',
        ]);

        Jurusan::create($request->only('nama_jurusan', 'akreditasi'));

        return redirect()->route('jurusan.index')->with('success', 'Jurusan berhasil ditambahkan!');
    }

    public function edit(Jurusan $jurusan)
    {
        return view('jurusan.edit', compact('jurusan'));
    }

    public function update(Request $request, Jurusan $jurusan)
    {
        $request->validate([
            'nama_jurusan' => 'required|string|max:255|unique:jurusans,nama_jurusan,' . $jurusan->id_jurusan . ',id_jurusan',
            'akreditasi'   => 'required|in:A,B,C',
        ]);

        $jurusan->update($request->only('nama_jurusan', 'akreditasi'));

        return redirect()->route('jurusan.index')->with('success', 'Jurusan berhasil diperbarui!');
    }

    public function destroy(Jurusan $jurusan)
    {
        $jurusan->delete();
        return redirect()->route('jurusan.index')->with('success', 'Jurusan berhasil dihapus!');
    }
}