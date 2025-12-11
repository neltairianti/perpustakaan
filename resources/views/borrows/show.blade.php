@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header">
                <h4>Detail Peminjaman</h4>
            </div>
            <div class="card-body">
                <table class="table">
                    <tr>
                        <th width="200">Buku</th>
                        <td>{{ $borrow->book->title }}</td>
                    </tr>
                    <tr>
                        <th>Kode Buku</th>
                        <td>{{ $borrow->book->code }}</td>
                    </tr>
                    <tr>
                        <th>Anggota</th>
                        <td>{{ $borrow->member->name }}</td>
                    </tr>
                    <tr>
                        <th>Kode Anggota</th>
                        <td>{{ $borrow->member->member_code }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Pinjam</th>
                        <td>{{ $borrow->borrow_date->format('d/m/Y') }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Jatuh Tempo</th>
                        <td>{{ $borrow->due_date->format('d/m/Y') }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Dikembalikan</th>
                        <td>{{ $borrow->return_date ? $borrow->return_date->format('d/m/Y') : '-' }}</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            @if($borrow->status == 'borrowed')
                                <span class="badge bg-warning">Dipinjam</span>
                            @else
                                <span class="badge bg-success">Dikembalikan</span>
                            @endif
                        </td>
                    </tr>
                </table>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('borrows.index') }}" class="btn btn-secondary">Kembali</a>
                    <div>
                        @if($borrow->status == 'borrowed')
                            <form action="{{ route('borrows.return', $borrow) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-success">Kembalikan Buku</button>
                            </form>
                        @endif
                        <form action="{{ route('borrows.destroy', $borrow) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
