<?php
/**
 * XSS対策（特殊文字をHTMLエンティティに変換）
 *
 * @param $str
 * @return string
 */
function h($str)
{
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

/**
 * 先頭、末尾のスペース、全ての改行を除いた文字数取得
 *
 * @param $str
 * @return integer
 */
function getTrimStrlen($str)
{
    return mb_strlen(str_replace(["\r\n", "\r", "\n"], '' , (trim(mb_convert_kana($str, 's')))));
}

/**
 * 
 * @param $message
 */
function displayErrorPage($code = 9999, $message = null)
{
    $menu = 1;
    $error_code = $code;
    //$error_message = array_merge($message,ERROR_MESSAGES[$code]); //$error_message = $message + ERROR_MESSAGES[$code]; //$messageを優先しているがこの二つはダメ。両方とも 配列である必要がある
    $error_message = $message ?? ERROR_MESSAGES[$code];
    //URLではなくそのまま読み込む
    require_once(ROOT_PATH . '/template/error.php');//header('Location: ' . ROOT_PATH . '/template/error.php');だとheaderでPATHは渡せないためだめ。ちなみにROOT_URLにしても変数が/template/error.phpに渡らないためダメ
    exit;//このタイミングでexitしないと意図しないところで処理が停止する
}

/**
 * デバッグ用関数
 *
 * @param $data
 */
function dbg($data)
{
    echo '<pre>';
    print_r($data);
    echo '</pre>';
}