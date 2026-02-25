<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class PersonelController extends Controller
{
    public function index()
    {
        // hanya tampilkan admin & super admin
        $personel = User::whereIn('role', ['admin','super_admin'])
            ->orderBy('created_at','desc')
            ->get();

        return view('super_admin.personel.index', compact('personel'));
    }

    public function store(Request $request)
    {
        $validated = $request->validateWithBag('createAdmin', [
            'name'    => ['required','string','max:120'],
            'pangkat' => ['nullable','string','max:50'],

            // ✅ NRP hanya angka (kalau diisi)
            'nrp'     => ['nullable', 'regex:/^\d+$/', 'max:50'],

            // ✅ Email wajib format benar & berakhiran .com
            'email'   => [
                'required',
                'email',
                'max:190',
                'ends_with:.com',
                'regex:/^[^\s@]+@[^\s@]+\.[^\s@]+$/',
                'unique:users,email'
            ],

            'role'    => ['required', Rule::in(['admin','super_admin'])],
            'password'=> ['required','string','min:8','confirmed'],
        ], [
            'nrp.regex'          => 'NRP wajib angka saja (tanpa huruf/spasi). Contoh: 12345678.',
            'email.unique'       => 'Email sudah terdaftar. Silakan gunakan email lain.',
            'email.ends_with'    => 'Email harus berakhiran .com (contoh: nama@domain.com).',
            'email.regex'        => 'Format email tidak valid. Contoh yang benar: nama@domain.com.',
            'password.confirmed' => 'Konfirmasi password tidak sama. Silakan cek ulang.',
            'password.min'       => 'Password minimal 8 karakter.',
        ]);

        User::create([
            'name'     => $validated['name'],
            'pangkat'  => $validated['pangkat'] ?? null,
            'nrp'      => $validated['nrp'] ?? null,
            'email'    => $validated['email'],
            'role'     => $validated['role'],
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success','Akun berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        if(!in_array($user->role, ['admin','super_admin'])){
            return back()->with('error','Data tidak valid.');
        }

        return view('super_admin.personel.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        if (!in_array($user->role, ['admin', 'super_admin'], true)) {
            return back()->with('error', 'Data tidak valid.');
        }

        $editingSelf = ($user->id === auth()->id());

        $rules = [
            'email'    => [
                'required',
                'email',
                'max:190',
                'ends_with:.com',
                'regex:/^[^\s@]+@[^\s@]+\.[^\s@]+$/',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'pangkat'  => ['nullable', 'string', 'max:50'],

            // ✅ NRP hanya angka (kalau diisi)
            'nrp'      => ['nullable', 'regex:/^\d+$/', 'max:50'],

            'role'     => ['required', Rule::in(['admin', 'super_admin'])],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ];

        if (!$editingSelf) {
            $rules['name'] = ['required', 'string', 'max:120'];
        }

        $validated = $request->validate($rules, [
            'nrp.regex'          => 'NRP wajib angka saja (tanpa huruf/spasi). Contoh: 12345678.',
            'email.unique'       => 'Email sudah terdaftar. Silakan gunakan email lain.',
            'email.ends_with'    => 'Email harus berakhiran .com (contoh: nama@domain.com).',
            'email.regex'        => 'Format email tidak valid. Contoh yang benar: nama@domain.com.',
            'password.confirmed' => 'Konfirmasi password tidak sama. Silakan cek ulang.',
            'password.min'       => 'Password minimal 8 karakter.',
        ]);

        $data = [
            'email'   => $validated['email'],
            'pangkat' => $validated['pangkat'] ?? null,
            'nrp'     => $validated['nrp'] ?? null,
        ];

        if (!$editingSelf && isset($validated['name'])) {
            $data['name'] = $validated['name'];
        }

        // kunci role kalau edit akun sendiri
        $data['role'] = $editingSelf ? $user->role : $validated['role'];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return redirect()
            ->route('super.admin.personel.index')
            ->with('success', 'Data akun berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return back()->with('success','Akun berhasil dihapus.');
    }
}