<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ログイン</title>

    @vite(['resources/css/app.css'])
</head>
<body>

<header>
    <h1>Cytech EC</h1>
</header>

<main class="login-main">
    <h2>ログイン</h2>

    <form class="login-form">
        <label>メールアドレス</label>
        <input type="email" placeholder="メールアドレスを入力"><br>

        <label>パスワード</label>
        <input type="password" placeholder="パスワードを入力"><br>


        <div class="login-button">
        <button type="submit">ログイン</button>
</div>
</form>

<div class="login-forgot">
            <a href="/forgot-password">
            パスワードを忘れた方はこちら
        </a>
        </div>
    

    <p>新規会員登録はこちら</p>
</main>

<footer>
    <p>&copy; 2024 Company, lnk</p>
</footer>

</body>
</html>
