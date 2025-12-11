@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header">
                <h4>Detail Anggota</h4>
            </div>
            <div class="card-body">
                <table class="table">
                    <tr>
                        <th width="200">Kode Anggota</th>
                        <td>{{ $member->member_code }}</td>
                    </tr>
                    <tr>
                        <th>Nama Lengkap</th>
                        <td>{{ $member->name }}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>{{ $member->email }}</td>
                    </tr>
                    <tr>
                        <th>Telepon</th>
                        <td>{{ $member->phone }}</td>
                    </tr>
                    <tr>
                        <th>Alamat</th>
                        <td>{{ $member->address }}</td>
                    </tr>
                </table>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('members.index') }}" class="btn btn-secondary">Kembali</a>
                    <div>
                        <a href="{{ route('members.edit', $member) }}" class="btn btn-warning">Edit</a>
                        <form action="{{ route('members.destroy', $member) }}" method="POST" class="d-inline">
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
