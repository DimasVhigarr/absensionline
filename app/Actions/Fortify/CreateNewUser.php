<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Illuminate\Validation\Rule;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            // Validasi NIK: wajib, string, harus 16 karakter, dan unik di tabel users
            'nik' => ['required', 'string', 'size:16', Rule::unique(User::class)],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique(User::class),
            ],
            // Jika password dibuat oleh admin, bisa jadi tidak perlu konfirmasi
            'password' => $this->passwordRules(),
            'jabatan' => ['nullable', 'string', 'max:255'],
            'role' => ['required', 'string', Rule::in([User::ROLE_ADMIN, User::ROLE_EMPLOYEE])],
            'jadwal_kerja_mulai' => ['nullable', 'date_format:H:i'],
            'jadwal_kerja_selesai' => ['nullable', 'date_format:H:i'],
        ])->validate();

        return User::create([
            'name' => $input['name'],
            'nik' => $input['nik'], // Ganti nip menjadi nik
            'email' => $input['email'],
            'password' => Hash::make($input['password']),
            'jabatan' => $input['jabatan'],
            'role' => $input['role'],
            'jadwal_kerja_mulai' => $input['jadwal_kerja_mulai'],
            'jadwal_kerja_selesai' => $input['jadwal_kerja_selesai'],
        ]);
    }
}
