@extends('layouts.app')

@section('title', 'Dashboard Siswa')

@section('content')
<section>
    <header style="margin-bottom: 2rem;">
        <h2 style="margin-bottom: 0.5rem;">
            <i class="fa fa-gauge-high" style="color: var(--primary-color, #2563eb); margin-right: 0.75rem;"></i>
            Dashboard Siswa
        </h2>
        <p style="margin: 0; opacity: 0.8; font-size: 1.1rem;">{{ optional(Auth::user())->name ?? 'Siswa' }}</p>
    </header>

    @if(session('success'))
        <div class="alert alert-success">
            <i class="fa fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    <!-- Add Aspirasi Button -->
    <div class="flex" style="justify-content: flex-start; margin-bottom: 2rem;">
        <a href="{{ route('siswa.aspirasi.create') }}" class="btn btn-primary" style="font-size: 1.05rem; padding: 1rem 2rem;">
            <i class="fa fa-plus"></i> Tambah Aspirasi Baru
        </a>
    </div>

    <!-- Aspirasi List -->
    <article class="card">
        <div class="card-header">
            <h3><i class="fa fa-list"></i> Aspirasi Anda ({{ $aspirasi->count() }})</h3>
        </div>
        <div class="card-body" style="padding: 0;">
            @forelse($aspirasi as $index => $a)
                <article style="display: flex; align-items: center; padding: 1.5rem; border-bottom: 1px solid rgba(0,0,0,0.05); transition: all 0.3s ease;">
                    <div style="width: 60px; height: 60px; background: var(--primary); color: white; border-radius: 16px; display: flex; flex-direction: column; align-items: center; justify-content: center; font-weight: 700; font-size: 1rem; margin-right: 1.75rem; flex-shrink: 0; box-shadow: var(--shadow);">
                        <div style="font-size: 1.2rem;">{{ $index + 1 }}</div>
                        <div style="font-size: 0.75rem; opacity: 0.9;">{{ $a->status }}</div>
                    </div>
                    <div style="flex: 1;">
                        <div class="flex" style="gap: 0.75rem; align-items: center; margin-bottom: 0.5rem;">
                            <span class="badge badge-info">{{ optional($a->kategori)->nama_kategori ?? 'Tanpa kategori' }}</span>
                            <small style="opacity: 0.7;">{{ $a->created_at->format('d M Y') }}</small>
                        </div>
                        <h4 style="margin: 0 0 0.75rem 0; font-size: 1.25rem; font-weight: 600; line-height: 1.3;">{{ $a->judul }}</h4>
                        <p style="margin: 0 0 1rem 0; opacity: 0.85; line-height: 1.6;">{{ Str::limit($a->isi, 140) }}</p>
                    </div>
                    <a href="{{ route('siswa.aspirasi.detail', $a->id) }}" class="btn btn-outline" style="white-space: nowrap;">
                        <i class="fa fa-arrow-right"></i> Lihat Detail
                    </a>
                </article>
            @empty
                <div style="text-align: center; padding: 5rem 2rem;">
                    <i class="fa fa-clipboard-list" style="font-size: 5rem; color: var(--primary); margin-bottom: 1.5rem; opacity: 0.6;"></i>
                    <h3 style="color: var(--dark); margin-bottom: 1rem;">Belum ada aspirasi</h3>
                    <p style="opacity: 0.8; max-width: 400px; margin: 0 auto 2rem;">Mulai dengan membuat aspirasi pertama Anda.</p>
                    <a href="{{ route('siswa.aspirasi.create') }}" class="btn btn-primary" style="font-size: 1.1rem;">
                        <i class="fa fa-plus"></i> Buat Aspirasi Pertama
                    </a>
                </div>
            @endforelse
        </div>
    </article>
</section>
@endsection

