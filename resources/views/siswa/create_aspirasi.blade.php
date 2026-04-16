@extends('layouts.app')

@section('title', 'Buat Aspirasi')

@section('content')
<section class="grid" style="place-items: center;">
    <article class="card" style="width: 100%; max-width: 600px;">
        <div class="card-header">
            <h2>Buat Aspirasi Baru</h2>
        </div>
        <div class="card-body">
            <form action="{{ route('siswa.aspirasi.store') }}" method="POST">
                @csrf
                <div>
                    <label>Kategori</label>
                    <select name="kategori_id" required>
                        <option value="">Pilih Kategori</option>
                        @foreach($kategori as $k)
                            <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label>Judul</label>
                    <input type="text" name="judul" required>
                </div>
                <div>
                    <label>Isi</label>
                    <textarea name="isi" rows="6" required></textarea>
                </div>
                <div style="display: flex; gap: 1rem;">
                    <button type="submit" class="btn btn-primary">Kirim</button>
                    <a href="{{ route('siswa.dashboard') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </article>
</section>
@endsection

