@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<section>
    <header style="padding: 2rem 0;">
    <div style="max-width: 1200px; margin: 0 auto; padding: 0 2rem;">
            <h2>Dashboard Admin</h2>
            <p style="margin: 0; opacity: 0.8;">{{ optional(Auth::user())->name ?? 'Admin' }}</p>
        </div>
    </header>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Filter Card -->
    <article class="card" style="margin-bottom: 2rem;">
        <div class="card-header">
            <h3><i class="fa fa-filter"></i> Filter Aspirasi</h3>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.dashboard') }}" class="grid" style="grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));">
                <div>
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" value="{{ request('tanggal') }}">
                </div>
                <div>
                    <label>Kategori</label>
                    <select name="kategori_id">
                        <option value="">Semua Kategori</option>
                        @foreach($kategori as $k)
                            <option value="{{ $k->id }}" {{ request('kategori_id') == $k->id ? 'selected' : '' }}>{{ $k->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label>Nama Siswa</label>
                    <input type="text" name="nama_siswa" value="{{ request('nama_siswa') }}" placeholder="Cari nama siswa...">
                </div>
                <div class="flex" style="align-self: end; gap: 1rem;">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-search"></i> Filter
                    </button>
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                        <i class="fa fa-refresh"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </article>

    <!-- Aspirasi List -->
    <article class="card">
        <div class="card-header">
            <h3><i class="fa fa-list"></i> Daftar Aspirasi ({{ $aspirasi->count() }})</h3>
        </div>
        <div class="card-body" style="padding: 0;">
            @forelse($aspirasi as $index => $a)
                <article style="display: flex; align-items: center; padding: 1.5rem; border-bottom: 1px solid rgba(0,0,0,0.05); transition: background 0.2s;">
                    <div style="width: 50px; height: 50px; background: var(--primary); color: white; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 1.1rem; margin-right: 1.5rem; flex-shrink: 0;">
                        {{ $index + 1 }}
                    </div>
                    <div style="flex: 1;">
                        <h4 style="margin: 0 0 0.5rem 0; font-size: 1.1rem; font-weight: 600;">{{ $a->judul }}</h4>
                        <div class="flex" style="gap: 1rem; margin-bottom: 0.5rem; flex-wrap: wrap;">
                            <span class="badge badge-info">{{ optional($a->kategori)->nama_kategori ?? 'Tidak ada' }}</span>
                            <span class="badge badge-{{ $a->status == 'dikirim' ? 'warning' : ($a->status == 'diproses' ? 'info' : 'success') }}">
                                {{ ucfirst($a->status) }}
                            </span>
                            <span style="opacity: 0.7;">{{ optional($a->user)->name ?? 'Anonim' }}</span>
                            <small style="opacity: 0.6;">{{ $a->created_at->diffForHumans() }}</small>
                        </div>
                        <p style="margin: 0; opacity: 0.8; max-width: 600px;">{{ Str::limit($a->isi, 120) }}</p>
                    </div>
                    <div class="flex" style="gap: 0.5rem;">
                        <a href="{{ route('admin.aspirasi.detail', $a->id) }}" class="btn btn-outline" style="padding: 0.75rem;">
                            <i class="fa fa-eye"></i>
                        </a>
                    </div>
                </article>
            @empty
                <div style="text-align: center; padding: 4rem 2rem; opacity: 0.5;">
                    <i class="fa fa-inbox" style="font-size: 4rem; margin-bottom: 1rem; color: var(--primary);"></i>
                    <h3>Tidak ada aspirasi ditemukan</h3>
                    <p style="max-width: 400px; margin: 0 auto;">Coba ubah filter atau tunggu siswa mengirim aspirasi baru.</p>
                </div>
            @endforelse
        </div>
    </article>

    <!-- Quick Menu -->
    <article class="grid" style="grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));">
        <div class="card">
            <div class="card-body">
                <h3 style="margin-top: 0;"><i class="fa fa-cogs"></i> Menu Cepat</h3>
                <div class="flex" style="flex-direction: column; gap: 1rem;">

                    <a href="{{ route('kategori.index') }}" class="btn btn-primary">
                        <i class="fa fa-layer-group"></i> Kelola Kategori
                    </a>

                    <a href="{{ route('kategori.create') }}" class="btn btn-success">
                        <i class="fa fa-plus"></i> Tambah Kategori
                    </a>

                </div>
            </div>
        </div>
    </article>
</section>
@endsection

