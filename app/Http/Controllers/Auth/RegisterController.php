<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function create()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $request->merge(['email' => strtolower(trim((string) $request->email))]);
        $domain = config('tutorsebaya.email_domain');

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'ends_with:@'.$domain, 'unique:users,email'],
            'nim' => ['required', 'digits_between:8,15', 'unique:users,nim'],
            'study_program' => ['required', 'string', 'max:100'],
            'batch_year' => ['required', 'integer', 'between:2018,'.date('Y')],
            'phone' => ['required', 'regex:/^08[0-9]{8,12}$/'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ], [
            'email.ends_with' => "Gunakan email kampus yang berakhiran @$domain.",
        ]);

        // Semua pendaftar otomatis berperan mahasiswa (default di database)
        $user = User::create($data);

        event(new Registered($user)); // mengirim email verifikasi
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('verification.notice');
    }
}
