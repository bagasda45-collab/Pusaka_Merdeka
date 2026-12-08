@extends('layouts.app')

@section('title', 'Daftar Murid Kelas ' . $schoolClass->name . ' - Pusaka Merdeka')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 py-8 space-y-6">
    <div class="flex items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Kelas {{ $schoolClass->name }}</h1>
            <p class="text-sm text-[var(--pm-muted)] mt-1">Tingkat {{ $schoolClass->grade_level }}, Tahun Ajaran {{ $schoolClass->academic_year }}</p>
        </div>
        <a href="{{ route('guru.classes.index') }}" class="pm-focus min-h-[44px] px-4 rounded-lg border border-[var(--pm-border)] text-sm font-semibold inline-flex items-center">Kembali</a>
    </div>

    <div class="rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] overflow-hidden">
        @if ($schoolClass->students->isEmpty())
            <div class="p-8 text-center">
                <h2 class="text-base font-bold">Belum ada murid di kelas ini</h2>
                <p class="text-sm text-[var(--pm-muted)] mt-1">Administrator belum menambahkan murid ke kelas {{ $schoolClass->name }}.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-[var(--pm-border)] bg-[var(--pm-surface-alt)] text-xs uppercase text-[var(--pm-muted)]">
                        <tr>
                            <th class="px-5 py-3.5">No</th>
                            <th class="px-5 py-3.5">Nama Murid</th>
                            <th class="px-5 py-3.5">Email</th>
                            <th class="px-5 py-3.5">Status Akun</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--pm-border)] pm-tabular">
                        @foreach ($schoolClass->students as $index => $student)
                            <tr>
                                <td class="px-5 py-3.5 font-semibold">{{ $index + 1 }}</td>
                                <td class="px-5 py-3.5 font-semibold">{{ $student->name }}</td>
                                <td class="px-5 py-3.5 text-[var(--pm-muted)]">{{ $student->email }}</td>
                                <td class="px-5 py-3.5">
                                    @if ($student->is_active)
                                        <span class="text-xs font-semibold text-[var(--pm-success)]">Aktif</span>
                                    @else
                                        <span class="text-xs font-semibold text-[var(--pm-red)]">Nonaktif</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
