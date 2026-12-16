<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GreetingController extends Controller
{
    /**
     * 入力フォームを表示する（GET /greeting）
     */
    public function showForm()
    {
        return view('greeting.form');
    }

    /**
     * 名前を受け取って挨拶を表示する（POST /greeting）
     */
    public function greet(Request $request)
    {
        // ① リクエストから名前を取得
        $name = $request->input('name');
         $hour = now()->hour;

    if ($hour < 12) {
        $greeting = 'おはようございます';
    } elseif ($hour < 18) {
        $greeting = 'こんにちは';
    } else {
        $greeting = 'こんばんは';
    }

    return view('greeting.result', [
        'name' => $name,
        'greeting' => $greeting
    ]);
}


         // 名前が空の場合はデフォルト値を使用
    if (empty($name)) {
        $name = 'ゲスト';
    }

        // ② ビューにデータを渡して表示
        return view('greeting.result', ['name' => $name]);
    }
}

