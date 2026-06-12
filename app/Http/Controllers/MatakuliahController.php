<?php

namespace App\Http\Controllers;

use App\Models\Matakuliah;
use App\Models\Jurusan;
use Illuminate\Http\Request;

class MatakuliahController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $matakuliahs = Matakuliah::with('jurusan')
            ->when($search, function ($query, $search) {
                $query->where('nama_matakuliah', 'like', "%{$search}%");
            })
            ->orderBy('nama_matakuliah')
            ->paginate(10)
            ->withQueryString();

        return view('matakuliah.index', compact('matakuliahs', 'search'));
    }

    public function create()
    {
        $jurusans = Jurusan::orderBy('nama_jurusan')->get();
        return view('matakuliah.create', compact('jurusans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_matakuliah' => 'required|string|max:255',
            'sks'             => 'required|integer|min:1|max:6',
            'id_jurusan'      => 'required|exists:jurusans,id_jurusan',
        ]);

        Matakuliah::create($request->only('nama_matakuliah', 'sks', 'id_jurusan'));

        return redirect()->route('matakuliah.index')->with('success', 'Matakuliah berhasil ditambahkan!');
    }

    public function edit(Matakuliah $matakuliah)
    {
        $jurusans = Jurusan::orderBy('nama_jurusan')->get();
        return view('matakuliah.edit', compact('matakuliah', 'jurusans'));
    }

    public function update(Request $request, Matakuliah $matakuliah)
    {
        $request->validate([
            'nama_matakuliah' => 'required|string|max:255',
            'sks'             => 'required|integer|min:1|max:6',
            'id_jurusan'      => 'required|exists:jurusans,id_jurusan',
        ]);

        $matakuliah->update($request->only('nama_matakuliah', 'sks', 'id_jurusan'));

        return redirect()->route('matakuliah.index')->with('success', 'Matakuliah berhasil diperbarui!');
    }

    public function destroy(Matakuliah $matakuliah)
    {
        $matakuliah->delete();
        return redirect()->route('matakuliah.index')->with('success', 'Matakuliah berhasil dihapus!');
    }

    public function exportCsv() {
        $fileName = 'matakuliah.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="'. $fileName .'"',
        ];

        $callback = function() {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($file, [
                'ID',
                'Matakuliah', 
                'SKS', 
                'Jurusan'
            ], ';');


            $matakuliah = Matakuliah::with('jurusan')->get();
            foreach ($matakuliah as $item) {

                fputcsv($file, [
                    $item->id,
                    $item->nama_matakuliah,
                    $item->sks,
                    $item->jurusan->nama_jurusan ?? '-'
                ], ';');
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function print()
    {
        $matakuliah = Matakuliah::with('jurusan')->get();
        return view('matakuliah.print', compact('matakuliah'));
    }

    public function exportExcel() {
        $matakuliah = Matakuliah::with('jurusan')->get();

        return response()
            ->view('matakuliah.excel', compact('matakuliah'))
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename="matakuliah.xls"');
    }

}