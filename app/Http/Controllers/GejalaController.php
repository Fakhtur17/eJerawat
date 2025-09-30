<?php

namespace App\Http\Controllers;

use App\Exports\GejalaExport;
use App\Models\Gejala;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class GejalaController extends Controller
{
    public function index(){
        $data = Gejala::all();
        return view('dashboard.gejala.index', compact('data'));
    }

    public function get(){
        return Gejala::all();
    }

    public function store(Request $request){
    $request->validate([
        'nama' => 'required|string|max:255',
    ]);

    // Buat kode otomatis: G01, G02, ...
    $last = Gejala::orderBy('id', 'desc')->first();
    $nextNumber = $last ? intval(substr($last->kode, 1)) + 1 : 1;
    $kode = 'G' . str_pad($nextNumber, 2, '0', STR_PAD_LEFT);

    Gejala::create([
        'nama' => $request->nama,
        'kode' => $kode,
    ]);

    return response()->json(['status' => 'success']);
}


    public function update(Request $request){
        $request->validate([
            'id' => 'required|exists:gejala,id',
            'nama' => 'required|string|max:255',
        ]);

        Gejala::where('id', $request->id)->update([
            'nama' => $request->nama,
        ]);

        return response()->json(['status' => 'success']);
    }

    public function delete($id){
        Gejala::destroy($id);
        return redirect()->to('/dashboard/gejala');
    }

    public function export(){
        return Excel::download(new GejalaExport, 'gejala.pdf', \Maatwebsite\Excel\Excel::DOMPDF);
    }
}
