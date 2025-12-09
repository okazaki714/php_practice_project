<?php
require_once('../library/library.php');

echo '<pre>';
print_r($_SESSION); 
echo '</pre>';

// authセッションがなかった場合、ログイン画面に遷移
if (!User::chkLogin()) {
    displayErrorPage(419);   
}

// CSRF対策トークンチェック
if (empty($_SESSION['token']) || empty($_POST['token']) || $_SESSION['token'] != $_POST['token']) {
    displayErrorPage(419);    
}

// トークン削除
unset($_SESSION['token']);

try {
    //New_Infos導入用
    if(empty($_GET['id'])){
    $content = h($_POST['content']);
    $release_at = h($_POST['release_at']);
    $create_user = h($_SESSION['_auth']['id']);

    $insertNewInfos = new Newinfos();
    $insertNewInfos->insertNewInfos($content, $release_at, $create_user);
    }
    //New_Infos編集用
    elseif(!empty($_GET['id'])){  
    $id = ($_GET['id']);
    $content = h($_POST['content']);
    $release_at = h($_POST['release_at']);    
    $update_user = h($_SESSION['_auth']['id']);

    $updateNewInfos = new Newinfos();
    $updateNewInfos->updateNewInfos($id,$content,$release_at,$update_user);
    }
} catch (PDOException $e){displayErrorPage(500);}

$menu = 4;
require_once('../template/header.php');

?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
        <a href="index.php?mode=new">新着情報管理</a></p>
        <span class="title">新着情報登録完了</span>
        <p>新着情報が登録されました。</p>
</body>
</html>

