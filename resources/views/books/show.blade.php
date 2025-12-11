@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header">
                <h4>Detail Buku</h4>
            </div>
            <div class="card-body">
                <table class="table">
                    <tr>
                        <th width="200">Kode Buku</th>
                        <td>{{ $book->code }}</td>
                    </tr>
                    <tr>
                        <th>Judul</th>
                        <td>{{ $book->title }}</td>
                    </tr>
                    <tr>
                        <th>Pengarang</th>
                        <td>{{ $book->author }}</td>
                    </tr>
                    <tr>
                        <th>Penerbit</th>
                        <td>{{ $book->publisher }}</td>
                    </tr>
                    <tr>
                        <th>Tahun Terbit</th>
                        <td>{{ $book->year }}</td>
                    </tr>
                    <tr>
                        <th>Stok</th>
                        <td>{{ $book->stock }}</td>
                    </tr>
                </table>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('books.index') }}" class="btn btn-secondary">Kembali</a>
                    <div>
                        <a href="{{ route('books.edit', $book) }}" class="btn btn-warning">Edit</a>
                        <form action="{{ route('books.destroy', $book) }}" method="POST" class="d-inline">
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
