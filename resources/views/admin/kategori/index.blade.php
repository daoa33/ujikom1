@extends('layouts.app')

@section('title', 'Kelola Kategori')

@section('content')
<section>
    <header style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h2>Kategori</h2>

        <a href="{{ route('kategori.create') }}" class="btn btn-success">
            <i class="fa fa-plus"></i>
        </a>

    </header>

    <div class="card">
        <div class="card-body">
            @if($kategori->count() > 0)
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Kategori</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kategori as $k)
                            <tr>
                                <td>{{ $k->id }}</td>
                                <td>{{ $k->nama_kategori }}</td>
                                <td>
                                    <a href="{{ route('kategori.edit', $k->id) }}">Edit</a>
                                    <form method="POST" action="{{ route('kategori.destroy', $k->id) }}" style="display: inline;" onsubmit="return confirm('Hapus?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger" style="padding: 0.25rem 0.5rem; font-size: 0.875rem;">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div style="text-align: center; padding: 3rem;">
                    <h3>Tidak ada kategori</h3>
                    <a href="{{ route('kategori.create') }}">Tambah pertama</a>
                </div>
            @endif
        </div>
    </div>
</section>
@endsection

