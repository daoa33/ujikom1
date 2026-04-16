@extends('layouts.app')

@section('title', 'Detail Aspirasi Admin')

@section('content')
<section>
    <article class="card">
        <div class="card-header">
            <h2>{{ $aspirasi->judul }}</h2>
        </div>
        <div class="card-body">
            <div style="display: grid; gap: 1rem; margin-bottom: 2rem;">
                <div><strong>Pengirim:</strong> {{ optional($aspirasi->user)->name ?? 'Tidak ada' }}</div>
                <div><strong>Kategori:</strong> {{ optional($aspirasi->kategori)->nama_kategori ?? 'Tidak ada' }}</div>
                <div><strong>Status:</strong> {{ ucfirst($aspirasi->status) }}</div>
                <div><strong>Tanggal:</strong> {{ $aspirasi->created_at->format('d M Y H:i') }}</div>
            </div>
            <div>
                <strong>Isi:</strong>
                <p style="white-space: pre-wrap;">{{ $aspirasi->isi }}</p>
            </div>
        </div>
    </article>

    <article class="card" style="margin-top: 2rem;">
        <div class="card-header">
            <h3>Tambah Feedback</h3>
        </div>
        <div class="card-body">
            @if(session('success_feedback'))
                <div class="alert alert-success">{{ session('success_feedback') }}</div>
            @endif
            <form action="{{ route('admin.aspirasi.feedback', $aspirasi->id) }}" method="POST">
                @csrf
                <div style="margin-bottom: 1rem;">
                    <label>Tulis feedback</label>
                    <textarea name="isi_feedback" rows="4" required style="width: 100%;"></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Kirim Feedback</button>
            </form>
            @if($aspirasi->feedback->count() > 0)
                <h4 style="margin-top: 2rem;">Feedback Sebelumnya</h4>
                <ul style="padding-left: 1.5rem;">
                    @foreach($aspirasi->feedback as $fb)
                        <li style="margin-bottom: 1rem;">
                            <small style="opacity: 0.7;">{{ $fb->created_at->format('d M Y H:i') }}</small>
                            <p>{{ $fb->isi_feedback }}</p>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </article>

    <article class="card" style="margin-top: 2rem;">
        <div class="card-header">
            <h3>Update Status</h3>
        </div>
        <div class="card-body">
            @if(session('success_progress'))
                <div class="alert alert-success">{{ session('success_progress') }}</div>
            @endif
            <form action="{{ route('admin.aspirasi.progress', $aspirasi->id) }}" method="POST">
                @csrf
                <div style="margin-bottom: 1rem;">
                    <label>Status</label>
                    <select name="status" required>
                        <option value="dikirim" {{ $aspirasi->status === 'dikirim' ? 'selected' : '' }}>Dikirim</option>
                        <option value="diproses" {{ $aspirasi->status === 'diproses' ? 'selected' : '' }}>Diproses</option>
                        <option value="selesai" {{ $aspirasi->status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-success">Update</button>
            </form>
        </div>
    </article>

    <div style="margin-top: 2rem;">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Kembali</a>
    </div>
</section>
@endsection

