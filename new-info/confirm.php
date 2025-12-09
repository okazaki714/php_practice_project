<?php
require_once('../library/library.php');
require_once('validation.php');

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

try {
    // 編集の場合はDBから編集対象のデータを取得、存在しない場合はエラー
    if ($_GET['mode'] == 'edit' && empty((new NewInfos())->getNewInfos($_GET['id']))) {
        header('Location: ' . ROOT_URL . '/new-info/');
        exit;
    }
} catch (PDOException $e){displayErrorPage(500);}

//ValidationオブジェクトのvalidateReportメソッドがstatic（静的）だから::（publicだと->にできるのか？）
if (!empty($errors = Validation::validateReport($_POST))) {
    require_once('input.php');
    exit;
}

$menu = 4;
require_once('../template/header.php');
?>


<p><a href="index.php?mode=new">新着情報管理</a></p>
<span class="title">新着情報登録確認</span>
<div>
		<!-- 編集の場合はIDを表示する -->
    <div>
        <label>ID： <?php if(!empty($_GET['id'])):?>  
                		<?=$_GET['id']?>  
            			<?php endif;?></label>
    </div>
		<div>
		    <label for="content">内容：</label><br>
		     <?=h($_POST['content'])?>
		</div>
		<div>
		    <label for="release_at">公開日時：</label><br>
		    <?=h($_POST['release_at'])?>
		</div>
</div>
<div>
		<form action="result.php?mode=<?=!empty($_GET['id']) ? 'edit&id=' . $_GET['id'] : 'new'?>" method="post">
			<input type="hidden" name="token" value="<?=$_SESSION['token']?>">
			<!--id入れる？-->
            <input type="hidden" name="content" value="<?=h($_POST['content'])?>">
            <input type="hidden" name="release_at" value="<?=h($_POST['release_at'])?>">

			<button type="submit" formaction="input.php?mode=<?=!empty($_GET['id']) ? 'edit&id=' . $_GET['id'] : 'new'?>">戻る</button>
		    <button type="submit">登録完了</button>
		</form>
</div>

