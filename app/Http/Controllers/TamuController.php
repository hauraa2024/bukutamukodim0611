<?php

namespace App\Http\Controllers;

use App\Models\Tamu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TamuController extends Controller
{
    // List of koramil around Garut
    protected $koramils = [
        'Koramil 0607-01 Garut Kota' => 'Koramil 0607-01 Garut Kota',
        'Koramil 0607-02 Tarogong Kidul' => 'Koramil 0607-02 Tarogong Kidul',
        'Koramil 0607-03 Tarogong Kaler' => 'Koramil 0607-03 Tarogong Kaler',
        'Koramil 0607-04 Karangpawitan' => 'Koramil 0607-04 Karangpawitan',
        'Koramil 0607-05 Cilawu' => 'Koramil 0607-05 Cilawu',
        'Koramil 0607-06 Cikalong' => 'Koramil 0607-06 Cikalong',
        'Koramil 0607-07 Samarang' => 'Koramil 0607-07 Samarang',
        'Koramil 0607-08 Sukaraja' => 'Koramil 0607-08 Sukaraja',
        'Koramil 0607-09 Cisarua' => 'Koramil 0607-09 Cisarua',
        'Koramil 0607-10 Sinagar' => 'Koramil 0607-10 Sinagar',
    ];

    // List of TNI ranks
    protected $pangkats = [
        // Perwira Tinggi
        'Jenderal' => 'Jenderal',
        'Letnan Jenderal' => 'Letnan Jenderal',
        'Mayor Jenderal' => 'Mayor Jenderal',
        'Brigadir Jenderal' => 'Brigadir Jenderal',
        
        // Perwira Menengah
        'Kolonel' => 'Kolonel',
        'Letnan Kolonel' => 'Letnan Kolonel',
        'Mayor' => 'Mayor',
        'Kapten' => 'Kapten',
        
        // Perwira Pertama
        'Letnan' => 'Letnan',
        'Letnan Dua' => 'Letnan Dua',
        
        // Bintara Atas
        'Sersan Mayor' => 'Sersan Mayor',
        'Sersan Kepala' => 'Sersan Kepala',
        'Sersan' => 'Sersan',
        
        // Bintara
        'Kopral Kepala' => 'Kopral Kepala',
        'Kopral' => 'Kopral',
        
        // Prajurit
        'Prajurit Kepala' => 'Prajurit Kepala',
        'Prajurit' => 'Prajurit',
    ];

    public function getKoramils()
    {
        return $this->koramils;
    }

    public function getPangkats()
    {
        return $this->pangkats;
    }

    // Tampilkan halaman utama
    public function index()
    {
        $tamus = Tamu::orderBy('created_at', 'desc')->get();
        $koramils = $this->getKoramils();
        $pangkats = $this->getPangkats();
        return view('buku-tamu.index', compact('tamus', 'koramils', 'pangkats'));
    }

    // Simpan data tamu baru
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'pangkat' => 'required|string|max:100',
            'koramil' => 'required|string|max:255',
            'keperluan' => 'required|string',
            'tanggal' => 'required|date',
            'waktu' => 'required|date_format:H:i',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            Tamu::create([
                'nama' => $request->nama,
                'pangkat' => $request->pangkat,
                'koramil' => $request->koramil,
                'keperluan' => $request->keperluan,
                'tanggal' => $request->tanggal,
                'waktu' => $request->waktu . ':00'
            ]);

            return redirect()->route('tamu.index')
                ->with('success', 'Data tamu berhasil disimpan!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    // Tampilkan data untuk edit
    public function edit($id)
    {
        $tamu = Tamu::findOrFail($id);
        $koramils = $this->getKoramils();
        $pangkats = $this->getPangkats();
        return view('buku-tamu.edit', compact('tamu', 'koramils', 'pangkats'));
    }

    // Update data tamu
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'pangkat' => 'required|string|max:100',
            'koramil' => 'required|string|max:255',
            'keperluan' => 'required|string',
            'tanggal' => 'required|date',
            'waktu' => 'required|date_format:H:i',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $tamu = Tamu::findOrFail($id);
            $tamu->update([
                'nama' => $request->nama,
                'pangkat' => $request->pangkat,
                'koramil' => $request->koramil,
                'keperluan' => $request->keperluan,
                'tanggal' => $request->tanggal,
                'waktu' => $request->waktu . ':00'
            ]);

            return redirect()->route('tamu.index')
                ->with('success', 'Data tamu berhasil diupdate!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    // Hapus data tamu
    public function destroy($id)
    {
        try {
            $tamu = Tamu::findOrFail($id);
            $tamu->delete();

            return redirect()->route('tamu.index')
                ->with('success', 'Data tamu berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}