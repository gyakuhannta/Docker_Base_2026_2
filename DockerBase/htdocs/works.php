<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>制作作品紹介| ポートフォリオ</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

  <div id="container">
        <!-- ここに header.html が自動で読み込まれます -->
        <div id="header-placeholder"></div>

        <main class="main-content">
            <h1>見出しテキスト</h1>
            <p>メイン本文</p>
        </main>
    </div>
    <script>
        // 1. header.html を読み込んで表示する
        fetch('header.php')
            .then(response => response.text())
            .then(data => {
                document.getElementById('header-placeholder').innerHTML = data;

                // 2. 読み込みが終わってから、ボタンの開閉機能をセットする
                const menuBtn = document.getElementById('menu-btn');
                const globalNav = document.getElementById('global-nav');

                menuBtn.addEventListener('click', () => {
                    menuBtn.classList.toggle('is-active');
                    globalNav.classList.toggle('is-open');
                });
            });
    </script>
</body>
</html>
