<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'angkatan' => Kelas::count(),
            'siswa' => Siswa::count(),
            'guru' => User::where('role', Role::GURU)->count(),
            'orang_tua' => User::where('role', Role::ORANG_TUA)->count(),
        ];

        $kelasList = Kelas::withCount('siswas')
            ->orderByDesc('tahun_angkatan')
            ->get();

        return view('admin.dashboard', compact('stats', 'kelasList'));
    }
}
