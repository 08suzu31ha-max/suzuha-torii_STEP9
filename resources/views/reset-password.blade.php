<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>新しいパスワードの設定</title>

        @vite(['resources/css/app.css'])
</head>
<body>

<header class="site-header">
    <h1>Cytech EC</h1>
</header>

<main>
    <h2 class="password-reset-tittle">新しいパスワードの設定</h2>


    <p class="password-reset-description">
        新しいパスワードを入力してください。
    </p>

    <form class="password-reset-form">
        <label>新しいパスワード</label>
        <input type="password" placeholder="新しいパスワードを入力"><br>

        <label>新しいパスワード（確認）</label>
        <input type="password" placeholder="もう一度入力してください">

        <br>

        <button type="submit">パスワードを再設定する</button>
</form>

<p class="password-reset-back">
    <a href="/login">ログイン画面に戻る</a>
</p>
</main>

</body>
</html>