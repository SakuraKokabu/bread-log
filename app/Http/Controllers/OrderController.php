<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function showForm()
    {
        return view('reserve.confirm'); // confirm.blade.php を表示
    }

    // 注文内容送信
    public function store(Request $request)
    {
        $data = $request->all();

        session(['order_data' => $data]);

        return redirect()->route('order.confirm');
    }

    // 注文確認画面
    public function confirm(Request $request)
    {
        $data = session('order_data', []);
        return view('order.confirm', compact('data'));
    }

    // 注文完了
    public function complete()
    {
        session()->forget('order_data');
        return view('order.complete');
    }
}
