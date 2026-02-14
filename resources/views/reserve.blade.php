<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>注文・予約 - Mugiya</title>
    <link rel="stylesheet" href="{{ asset('css/order.css') }}">
    <script src="{{ asset('js/order.js') }}" defer></script>
</head>
<body>

<nav class="navbar">
    <div class="logo">Mugiya</div>
    <div class="nav-links">
        <a href="{{ url('/') }}">ホーム</a>
        <a href="#order" class="nav-order-btn">注文・予約</a>
    </div>
</nav>

<section class="order-section">
    <h1>パンのご注文・取り置き</h1>

    <form class="order-form" method="post" action="{{ route('order.confirm') }}">
        @csrf

        <!-- 名前 -->
        <label for="customer_name">お名前</label>
        <input type="text" id="customer_name" name="customer_name" placeholder="例）山田 花子" required>

        <!-- 電話番号 -->
        <label for="customer_tel">電話番号</label>
        <input type="tel" id="customer_tel" name="customer_tel" placeholder="09012345678" required>

        <!-- メールアドレス -->
        <label for="customer_email">メールアドレス</label>
        <input type="email" id="customer_email" name="customer_email" placeholder="example@example.com" required>

        <!-- 受取方法 -->
        <label>受取方法</label>
        <div class="pickup-container">
            <div class="pickup-option" data-pickup="店頭受取">店頭受取</div>
            <div class="pickup-option" data-pickup="予約取り置き">予約取り置き</div>
        </div>
        <input type="hidden" name="pickup_type" id="pickup-input" required>

        <!-- 受取日 -->
        <label for="pickup_date">受取日</label>
        <input type="date" id="pickup_date" name="pickup_date" required>

        <!-- パン選択 -->
        <label>パンを選択</label>
        <div class="item-container" id="item-container">
            <div class="item-option" data-item="食パン" data-price="400">
                食パン　400円
            </div>
            <div class="item-option" data-item="カンパーニュ" data-price="600">
                カンパーニュ　600円
            </div>
            <div class="item-option" data-item="バゲット" data-price="350">
                バゲット　350円
            </div>
        </div>

        <!-- 同意 -->
        <label class="agree-label">
            <input type="checkbox" name="agree" required>
            注意事項に同意する
        </label>

        <!-- hidden -->
        <input type="hidden" name="item" id="item-input">
        <input type="hidden" name="price" id="price-input">

        <button type="submit">確認へ進む</button>
    </form>
</section>

</body>
</html>
