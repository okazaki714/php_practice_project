<?php 
require_once('../library/library.php');

echo '<pre>';
print_r($_SESSION); 
echo '</pre>';

// authセッションがなかった場合、ログイン画面に遷移
if (!User::chkLogin()) {
    displayErrorPage(419);
}

//$judgeRole呼び出し用
$auth = new Auth();
if ($_SESSION['_auth']['role'] == 1) {
    $judgeRole = $auth->isSystemAdmin();
} elseif ($_SESSION['_auth']['role'] == 2) {
    $judgeRole = $auth->isAdmin();
} elseif ($_SESSION['_auth']['role'] == 99) {
    $judgeRole = $auth->isGeneralAdmin();
}
//ユーザー権限チェック一旦ログイン画面
if(!empty($_SESSION['_auth']['role']) && $judgeRole['judgeRole'] == false){
    displayErrorPage(403);
}

try{//$getNewInfos呼び出し用
    $Newinfos = new Newinfos; //インスタンス化

    //$deleteNewInfos呼び出し用
    if (!empty($_POST['delete'])) {
    $Newinfos -> deleteNewInfos($_POST['delete']);
    }

    // ソートが行われていない場合は新しい順（IDの降順）
    $getNewInfos = $Newinfos -> getNewInfos(
        !empty($_GET['column']) ? $_GET['column'] : 'id',
        !empty($_GET['order']) ? $_GET['order'] : 'DESC'
    ); 
} catch (PDOException $e){displayErrorPage(500);}



$menu = 4;
require_once('../template/header.php');
?>

<span class="title">新着情報一覧</span>
<p><a href="input.php?mode=new">登録</a></p>
<table border="1">
    <thead>
        <tr>
            <th>ID</th>
            <th>内容</th>
            <th>公開日時</th>
            <th>作成日時</th>
            <th>更新日時</th>
            <th>操作</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($getNewInfos as $val) :?>
            <tr>
                <td><?=h($val['id'])?></td>
                <td><?=h($val['content'])?></td>
                <td><?=h($val['release_at'])?></td>
                <td><?=h($val['created_at'])?></td>
                <td><?=h($val['updated_at'])?></td>
                <td>
                    <form action="" method="post">
                        <!-- 本来aタグはformに含める必要はないが、横並びにするため-->
                        <a href="input.php?mode=edit&id=<?=h($val['id'])?>">編集</a>
                    <button type="submit" name="delete" value="<?=h($val['id'])?>" onclick="return confirm('本当に削除してよろしいですか？')">削除</button>
                    </form>
                </td>
            </tr>
         <?php endforeach;?>
    </tbody>
</table>



