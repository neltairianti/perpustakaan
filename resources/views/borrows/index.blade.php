@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Data Peminjaman</h2>
    <a href="{{ route('borrows.create') }}" class="btn btn-primary">Tambah Peminjaman</a>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Buku</th>
                    <th>Anggota</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Kembali</th>
                    <th>Tgl Dikembalikan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($borrows as $borrow)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $borrow->book->title }}</td>
                    <td>{{ $borrow->member->name }}</td>
                    <td>{{ $borrow->borrow_date->format('d/m/Y') }}</td>
                    <td>{{ $borrow->due_date->format('d/m/Y') }}</td>
                    <td>{{ $borrow->return_date ? $borrow->return_date->format('d/m/Y') : '-' }}</td>
                    <td>
                        @if($borrow->status == 'borrowed')
                            <span class="badge bg-warning">Dipinjam</span>
                        @else
                            <span class="badge bg-success">Dikembalikan</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('borrows.show', $borrow) }}" class="btn btn-sm btn-info">Detail</a>
                        @if($borrow->status == 'borrowed')
                            <form action="{{ route('borrows.return', $borrow) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success">Kembalikan</button>
                            </form>
                        @endif
                        <form action="{{ route('borrows.destroy', $borrow) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center">Tidak ada data</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-3">
            {{ $borrows->links() }}
        </div>
    </div>
</div>
@endsection
