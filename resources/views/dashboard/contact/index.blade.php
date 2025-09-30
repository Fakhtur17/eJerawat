@extends('layouts.dashboard')

@section('content')
<div class="container">
    <h2 class="mb-4">Daftar Pesan Kontak</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($contacts->isEmpty())
        <div class="alert alert-info">Belum ada pesan masuk.</div>
    @else
        <table class="table table-bordered table-striped">
            <thead style="background-color: #6C5B7B; color:white;">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>No HP</th>
                    <th>Pesan</th>
                    <th>Dikirim Pada</th>
                </tr>
            </thead>
            <tbody>
                @foreach($contacts as $key => $c)
                    <tr>
                        <td>{{ $key+1 }}</td>
                        <td>{{ $c->nama }}</td>
                        <td>{{ $c->email }}</td>
                        <td>{{ $c->no_hp }}</td>
                        <td>{{ $c->pesan }}</td>
                        <td>{{ \Carbon\Carbon::parse($c->created_at)->format('d M Y H:i') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
