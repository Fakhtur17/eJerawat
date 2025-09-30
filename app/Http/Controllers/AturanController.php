<?php

namespace App\Http\Controllers;

use App\Exports\AturanExport;
use App\Models\Aturan;
use App\Models\Penyakit;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class AturanController extends Controller
{
    public function index()
    {
        $data = Penyakit::all();
        return view('dashboard.aturan.index', compact('data'));
    }

    public function get($penyakit_id)
    {
        return Aturan::join('gejala', 'aturan.gejala_id', '=', 'gejala.id')
            ->where('aturan.penyakit_id', $penyakit_id)
            ->get(['gejala.id', 'gejala.nama']);
    }

    public function store(Request $request)
    {
        $data = $request->input('data');

        if (empty($data) || !isset($data[0]['penyakit_id'])) {
            return response()->json([
                'success' => false,
                'message' => 'Data aturan tidak valid'
            ], 400);
        }

        Aturan::where('penyakit_id', $data[0]['penyakit_id'])->delete();

        Aturan::upsert(
            $data,
            ['penyakit_id', 'gejala_id'],
            ['penyakit_id', 'gejala_id']
        );

        return response()->json([
            'success' => true,
            'message' => 'Aturan berhasil disimpan'
        ]);
    }

    public function exportExcel()
    {
        return Excel::download(new AturanExport, 'aturan.xlsx');
    }
}
