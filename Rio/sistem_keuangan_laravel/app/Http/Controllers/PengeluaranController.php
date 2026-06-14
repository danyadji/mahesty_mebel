<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengeluaran;
use App\Models\PengeluaranDetail;
use App\Models\Sumber;

class PengeluaranController extends Controller
{
    public function index()
    {
        $pengeluaran = Pengeluaran::with(['sumber', 'details'])->orderBy('id_pengeluaran', 'desc')->get();
        $sumber = Sumber::all();
        return view('pengeluaran.index', compact('pengeluaran', 'sumber'));
    }

    public function show($id)
    {
        $pengeluaran = Pengeluaran::with(['sumber', 'details'])->findOrFail($id);
        return response()->json($pengeluaran);
    }

    public function store(Request $request)
    {
        $request->validate([
            'tgl_pengeluaran' => 'required|date',
            'id_sumber' => 'required|exists:sumber,id_sumber',
            'jumlah' => 'required|integer|min:1'
        ]);

        try {
            \DB::beginTransaction();

            $pengeluaran = Pengeluaran::create([
                'tgl_pengeluaran' => $request->tgl_pengeluaran,
                'id_sumber' => $request->id_sumber,
                'jumlah' => $request->jumlah,
                'id_admin' => auth()->id() ?? 1
            ]);

            $detailData = [];
            $sumber = Sumber::find($request->id_sumber);

            switch ($sumber->nama) {
                case 'Gaji':
                    $detailData = [
                        'nama_penerima' => $request->nama_penerima ?? '',
                        'kehadiran' => $request->kehadiran ?? 0,
                        'bon' => $request->bon ?? 'T'
                    ];
                    break;
                case 'Bahan baku':
                    $detailData = [
                        'nama_bahan' => $request->nama_bahan ?? '',
                        'nama_penerima' => json_encode([
                            'ukuran' => $request->ukuran ?? '',
                            'harga_satuan' => (int)($request->harga_satuan ?? 0),
                            'jumlah_item' => (int)($request->jumlah_item ?? 1)
                        ])
                    ];
                    break;
                case 'Operasional':
                    $detailData = [
                        'keperluan' => $request->keperluan ?? '',
                        'keterangan' => $request->keterangan ?? ''
                    ];
                    break;
                case 'Uang darurat':
                    $detailData = [
                        'keterangan' => $request->keterangan ?? ''
                    ];
                    break;
            }

            if (!empty($detailData)) {
                $pengeluaran->details()->create($detailData);
            }

            \DB::commit();
            return redirect()->route('pengeluaran.index')->with('success', 'Pengeluaran berhasil ditambahkan!');
        } catch (\Exception $e) {
            \DB::rollBack();
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function storeDetail(Request $request, $id)
    {
        $request->validate([
            'nama_bahan' => 'required',
            'ukuran' => 'required',
            'harga_satuan' => 'required|integer',
            'jumlah_item' => 'required|integer'
        ]);

        $detail = PengeluaranDetail::create([
            'id_pengeluaran' => $id,
            'nama_bahan' => $request->nama_bahan,
            'nama_penerima' => json_encode([
                'ukuran' => $request->ukuran,
                'harga_satuan' => (int)$request->harga_satuan,
                'jumlah_item' => (int)$request->jumlah_item
            ])
        ]);

        return redirect()->route('pengeluaran.index')->with('success', 'Detail berhasil ditambahkan!');
    }

    public function updateDetail(Request $request, $id, $detailId)
    {
        $request->validate([
            'nama_bahan' => 'required',
            'ukuran' => 'required',
            'harga_satuan' => 'required|integer',
            'jumlah_item' => 'required|integer'
        ]);

        $detail = PengeluaranDetail::findOrFail($detailId);
        $detail->update([
            'nama_bahan' => $request->nama_bahan,
            'nama_penerima' => json_encode([
                'ukuran' => $request->ukuran,
                'harga_satuan' => (int)$request->harga_satuan,
                'jumlah_item' => (int)$request->jumlah_item
            ])
        ]);

        return redirect()->route('pengeluaran.index')->with('success', 'Detail berhasil diperbarui!');
    }

    public function deleteDetail($id, $detailId)
    {
        $detail = PengeluaranDetail::findOrFail($detailId);
        $detail->delete();

        return redirect()->route('pengeluaran.index')->with('success', 'Detail berhasil dihapus!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tgl_pengeluaran' => 'required|date',
            'id_sumber' => 'required|exists:sumber,id_sumber',
            'jumlah' => 'required|integer|min:1'
        ]);

        try {
            \DB::beginTransaction();

            $pengeluaran = Pengeluaran::findOrFail($id);
            $pengeluaran->update([
                'tgl_pengeluaran' => $request->tgl_pengeluaran,
                'id_sumber' => $request->id_sumber,
                'jumlah' => $request->jumlah
            ]);

            // Hapus detail lama dan buat baru sesuai sumber yang dipilih
            $pengeluaran->details()->delete();

            $detailData = [];
            $sumber = Sumber::find($request->id_sumber);

            switch ($sumber->nama) {
                case 'Gaji':
                    $detailData = [
                        'nama_penerima' => $request->nama_penerima ?? '',
                        'kehadiran' => $request->kehadiran ?? 0,
                        'bon' => $request->bon ?? 'T'
                    ];
                    break;
                case 'Bahan baku':
                    $detailData = [
                        'nama_bahan' => $request->nama_bahan ?? '',
                        'nama_penerima' => json_encode([
                            'ukuran' => $request->ukuran ?? '',
                            'harga_satuan' => (int)($request->harga_satuan ?? 0),
                            'jumlah_item' => (int)($request->jumlah_item ?? 1)
                        ])
                    ];
                    break;
                case 'Operasional':
                    $detailData = [
                        'keperluan' => $request->keperluan ?? '',
                        'keterangan' => $request->keterangan ?? ''
                    ];
                    break;
                case 'Uang darurat':
                    $detailData = [
                        'keterangan' => $request->keterangan ?? ''
                    ];
                    break;
            }

            if (!empty($detailData)) {
                $pengeluaran->details()->create($detailData);
            }

            \DB::commit();
            return redirect()->route('pengeluaran.index')->with('success', 'Pengeluaran berhasil diperbarui!');
        } catch (\Exception $e) {
            \DB::rollBack();
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function delete($id)
    {
        try {
            \DB::beginTransaction();

            $pengeluaran = Pengeluaran::findOrFail($id);
            $pengeluaran->details()->delete();
            $pengeluaran->delete();

            \DB::commit();
            return redirect()->route('pengeluaran.index')->with('success', 'Pengeluaran berhasil dihapus!');
        } catch (\Exception $e) {
            \DB::rollBack();
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
