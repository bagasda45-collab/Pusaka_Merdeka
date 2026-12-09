<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ClassController extends Controller
{
    public function index(Request $request): View
    {
        if ($request->user()->hasRole(Role::GURU)) {
            $classes = $request->user()
                ->teachingClasses()
                ->withCount('students')
                ->orderBy('grade_level')
                ->orderBy('name')
                ->get();

            return view('guru.classes.index', compact('classes'));
        }

        $query = SchoolClass::query()
            ->withCount(['teachers', 'students'])
            ->orderBy('grade_level')
            ->orderBy('name');

        if ($search = trim((string) $request->string('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('grade_level', 'like', "%{$search}%")
                    ->orWhere('academic_year', 'like', "%{$search}%");
            });
        }

        $status = $request->string('status')->toString();
        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        return view('admin.classes.index', [
            'classes' => $query->paginate(15)->withQueryString(),
            'filters' => ['q' => $search, 'status' => $status],
        ]);
    }

    public function create(): View
    {
        return view('admin.classes.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'grade_level' => ['required', 'string', 'max:20'],
            'academic_year' => ['required', 'string', 'max:20'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $schoolClass = SchoolClass::create([
            'name' => $validated['name'],
            'grade_level' => $validated['grade_level'],
            'academic_year' => $validated['academic_year'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.classes.show', $schoolClass)->with('success', 'Kelas baru berhasil dibuat.');
    }

    public function show(Request $request, int $id): View
    {
        $schoolClass = SchoolClass::findOrFail($id);

        if ($request->user()->hasRole(Role::GURU)) {
            $isAssigned = $request->user()->teachingClasses()->where('classes.id', $schoolClass->id)->exists();
            abort_unless($isAssigned, 403, 'Anda tidak ditugaskan pada kelas ini.');
            $schoolClass->load(['students' => fn ($q) => $q->orderBy('name')]);

            return view('guru.classes.show', compact('schoolClass'));
        }

        $schoolClass->load([
            'teachers' => fn ($q) => $q->orderBy('name'),
            'students' => fn ($q) => $q->orderBy('name'),
        ]);

        return view('admin.classes.show', [
            'schoolClass' => $schoolClass,
            'availableTeachers' => User::where('is_active', true)
                ->whereHas('role', fn ($q) => $q->where('name', Role::GURU))
                ->whereNotIn('id', $schoolClass->teachers->pluck('id'))
                ->orderBy('name')->get(),
            'availableStudents' => User::where('is_active', true)
                ->whereHas('role', fn ($q) => $q->where('name', Role::MURID))
                ->whereNotIn('id', $schoolClass->students->pluck('id'))
                ->orderBy('name')->get(),
            'otherClasses' => SchoolClass::where('id', '!=', $schoolClass->id)
                ->where('is_active', true)->orderBy('grade_level')->orderBy('name')->get(),
        ]);
    }

    public function edit(int $id): View
    {
        $schoolClass = SchoolClass::findOrFail($id);

        return view('admin.classes.edit', ['schoolClass' => $schoolClass]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $schoolClass = SchoolClass::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'grade_level' => ['required', 'string', 'max:20'],
            'academic_year' => ['required', 'string', 'max:20'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $schoolClass->update([
            'name' => $validated['name'],
            'grade_level' => $validated['grade_level'],
            'academic_year' => $validated['academic_year'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.classes.show', $schoolClass)->with('success', 'Informasi kelas berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $schoolClass = SchoolClass::findOrFail($id);
        $name = $schoolClass->name;
        $schoolClass->delete();

        return redirect()->route('admin.classes.index')->with('success', "Kelas {$name} berhasil dihapus.");
    }

    public function assignTeacher(Request $request, int $id): RedirectResponse
    {
        $schoolClass = SchoolClass::findOrFail($id);
        $validated = $request->validate(['user_id' => ['required', 'exists:users,id']]);
        $teacher = User::with('role')->findOrFail($validated['user_id']);
        if (! $teacher->hasRole(Role::GURU)) {
            return back()->withErrors(['user_id' => 'Pengguna yang dipilih bukan Guru.']);
        }
        $schoolClass->teachers()->syncWithoutDetaching([$teacher->id]);

        return back()->with('success', "{$teacher->name} ditambahkan sebagai guru di kelas {$schoolClass->name}.");
    }

    public function removeTeacher(int $classId, int $userId): RedirectResponse
    {
        $schoolClass = SchoolClass::findOrFail($classId);
        $user = User::findOrFail($userId);
        $schoolClass->teachers()->detach($user->id);

        return back()->with('success', "{$user->name} dihapus dari pengajar kelas {$schoolClass->name}.");
    }

    public function assignStudent(Request $request, int $id): RedirectResponse
    {
        $schoolClass = SchoolClass::findOrFail($id);
        $validated = $request->validate(['user_id' => ['required', 'exists:users,id']]);
        $student = User::with('role')->findOrFail($validated['user_id']);
        if (! $student->hasRole(Role::MURID)) {
            return back()->withErrors(['user_id' => 'Pengguna yang dipilih bukan Murid.']);
        }
        $schoolClass->students()->syncWithoutDetaching([$student->id]);

        return back()->with('success', "{$student->name} ditambahkan ke kelas {$schoolClass->name}.");
    }

    public function removeStudent(int $classId, int $userId): RedirectResponse
    {
        $schoolClass = SchoolClass::findOrFail($classId);
        $user = User::findOrFail($userId);
        $schoolClass->students()->detach($user->id);

        return back()->with('success', "{$user->name} dikeluarkan dari kelas {$schoolClass->name}.");
    }

    public function moveStudent(Request $request, int $classId, int $userId): RedirectResponse
    {
        $schoolClass = SchoolClass::findOrFail($classId);
        $user = User::findOrFail($userId);

        $validated = $request->validate([
            'target_class_id' => ['required', 'exists:classes,id', Rule::notIn([$schoolClass->id])],
        ]);

        $targetClass = SchoolClass::findOrFail($validated['target_class_id']);
        DB::transaction(function () use ($schoolClass, $targetClass, $user) {
            $schoolClass->students()->detach($user->id);
            $targetClass->students()->syncWithoutDetaching([$user->id]);
        });

        return back()->with('success', "{$user->name} berhasil dipindahkan ke kelas {$targetClass->name}.");
    }
}
