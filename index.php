<?php
require_once('library/library.php');

echo '<pre>';
print_r($_SESSION); 
echo '</pre>';

// authセッションがなかった場合、ログイン画面に遷移
if (!User::chkLogin()) {
    header('Location: ' . ROOT_URL . '/login.php');
    exit;
}

//$getNewInfos呼び出し用
$Newinfos = new Newinfos; //インスタンス化
$getAllNewInfoForTop = $Newinfos -> getAllNewInfoForTop();

$menu = 1;
require_once('template/header.php');
?>
<p><a href="new-info/index.php?mode=new">新着情報管理</a></p>
<div class="top-news">
    <h3 class="top-title">新着情報</h3>
    <ul>
        <?php foreach ($getAllNewInfoForTop as $val ) :?>
        <li>
            <p class="top-left"><?=h($val['release_at'])?></p>
            <p class="top-right"><?=h($val['content'])?></p>
        </li>
        <?php endforeach;?>
    </ul>
</div>
<?php require_once('template/footer.php');?>
