<div class="confirm-container">
    <h1>ご注文内容の確認</h1>

    <div class="confirm-box">
        <p><strong>受取日:</strong> {{ $data['pickup_date'] ?? '' }}</p>
        <p><strong>パン:</strong> {{ $data['item'] ?? '' }}</p>
        <p><strong>価格:</strong> {{ $data['price'] ?? '' }}円</p>
    </div>

    <form method="POST" action="{{ route('order.complete') }}">
        @csrf
        <button type="submit" class="order-confirm-btn">
            注文を確定する
        </button>
    </form>

    <a href="{{ route('home') }}">ホームへ戻る</a>
</div>
