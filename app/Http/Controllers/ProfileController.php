<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        $user = $request->user()->load('tutorCourses.course');

        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        // Email dan NIM tidak bisa diubah karena menjadi identitas mahasiswa
        $request->user()->update($request->validate([
            'name' => ['required', 'string', 'max:100'],
            'study_program' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'regex:/^08[0-9]{8,12}$/'],
            'bio' => ['nullable', 'string', 'max:500'],
        ]));

        return back()->with('success', 'Profil diperbarui.');
    }

    public function password(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ]);

        $request->user()->update(['password' => $data['password']]);

        return back()->with('success', 'Kata sandi diganti.');
    }
}
