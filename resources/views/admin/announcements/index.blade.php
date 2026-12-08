@extends('layouts.app')

@section('title', 'Kelola Pengumuman - Pusaka Merdeka')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-8">
    <div>
        <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Pengumuman Platform</h1>
        <p class="text-sm text-[var(--pm-muted)] mt-1">Terbitkan pengumuman global, per role, atau per kelas. Setiap pengumuman otomatis mengirim notifikasi ke penerima.</p>
    </div>

    @if (session('success'))
        <div role="status" class="p-4 rounded-xl border border-[var(--pm-success)] bg-[var(--pm-success-soft)] text-sm font-medium text-[var(--pm-success)]">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('admin.announcements.store') }}" class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-4">
        @csrf
        <h2 class="text-lg font-bold">Buat Pengumuman Baru</h2>
        <div class="grid sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
                <label for="title" class="block text-xs font-semibold mb-1">Judul Pengumuman</label>
                <input id="title" name="title" type="text" required value="{{ old('title') }}" class="pm-focus w-full min-h-[42px] px-3 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm">
            </div>
            <div>
                <label for="target_role" class="block text-xs font-semibold mb-1">Target Penerima</label>
                <select id="target_role" name="target_role" class="pm-focus w-full min-h-[42px] px-3 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm">
                    <option value="all">Semua Pengguna</option>
                    <option value="guru">Hanya Guru</option>
                    <option value="murid">Hanya Murid</option>
                </select>
            </div>
            <div>
                <label for="class_id" class="block text-xs font-semibold mb-1">Khusus Kelas (Opsional)</label>
                <select id="class_id" name="class_id" class="pm-focus w-full min-h-[42px] px-3 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm">
                    <option value="">Global (Tidak Terikat Kelas)</option>
                    @foreach ($classes as $c)
                        <option value="{{ $c->id }}">Kelas {{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sm:col-span-2">
                <label for="body" class="block text-xs font-semibold mb-1">Isi Pengumuman</label>
                <textarea id="body" name="body" rows="3" required class="pm-focus w-full p-3 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm">{{ old('body') }}</textarea>
            </div>
        </div>
        <div class="flex flex-wrap items-center justify-between gap-3">
            <label class="inline-flex items-center gap-2 text-xs font-semibold">
                <input type="checkbox" name="is_pinned" value="1" class="w-4 h-4 accent-[var(--pm-maroon)]">
                <span>Sematkan di bagian atas</span>
            </label>
            <button type="submit" class="pm-focus min-h-[42px] px-5 rounded-lg bg-[var(--pm-maroon)] hover:bg-[var(--pm-maroon-hover)] text-white text-xs font-semibold">Terbitkan Pengumuman</button>
        </div>
    </form>

    <div class="space-y-3">
        @forelse ($announcements as $item)
            <article class="p-5 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                <div class="space-y-1.5">
                    <div class="flex flex-wrap items-center gap-2 text-xs">
                        @if ($item->is_pinned)
                            <span class="px-2 py-0.5 rounded bg-[var(--pm-maroon)] text-white font-semibold">Disematkan</span>
                        @endif
                        <span class="px-2 py-0.5 rounded bg-[var(--pm-surface-alt)] border border-[var(--pm-border)] font-semibold">
                            {{ $item->schoolClass ? 'Kelas '.$item->schoolClass->name : 'Target: '.strtoupper($item->target_role) }}
                        </span>
                        <span class="text-[var(--pm-muted)]">{{ $item->published_at?->format('d M Y H:i') }} oleh {{ $item->author?->name }}</span>
                    </div>
                    <h3 class="text-base font-bold">{{ $item->title }}</h3>
                    <p class="text-sm text-[var(--pm-muted)] leading-relaxed">{{ $item->body }}</p>
                </div>
                <form method="POST" action="{{ route('admin.announcements.destroy', $item) }}" onsubmit="return confirm('Hapus pengumuman ini?')" class="shrink-0">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="pm-focus min-h-[38px] px-3 rounded-lg border border-red-300 text-red-600 text-xs font-semibold hover:bg-red-50">Hapus</button>
                </form>
            </article>
        @empty
            <div class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] text-sm text-[var(--pm-muted)]">Belum ada pengumuman.</div>
        @endforelse
        {{ $announcements->links() }}
    </div>
</div>
@endsection
