@extends('layouts.dashboard')

@section('content')
<h1 class="display-6">Data Report</h1>
<a href="/export-report" class="btn" style="background-color: #6C5B7B; color: white;">Export PDF</a>
<table class="table mt-4">
    <tr style="background-color: #6C5B7B; color:white;">
        <th>Nama User</th>
        <th>No. Telp</th>
        <th>Jenis jerawat</th>
        <th>Tanggal Tes</th>
    </tr>
    @foreach ($data as $item)
    <tr>
        <td>{{$item->nama}}</td>
        <td>{{$item->no_telp}}</td>
        <td>{{$item->penyakit ?? "Tidak ada jerawat"}}</td>
        <td>{{$item->tanggal}}</td>
    </tr>
    @endforeach
</table>

@endsection