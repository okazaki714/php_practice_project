<?php
require_once('../library/library.php');


echo '<pre>';
print_r($_SESSION); 
echo '</pre>';

// authセッションがなかった場合、ログイン画面に遷移
if (!User::chkLogin()) {
    displayErrorPage(419);
}

$priorityNewInfo = [];
try {
    //$getNewInfos呼び出し用
    if (!empty($_GET['id'])) {
        $Newinfos = new Newinfos; //インスタンス化
        $priorityNewInfo = $Newinfos -> editNewInfos($_GET['id']);
        }
    } catch (PDOException $e){displayErrorPage(500);}
//データとPOSTをマージ
$priorityNewInfo = array_merge($priorityNewInfo, $_POST);

$_SESSION['token'] = hash('sha256', md5(uniqid(mt_rand(), true)));

$menu = 4;
require_once('../template/header.php');

?>

<?php if (!empty($errors)) :?>
    <ul style = "color:red;">
        <?php foreach ($errors as $val) :?>
            <li>
                <?=$val?>
            </li>
        <?php endforeach;?>
    </ul>
<?php endif;?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <p><a href="index.php?mode=new">新着情報管理</a></p>
    <!-- 登録か編集はGETパラメータを見て出し分ける -->
    <span class="title">新着情報登録</span>
    <!-- 編集の場合はGETパラメータにIDもつける -->
    <form action="confirm.php?mode=<?=!empty($_GET['id']) ? 'edit&id=' . $_GET['id'] : 'new'?>" method="post">
        <!-- 編集の場合はIDを表示す -->
        <input type="hidden" name="token" value="<?=$_SESSION['token']?>">

        <div> 
            <label>ID：
            <?php if(!empty($_GET['id'])):?>  
                <?=$_GET['id']?>  
            <?php endif;?>     
            </label>    
        </div>
        <div>
            <label for="content">掲載内容：</label><br>                
            <textarea name="content" rows="4" cols="40"><?= !empty($priorityNewInfo['content']) ? h($priorityNewInfo['content']) :  ''?></textarea>           
        </div>
        <div>
            <label for="release_at">公開日時：</label><br>
            <input type="datetime-local" name="release_at" value= "<?= !empty($priorityNewInfo['release_at']) ? h($priorityNewInfo['release_at']) : ''?>">
        </div>
        <div>
            <button type="submit">登録確認</button>
        </div>
    </form>

</body>
</html>

<?php
