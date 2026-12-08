@extends('layouts.app')

@section('title', 'Pengaturan Website - Pusaka Merdeka')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 py-8 space-y-6">
    <div>
        <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Pengaturan Platform</h1>
        <p class="text-sm text-[var(--pm-muted)] mt-1">Kelola identitas website, informasi sekolah, tahun ajaran, dan konfigurasi keamanan dasar.</p>
    </div>

    @if (session('success'))
        <div role="status" class="p-4 rounded-xl border border-[var(--pm-success)] bg-[var(--pm-success-soft)] text-sm font-medium text-[var(--pm-success)]">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('admin.settings.update') }}" class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-5">
        @csrf
        @method('PATCH')

        @foreach ($settings as $setting)
            <div>
                <label for="setting_{{ $setting->key }}" class="block text-xs font-semibold mb-1">
                    {{ $setting->label }}
                    <span class="text-[11px] font-normal text-[var(--pm-muted)]">({{ $setting->group }})</span>
                </label>
                @if ($setting->key === 'allow_self_registration')
                    <select id="setting_{{ $setting->key }}" name="settings[{{ $setting->key }}]" class="pm-focus w-full min-h-[42px] px-3 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm">
                        <option value="0" @selected($setting->value === '0')>Nonaktif (Akun dibuat oleh Admin)</option>
                        <option value="1" @selected($setting->value === '1')>Aktif</option>
                    </select>
                @else
                    <input id="setting_{{ $setting->key }}" name="settings[{{ $setting->key }}]" type="text" value="{{ $setting->value }}" class="pm-focus w-full min-h-[42px] px-3 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm">
                @endif
            </div>
        @endforeach

        <div class="pt-2">
            <button type="submit" class="pm-focus min-h-[42px] px-5 rounded-lg bg-[var(--pm-maroon)] hover:bg-[var(--pm-maroon-hover)] text-white text-xs font-semibold">Simpan Pengaturan</button>
        </div>
    </form>
</div>
@endsection
