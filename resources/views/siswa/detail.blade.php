@extends('layouts.app')

@section('title', 'Detail Aspirasi')

@section('content')
<section>
    <article class="card">
        <div class="card-header">
            <h2>{{ $aspirasi->judul }}</h2>
        </div>
        <div class="card-body">
            <div style="display: grid; gap: 1rem; margin-bottom: 2rem;">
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
            <h3>Feedback Admin</h3>
        </div>
        <div class="card-body">
            @if($aspirasi->feedback->count() > 0)
                <ul style="padding-left: 1.5rem;">
                    @foreach($aspirasi->feedback as $fb)
                        <li style="margin-bottom: 1rem;">
                            <small style="opacity: 0.7;">{{ $fb->created_at->format('d M Y H:i') }}</small>
                            <p>{{ $fb->isi_feedback }}</p>
                        </li>
                    @endforeach
                </ul>
            @else
                <p>Belum ada feedback</p>
            @endif
        </div>
    </article>

    <article class="card" style="margin-top: 2rem;">
        <div class="card-header">
            <h3>Progress</h3>
        </div>
        <div class="card-body">
            @if($aspirasi->progress->count() > 0)
                <ul style="padding-left: 1.5rem;">
                    @foreach($aspirasi->progress as $p)
                        <li style="margin-bottom: 1rem;">
                            <small style="opacity: 0.7;">{{ $p->created_at->format('d M Y H:i') }}</small>
                            <p>{{ $p->keterangan }}</p>
                        </li>
                    @endforeach
                </ul>
            @else
                <p>Belum ada progress</p>
            @endif
        </div>
    </article>

    <div style="margin-top: 2rem;">
        <a href="{{ route('siswa.dashboard') }}" class="btn btn-secondary">Kembali</a>
    </div>
</section>
@endsection

