@extends('layouts.app')

@section('title', 'Audit Log Sistem - Pusaka Merdeka')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-6">
    <div>
        <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Audit Log Sistem</h1>
        <p class="text-sm text-[var(--pm-muted)] mt-1">Catatan kronologis aktivitas autentikasi, perubahan konfigurasi, pengumuman, dan ekspor laporan.</p>
    </div>

    <form method="GET" action="{{ route('admin.audit-logs.index') }}" class="p-4 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] flex flex-col sm:flex-row gap-3">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama pengguna, email, atau deskripsi..." class="pm-focus flex-1 min-h-[42px] px-3 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm">
        <select name="action" class="pm-focus min-h-[42px] px-3 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm">
            <option value="">Semua Aksi</option>
            @foreach ($availableActions as $act)
                <option value="{{ $act }}" @selected($actionFilter === $act)>{{ $act }}</option>
            @endforeach
        </select>
        <button type="submit" class="pm-focus min-h-[42px] px-5 rounded-lg bg-[var(--pm-maroon)] text-white text-xs font-semibold">Filter</button>
    </form>

    <div class="rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-[var(--pm-border)] bg-[var(--pm-surface-alt)] text-xs uppercase text-[var(--pm-muted)]">
                    <tr>
                        <th class="px-4 py-3">Waktu</th>
                        <th class="px-4 py-3">Pengguna</th>
                        <th class="px-4 py-3">Aksi</th>
                        <th class="px-4 py-3">Deskripsi</th>
                        <th class="px-4 py-3">IP</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[var(--pm-border)]">
                    @forelse ($logs as $log)
                        <tr>
                            <td class="px-4 py-3 text-xs text-[var(--pm-muted)] whitespace-nowrap pm-tabular">{{ $log->created_at?->format('d M Y H:i:s') }}</td>
                            <td class="px-4 py-3 font-semibold whitespace-nowrap">
                                {{ $log->user?->name ?? 'Sistem' }}
                                @if ($log->user?->role)
                                    <span class="block text-[11px] font-normal text-[var(--pm-muted)]">{{ $log->user->role->label }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-0.5 rounded bg-[var(--pm-surface-alt)] border border-[var(--pm-border)] text-xs font-mono">{{ $log->action }}</span>
                            </td>
                            <td class="px-4 py-3 text-xs">{{ $log->description }}</td>
                            <td class="px-4 py-3 text-xs text-[var(--pm-muted)] font-mono">{{ $log->ip_address ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-[var(--pm-muted)]">Belum ada aktivitas audit yang tercatat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($logs->hasPages())
            <div class="p-4 border-t border-[var(--pm-border)]">
                {{ $logs->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
