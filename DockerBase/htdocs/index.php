<?php
$title ='テスト用サイト';

ob_start();
echo "こんにちは！";
?>
<p>ここはHTMLのエリアです。</p>
<?php

// 2. 貯まった中身をゴソッと変数に回収して、録画を終了する
$html_content = ob_get_clean();

// 3. 変数に入っているので、後から自由に使える
//（例えば、文字を置き換えてから最後に表示する、など）
echo str_replace("こんにちは", "こんばんは", $html_content);
?>