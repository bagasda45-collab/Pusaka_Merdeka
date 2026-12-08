@extends('layouts.app')

@section('title', 'Edit Materi - Pusaka Merdeka')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 py-8 space-y-6">
    <div class="flex items-center justify-between gap-4">
        <h1 class="text-2xl font-bold tracking-tight">Edit Materi: {{ $material->title }}</h1>
        <a href="{{ route('admin.materials.index') }}" class="pm-focus min-h-[44px] px-4 rounded-lg border border-[var(--pm-border)] text-sm font-semibold inline-flex items-center">Kembali</a>
    </div>

    @if (session('success'))
        <div role="status" class="p-4 rounded-xl border border-[var(--pm-success)] bg-[var(--pm-success-soft)] text-sm font-medium text-[var(--pm-success)]">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div role="alert" class="p-4 rounded-xl border border-[var(--pm-red)] bg-red-50 dark:bg-red-950/30 text-sm text-[var(--pm-red)] space-y-1">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('admin.materials.update', $material) }}" enctype="multipart/form-data" class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-5">
        @csrf
        @method('PUT')
        @include('partials.material-form-fields', ['material' => $material])
        <button type="submit" class="pm-focus min-h-[44px] px-5 rounded-lg bg-[var(--pm-maroon)] hover:bg-[var(--pm-maroon-hover)] text-white text-sm font-semibold">Simpan Perubahan</button>
    </form>

    @if ($material->attachments->isNotEmpty())
        <section class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-3">
            <h2 class="text-base font-bold">Lampiran Terunggah ({{ $material->attachments->count() }})</h2>
            <ul class="divide-y divide-[var(--pm-border)]">
                @foreach ($material->attachments as $attachment)
                    <li class="py-3 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3 min-w-0">
                            @if ($attachment->file_type === 'image')
                                <img src="{{ route('media.attachments.show', $attachment) }}" alt="{{ $attachment->file_name }}" class="w-14 h-14 rounded-lg object-cover border border-[var(--pm-border)] shrink-0" />
                            @endif
                            <div class="min-w-0">
                                <a href="{{ route('media.attachments.show', $attachment) }}" target="_blank" class="pm-focus text-sm font-semibold text-[var(--pm-sky)] hover:underline truncate block">{{ $attachment->file_name }}</a>
                                <p class="text-xs text-[var(--pm-muted)] uppercase">{{ $attachment->file_type }}</p>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('admin.materials.attachments.destroy', [$material, $attachment]) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="pm-focus min-h-[36px] px-3 rounded-lg border border-[var(--pm-red)] text-[var(--pm-red)] text-xs font-semibold">Hapus</button>
                        </form>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif
</div>
@endsection
