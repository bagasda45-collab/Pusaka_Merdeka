@extends('layouts.app')

@section('title', 'Materi Saya - Pusaka Merdeka')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Materi Pembelajaran Saya</h1>
            <p class="text-sm text-[var(--pm-muted)] mt-1">Buat, perbarui, dan publikasikan materi Pendidikan Pancasila untuk murid Anda.</p>
        </div>
        <a href="{{ route('guru.materials.create') }}" class="pm-focus min-h-[44px] px-4 rounded-lg bg-[var(--pm-maroon)] hover:bg-[var(--pm-maroon-hover)] text-white text-sm font-semibold inline-flex items-center justify-center shrink-0">
            Buat Materi Baru
        </a>
    </div>

    @if (session('success'))
        <div role="status" class="p-4 rounded-xl border border-[var(--pm-success)] bg-[var(--pm-success-soft)] text-sm font-medium text-[var(--pm-success)]">
            {{ session('success') }}
        </div>
    @endif

    <div class="rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] overflow-hidden">
        @if ($materials->isEmpty())
            <div class="p-8 text-center">
                <h2 class="text-base font-bold">Anda belum membuat materi</h2>
                <p class="text-sm text-[var(--pm-muted)] mt-1">Mulai buat materi pembelajaran pertama atau simpan sebagai draft.</p>
                <div class="mt-4">
                    <a href="{{ route('guru.materials.create') }}" class="pm-focus min-h-[44px] px-4 rounded-lg bg-[var(--pm-maroon)] text-white text-sm font-semibold inline-flex items-center">Buat Materi Baru</a>
                </div>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-[var(--pm-border)] bg-[var(--pm-surface-alt)] text-xs uppercase text-[var(--pm-muted)]">
                        <tr>
                            <th class="px-5 py-3.5">Bab</th>
                            <th class="px-5 py-3.5">Judul Materi</th>
                            <th class="px-5 py-3.5 text-center">Lampiran</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--pm-border)] pm-tabular">
                        @foreach ($materials as $material)
                            <tr>
                                <td class="px-5 py-3.5 text-[var(--pm-muted)]">{{ $material->chapter?->title }}</td>
                                <td class="px-5 py-3.5 font-semibold">{{ $material->sort_order }}. {{ $material->title }}</td>
                                <td class="px-5 py-3.5 text-center">{{ $material->attachments_count }}</td>
                                <td class="px-5 py-3.5">
                                    @if ($material->is_published)
                                        <span class="text-xs font-semibold text-[var(--pm-success)]">Terbit</span>
                                    @else
                                        <span class="text-xs font-semibold text-[var(--pm-muted)]">Draft</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <div class="inline-flex items-center justify-end gap-2">
                                        <a href="{{ route('guru.materials.edit', $material) }}" class="pm-focus min-h-[36px] px-3 rounded-lg border border-[var(--pm-border)] hover:bg-[var(--pm-surface-alt)] text-xs font-semibold inline-flex items-center">Edit</a>
                                        <form method="POST" action="{{ route('guru.materials.destroy', $material) }}" onsubmit="return confirm('Hapus materi {{ $material->title }}?')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="pm-focus min-h-[36px] px-3 rounded-lg border border-[var(--pm-red)] text-[var(--pm-red)] text-xs font-semibold">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($materials->hasPages())
                <div class="px-5 py-4 border-t border-[var(--pm-border)]">{{ $materials->links() }}</div>
            @endif
        @endif
    </div>
</div>
@endsection
