<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    <!-- Daftar Pertanyaan & Tambah Soal -->
    <div class="lg:col-span-7 space-y-6">
        <section class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-4">
            <h2 class="text-lg font-bold">Daftar Pertanyaan ({{ $quiz->questions->count() }})</h2>
            @if ($quiz->questions->isEmpty())
                <p class="text-sm text-[var(--pm-muted)]">Belum ada pertanyaan di kuis ini. Tambahkan pertanyaan menggunakan formulir di bawah.</p>
            @else
                <ol class="space-y-4">
                    @foreach ($quiz->questions as $index => $question)
                        <li class="p-4 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface-alt)] space-y-2.5">
                            <div class="flex items-start justify-between gap-3">
                                <div class="space-y-1">
                                    <span class="text-xs font-semibold text-[var(--pm-sky)] uppercase">{{ $question->difficulty }}</span>
                                    <p class="font-semibold text-sm">{{ $index + 1 }}. {{ $question->question_text }}</p>
                                </div>
                                <form method="POST" action="{{ route($routePrefix . '.quizzes.questions.destroy', [$quiz, $question]) }}" onsubmit="return confirm('Hapus pertanyaan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="pm-focus min-h-[32px] px-2.5 rounded border border-[var(--pm-red)] text-[var(--pm-red)] text-xs font-semibold">Hapus</button>
                                </form>
                            </div>
                            <ul class="space-y-1 text-xs">
                                @foreach ($question->options as $opt)
                                    <li class="flex items-center gap-2 {{ $opt->is_correct ? 'font-bold text-[var(--pm-success)]' : 'text-[var(--pm-muted)]' }}">
                                        <span>{{ chr(65 + $loop->index) }}.</span>
                                        <span>{{ $opt->option_text }}</span>
                                        @if ($opt->is_correct)
                                            <span>(Benar)</span>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </li>
                    @endforeach
                </ol>
            @endif
        </section>

        <form method="POST" action="{{ route($routePrefix . '.quizzes.questions.store', $quiz) }}" class="p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-4">
            @csrf
            <h2 class="text-lg font-bold">Tambah Pertanyaan Pilihan Ganda</h2>

            <div>
                <label for="question_text" class="block text-sm font-semibold mb-1.5">Pertanyaan</label>
                <textarea id="question_text" name="question_text" rows="3" required placeholder="Tuliskan pertanyaan..." class="pm-focus w-full p-3.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm"></textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="category" class="block text-sm font-semibold mb-1.5">Kategori</label>
                    <input id="category" name="category" type="text" value="Pendidikan Pancasila" class="pm-focus w-full min-h-[44px] px-3.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm" />
                </div>
                <div>
                    <label for="difficulty" class="block text-sm font-semibold mb-1.5">Tingkat Kesulitan</label>
                    <select id="difficulty" name="difficulty" class="pm-focus w-full min-h-[44px] px-3.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm">
                        <option value="mudah">Mudah</option>
                        <option value="sedang" selected>Sedang</option>
                        <option value="sulit">Sulit</option>
                    </select>
                </div>
            </div>

            <div class="space-y-2.5">
                <p class="text-sm font-semibold">Pilihan Jawaban (Pilih satu yang benar)</p>
                @for ($i = 0; $i < 4; $i++)
                    <div class="flex items-center gap-2.5">
                        <input type="radio" name="correct_option" value="{{ $i }}" id="correct_{{ $i }}" @checked($i === 0) class="pm-focus w-4 h-4 accent-[var(--pm-maroon)]" aria-label="Tandai pilihan {{ chr(65 + $i) }} sebagai jawaban benar" />
                        <input type="text" name="options[]" required placeholder="Pilihan {{ chr(65 + $i) }}" class="pm-focus flex-1 min-h-[40px] px-3 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm" />
                    </div>
                @endfor
            </div>

            <div>
                <label for="explanation" class="block text-sm font-semibold mb-1.5">Pembahasan (Opsional)</label>
                <input id="explanation" name="explanation" type="text" placeholder="Penjelasan singkat jawaban benar" class="pm-focus w-full min-h-[44px] px-3.5 rounded-lg border border-[var(--pm-border)] bg-[var(--pm-bg)] text-sm" />
            </div>

            <button type="submit" class="pm-focus min-h-[44px] px-5 rounded-lg bg-[var(--pm-sky)] text-white text-sm font-semibold">Tambah Pertanyaan</button>
        </form>
    </div>

    <!-- Hasil Pengerjaan Murid -->
    <section class="lg:col-span-5 p-6 rounded-xl border border-[var(--pm-border)] bg-[var(--pm-surface)] space-y-4">
        <h2 class="text-lg font-bold">Hasil Pengerjaan Murid ({{ $quiz->attempts->count() }})</h2>
        @if ($quiz->attempts->isEmpty())
            <p class="text-sm text-[var(--pm-muted)]">Belum ada murid yang mengerjakan kuis ini.</p>
        @else
            <ul class="divide-y divide-[var(--pm-border)] pm-tabular">
                @foreach ($quiz->attempts as $attempt)
                    <li class="py-3 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold truncate">{{ $attempt->user?->name }}</p>
                            <p class="text-xs text-[var(--pm-muted)]">Benar {{ $attempt->correct_count }}/{{ $attempt->total_questions }}</p>
                        </div>
                        <span class="text-base font-bold {{ $attempt->score >= $quiz->passing_score ? 'text-[var(--pm-success)]' : 'text-[var(--pm-red)]' }}">
                            {{ $attempt->score }}
                        </span>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
</div>
