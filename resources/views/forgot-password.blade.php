<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>パスワード再設定</title>

        @vite(['resources/css/app.css'])
</head>
<body>

<header>
    <h1>Cytech EC</h1>
</header>

<main>
    <h2>パスワードを忘れた方</h2>

    <p>
        登録したメールアドレスを入力してください。<br>
        パスワード再設定の案内を送信します。
     </p>

     <form>
        <label>メールアドレス</label>
        <input type="email" placeholder="メールアドレスを入力">

        <button type="submit">送信する</button>

        </form>

    <a herf="/login">ログイン画面に戻る</a>
</main>

<footer>
    <p>&copy; 2024 Company, lnk</p>
</footer>

</body>
</html>


