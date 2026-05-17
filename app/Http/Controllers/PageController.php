<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PageController extends Controller
{
    public function splash()
    {
        return view('pages.splash');
    }

    public function login()
    {
        return view('auth.login');
    }

    public function register()
    {
        return view('auth.register');
    }

    public function beranda()
    {
        return view('pages.beranda');
    }

    public function tcDrop()
    {
        return view('pages.tc_drop');
    }

    public function pengiriman()
    {
        return view('pages.pengiriman');
    }

    public function rewards()
    {
        return view('pages.rewards');
    }

    public function riwayat()
    {
        return view('pages.riwayat');
    }

    public function chat()
    {
        return view('pages.chat');
    }

    public function edukasi()
    {
        return view('pages.edukasi');
    }

    public function profil()
    {
        return view('pages.profil');
    }

    public function konfirmasi()
    {
        return view('pages.konfirmasi');
    }

    public function ringkasan()
    {
        return view('pages.ringkasan');
    }

    public function sukses()
    {
        return view('pages.sukses');
    }
    public function settings()
    {
        return view('pages.settings');
    }

    public function signout()
    {
        Auth::logout();
        return redirect()->route('splash');
    }
}
