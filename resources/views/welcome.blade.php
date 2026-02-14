<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>こうぼぱん｜自然酵母と時間のパン</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Zen+Kurenaido&display=swap" rel="stylesheet">
</head>
<body>

    <!-- ナビゲーション -->
    <nav class="navbar">
        <div class="logo">こうぼぱん</div>
        <div class="nav-links">
            <a href="#news">お知らせ</a>
            <a href="#products">こうぼぱんのこだわり</a>
            <a href="#breads">パン</a>
            <a href="#access">アクセス</a>
            <a href="#order" class="nav-order-btn">
                注文・予約
            </a>
        </div>
    </nav>

    <!-- ヒーロー -->
    <section class="hero">
        <h1>こうぼぱん</h1>
        <p>
            自然酵母と石窯と、ちょっとした根気。<br>
            今日も発酵を待っています。
        </p>
        <a class="button hero-button">
            ただいま準備中です
        </a>
    </section>

    <!-- お知らせ -->
    <section id="news" class="section news">
        <h2>お知らせ</h2>
        <ul>
            <li>2026/02/14　サイトを作りはじめました（パンより先）</li>
            <li>2026/02/13　初めての自然酵母、元気そうです</li>
        </ul>
    </section>

    <!-- こだわり -->
    <section id="products" class="section products">
        <h2>こうぼぱんのこだわり</h2>
        <div class="card-container">
            <div class="card">
                ハード系中心<br>
                （噛むほど味）
            </div>
            <div class="card">
                国産小麦<br>
                できるだけ単一原料
            </div>
            <div class="card">
                自然酵母<br>
                イーストは使いません
            </div>
        </div>
    </section>

    <!-- パン一覧 -->
    <section id="breads" class="section breads">
        <h2>パンのご紹介</h2>
        <div class="card-container">
            <div class="card">
                ライ麦×自然酵母<br>
                カンパーニュ<br>
                ¥900
            </div>
            <div class="card">
                自然酵母バゲット<br>
                クープ深め<br>
                ¥800
            </div>
        </div>

        <div class="extras">
            <h3>ちょっとしたオプション</h3>
            <ul>
                <li>スライス対応（¥150）</li>
                <li>焼き色のご相談（¥300）</li>
                <li>取り置き（前日まで）</li>
            </ul>
        </div>
    </section>

    <!-- 注意事項 -->
    <section id="notes" class="section notes">
        <h2>ご注意ください</h2>
        <ul>
            <li>発酵次第で焼けない日があります</li>
            <li>売り切れたら、その日は終了です</li>
            <li>アレルギー対応はできません（正直に）</li>
        </ul>
    </section>

    <!-- 作り手 -->
    <section id="bakers" class="section bakers">
        <h2>パンを焼いている人</h2>
        <div class="card-container">
            <div class="card">
                小甲 サクラ<br>
                失敗ログ多め
            </div>
        </div>
    </section>

    <!-- 素材 -->
    <section id="ingredients" class="section ingredients">
        <h2>使っている素材</h2>
        <div class="card-container">
            <div class="card">国産小麦</div>
            <div class="card">自家培養の天然酵母</div>
            <div class="card">天日塩</div>
        </div>
    </section>

    <!-- アクセス -->
    <section id="access" class="section access">
        <h2>場所</h2>
        <p>※ 実店舗はまだありません</p>
        <div class="map-container">
            <iframe src="https://www.google.com/maps/embed?..." width="100%" height="400" style="border:0;"></iframe>
        </div>
    </section>

    <!-- SNS -->
    <section id="sns" class="section sns">
        <h2>よかったら覗いてください</h2>
        <div class="sns-links">
            <a href="https://line.me/" target="_blank" class="sns-line">LINE</a>
            <a href="https://twitter.com/" target="_blank" class="sns-x">X</a>
        </div>
    </section>

    <!-- 注文 -->
    <section id="order" class="section order">
        <h2>ご注文について</h2>
        <p>
            現在は販売準備中です。<br>
            焼けるようになったら、ここが動きます。
        </p>
        <a class="button">
            もう少しお待ちください
        </a>
    </section>

    <footer>
        <p>&copy; こうぼぱん</p>
    </footer>

</body>
</html>
