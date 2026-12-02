<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreGuruRequest;
use App\Http\Requests\UpdateGuruRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class GuruController extends Controller
{
    public function create(): View
    {
        return view('admin.guru.create');
    }

    public function store(StoreGuruRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $guru = new User([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => Role::GURU,
        ]);
        $guru->email_verified_at = now();
        $guru->save();

        return redirect()
            ->route('admin.kelas.index')
            ->with('success', 'Akun guru berhasil ditambahkan.');
    }

    public function edit(User $guru): View
    {
        $this->pastikanGuru($guru);

        return view('admin.guru.edit', compact('guru'));
    }

    public function update(UpdateGuruRequest $request, User $guru): RedirectResponse
    {
        $this->pastikanGuru($guru);

        $data = $request->validated();
        $payload = [
            'name' => $data['name'],
            'email' => $data['email'],
        ];

        if (! empty($data['password'])) {
            $payload['password'] = $data['password'];
        }

        $guru->update($payload);

        return redirect()
            ->route('admin.kelas.index')
            ->with('success', 'Akun guru berhasil diperbarui.');
    }

    public function destroy(User $guru): RedirectResponse
    {
        $this->pastikanGuru($guru);

        $nama = $guru->name;
        $guru->delete();

        return redirect()
            ->route('admin.kelas.index')
            ->with('success', "Akun guru {$nama} berhasil dihapus. Relasi wali kelas/pengajar terkait otomatis dikosongkan.");
    }

    private function pastikanGuru(User $user): void
    {
        abort_unless($user->isGuru(), 404);
    }
}
