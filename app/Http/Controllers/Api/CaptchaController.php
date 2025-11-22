<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;

class CaptchaController extends Controller
{
    public function generate()
    {
        $a = rand(1, 9);
        $b = rand(1, 9);
        $key = (string) Str::uuid();

        // store expected answer for short time
        Cache::put('captcha_'.$key, $a + $b, now()->addMinutes(5));

        return response()->json([
            'captcha_key' => $key,
            'question' => "{$a} + {$b} = ?",
            'ttl' => 300
        ]);
    }
}
