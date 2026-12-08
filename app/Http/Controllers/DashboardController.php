<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\Role;
use App\Models\SchoolClass;
use App\Models\User;
use App\Services\GamificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function admin(): View
    {
        return view('dashboards.admin', [
            'totalUsers' => User::count(),
            'totalTeachers' => User::whereHas('role', fn ($q) => $q->where('name', Role::GURU))->count(),
            'totalStudents' => User::whereHas('role', fn ($q) => $q->where('name', Role::MURID))->count(),
            'totalClasses' => SchoolClass::count(),
            'totalMaterials' => Material::count(),
        ]);
    }

    public function guru(Request $request): View
    {
        $classes = $request->user()->teachingClasses()->withCount('students')->get();
        $myMaterialsCount = Material::where('created_by', $request->user()->id)->count();

        return view('dashboards.guru', [
            'classes' => $classes,
            'totalStudents' => $classes->sum('students_count'),
            'myMaterialsCount' => $myMaterialsCount,
        ]);
    }

    public function murid(Request $request, GamificationService $gamification): View
    {
        $classes = $request->user()->classes()->get();
        $publishedMaterialsCount = Material::where('is_published', true)
            ->whereHas('chapter', fn ($q) => $q->where('is_published', true))
            ->count();
        $completedMaterialsCount = DB::table('material_progress')->where('user_id', $request->user()->id)->count();
        $gamificationSummary = $gamification->getStudentSummary($request->user());
        $earnedBadgesCount = $request->user()->badges()->count();

        return view('dashboards.murid', [
            'classes' => $classes,
            'publishedMaterialsCount' => $publishedMaterialsCount,
            'completedMaterialsCount' => $completedMaterialsCount,
            'gamification' => $gamificationSummary,
            'earnedBadgesCount' => $earnedBadgesCount,
        ]);
    }
}
