<?php
echo "PHPの文<br>";
?>

<script>
    document.write("scriptの文<br>"); // 文の表示

    // ボタンを作ってbodyに追加する
    const btn = document.createElement("button");
    btn.textContent = "新しいタブを開く";
    btn.onclick = () => {
        window.open('http://localhost/your_project/loop-1.php', '_blank');
    };
    document.body.appendChild(btn);
</script>

    <!DOCTYPE html>
    <html lang="ja">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
    </head>
    <body>
        <div>aaaaaaa
        </div>
    </body>
    </html>



