<?php
require_once('../library/library.php');

unset($_SESSION['_auth']);//rogout

echo '<pre>';
print_r($_SESSION); 
echo '</pre>';

echo '<span class="title"></span>'
    . '<h2>エラーコード：' . h($error_code) . '</h2>'
    . '<p class="error-message">' . h($error_message) . '</p>';

