<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>新規ユーザー登録</title>
        @vite(['resources/css/app.css'])
</head>
<body>

 <header>
    <h1>Cytech EC</h1>
 </header>

 <main class="register-main">
    <h2>新規ユーザー登録</h2>

    <p>必要な情報を入力してください。</p>

    <form class="register-form">

       <label>ユーザー名</label>
        <input type="text" placeholder="ユーザー名を入力"><br>
        <label>名前</label>
        <input type="text" placeholder="名前を入力" required><br>

        <label>名前（カナ）</label>
        <input type="text" placeholder="名前（カナ）を入力"><br>

        <label>メールアドレス</label>
        <input type="email" placeholder="メールアドレスを入力" required><br>

        <label>パスワード</label>
        <input type="password" placeholder="パスワードを入力" required><br>

        <label>パスワード（確認）</label>
        <input type="password" placeholder="もう一度入力してください" required><br>

        <button type="submit">登録する</button>

    </form>

    <p>
        <a href="/login">ログインはこちら</a>
    </p>
</main>

<footer>
    <p>&copy; 2024 Company, lnk</p>
</footer>

</body>
</html>
