<?php

namespace App\Http\Controllers;

use App\Models\Hero;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use RealRashid\SweetAlert\Facades\Alert;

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
    public function update(Request $request){
        $data = [
            'id_user' => $request->id_user,
            'email' => $request->email,
            'username'=>$request->username,
            'password'=>$request->password,
        ];

        $dataJson = json_encode($data);

        try {
            $client = new Client();

            $response = $client->put('https://928e-182-4-100-189.ngrok-free.app/auth/user', [
                'headers' => [
                    'Content-Type' => 'application/json',
                ],
                'body' => $dataJson,
            ]);

            $statusCode = $response->getStatusCode();

            if ($statusCode == 200) {
                $data = json_decode($response->getBody(), true);
                $success = $data['success'];
                $message = $data['message'];

                if ($success) {
                    Alert::success('Sukses', $message);
                
                } else {
                    if ($message == "Kendaraan sudah pernah ditambahkan") {
                        Alert::warning('Perhatian', $message);
                    } else {
                        Alert::error('Gagal', $message);
                    }
                }
            } else {
                Alert::error('Gagal', 'Terjadi kesalahan saat mengirim data ke API');
                
            }
        } catch (\Exception $e) {
            Alert::error('Error', $e->getMessage());
        }

        return redirect()->route('hero-ml');
    }
    
    public function dashboard(){
        $data=Hero::getDataHero();
        $success=$data['success'];
        $count=$success ? count($data['data']) : 0;
        return view('dashboard',compact('count'));
    }
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');
        if ($credentials['email'] == 'admin@admin.com' && $credentials['password'] == 'adminsiapacoba') {
            Session::put('is_admin', 'is_admin');
            return redirect()->route('hero-ml'); 
        } else {
            return back()->withErrors(['email' => 'Email atau password salah.']);
        }
    }
    public function destroy($id)
    {
        $data = [
            'id_user' => $id,
        ];

        $dataJson = json_encode($data);
        try {
            $client = new Client();

            $response = $client->delete("https://928e-182-4-100-189.ngrok-free.app/auth/user", [
                'headers' => [
                    'Content-Type' => 'application/json',
                ],
                'body' => $dataJson,
            ]);

            $statusCode = $response->getStatusCode();

            if ($statusCode == 200) {
                $data = json_decode($response->getBody(), true);
                $success = $data['success'];
                $message = $data['message'];

                if ($success) {
                    Alert::success('Sukses', $message);
                
                } else {
                    if ($message == "Kendaraan sudah pernah ditambahkan") {
                        Alert::warning('Perhatian', $message);
                    } else {
                        Alert::error('Gagal', $message);
                    }
                }
            } else {
                Alert::error('Gagal', 'Terjadi kesalahan saat mengirim data ke API');
                
            }
        } catch (\Exception $e) {
            Alert::error('Error', $e->getMessage());
        }

        return redirect()->route('hero-ml');
    
    }
    public function logout(Request $request){
        $request->session()->flush();
    
        return redirect('/');
    }
}
