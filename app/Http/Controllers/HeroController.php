<?php

namespace App\Http\Controllers;

use App\Models\Hero;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class HeroController extends Controller
{
    public function index()
    {
        $data = Hero::getDataHero();
        if ($data['success'] == true) {
            $collection = collect($data['data']);
            return view('hero-ml', ['data' => $collection]);
        }
        else {
            return $data;
            return view('hero-ml',['message'=>$data['message']]);
        }
    }
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');
        if ($credentials['email'] == 'admin@admin.com' && $credentials['password'] == '123') {
            Session::put('is_admin', 'is_admin');
            return redirect()->route('hero-ml'); 
        } else {
            return back()->withErrors(['email' => 'Email atau password salah.']);
        }
    }
    public function logout(Request $request){
        $request->session()->flush();
    
        return redirect('/');
    }
}
