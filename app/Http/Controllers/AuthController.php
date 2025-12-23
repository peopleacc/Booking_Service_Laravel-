<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Pegawai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $email = $request->email;
        $password = $request->password;

        // Check customer first
        $customer = Customer::where('email', $email)->first();
        if ($customer && Hash::check($password, $customer->password_customer)) {
            Session::put('login', true);
            Session::put('user_type', 'customer');
            Session::put('user_id', $customer->id_customer);
            Session::put('user_email', $customer->email);
            Session::put('user_name', $customer->nama_customer);

            return redirect()->route('customer.dashboard');
        }

        // Check pegawai
        $pegawai = Pegawai::where('email', $email)->first();
        if ($pegawai && Hash::check($password, $pegawai->password_pegawai)) {
            Session::put('login', true);
            Session::put('user_type', 'pegawai');
            Session::put('user_id', $pegawai->id_pegawai);
            Session::put('user_email', $pegawai->email);
            Session::put('user_name', $pegawai->nama);

            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['login' => 'Email atau password salah!']);
    }

    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|unique:customers,email|regex:/^[a-zA-Z0-9._%+-]+@gmail\.com$/',
            'password' => 'required|min:8|regex:/[A-Z]/|regex:/[0-9]/',
            'password_confirmation' => 'required|same:password',
        ], [
            'email.regex' => 'Email harus menggunakan domain @gmail.com',
            'password.regex' => 'Password harus mengandung minimal satu huruf besar dan satu angka',
            'password_confirmation.same' => 'Password tidak cocok',
        ]);

        Customer::create([
            'nama_customer' => $request->nama,
            'email' => $request->email,
            'password_customer' => Hash::make($request->password),
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');
    }

    public function logout()
    {
        Session::flush();
        return redirect()->route('login');
    }
}
