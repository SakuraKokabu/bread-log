<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReserveController extends Controller
{
    // 日付・商品選択フォーム
    public function showForm()
    {
        return view('reserve');
    }

    // 個人情報入力フォーム表示
    public function showPersonalForm()
    {
        return view('reserve.personal');
    }

    // 個人情報フォーム送信 → 確認画面
    public function storePersonalForm(Request $request)
    {
        // バリデーション
        $request->validate([
            'date'    => 'required|date',
            'product' => 'required|string',
            'price'   => 'required|integer',
        ]);

        $data = $request->only([
            'date',
            'product',
            'price',
        ]);

        // セッションに保存
        session(['reservation_data' => $data]);

        // 確認画面へ
        return view('reserve.confirm', compact('data'));
    }

    // 予約確定処理
    public function completeReservation(Request $request)
    {
        $data = session('reservation_data');

        if (!$data) {
            return redirect()->route('reserve.form');
        }

        // ここでDB保存やメール送信など
        // Reservation::create($data);

        // セッション削除
        session()->forget('reservation_data');

        return view('reserve.complete');
    }
}
