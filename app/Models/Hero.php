<?php

namespace App\Models;

use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Http\Client\RequestException;

class Hero extends Model
{
    use HasFactory;

    public static function getDataHero()
    {
        try {
            $response = Http::get('https://928e-182-4-100-189.ngrok-free.app/auth/user');

            $data = $response->json();
            if ($response->successful()) {
                $data = $response->json();
                return $data;
            } else {
                return ['success' => false, 'message' => 'Server tidak merespons'];
            }
        } catch (RequestException $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Terjadi kesalahan saat menghubungi server. code : ERR01'];
        }
    }
}