<?php

class Auth
{
    // システム管理者
	  const SYSTEM_ADMIN_ROLE = 1;	
	  // 管理者
	  const ADMIN_ROLE = 2;	  
	  // 一般ユーザ
	  const GENERAL_ROLE = 99;


    public static function isSystemAdmin()
    {   
        $judgeRole = false;
        // 判定処理を記載新着情報は入れる
        if(!empty($_SESSION['_auth']['role']) && $_SESSION['_auth']['role'] == static::SYSTEM_ADMIN_ROLE){
            $judgeRole = true;
        }

        return [
        'judgeRole' => $judgeRole
        ];
    }
    
    public static function isAdmin()
    {  
        $judgeRole = false;
        // 判定処理を記載新着情報は入れる
        if(!empty($_SESSION['_auth']['role']) && $_SESSION['_auth']['role'] == static::ADMIN_ROLE){
            $judgeRole = true;
        }

        return [
        'judgeRole' => $judgeRole
        ];
    }
    
    public static function isGeneralAdmin()
    {   
        $judgeRole = true;
        $code = null;
        $message = null;
        // 判定処理を記載
        if(!empty($_SESSION['_auth']['role']) && $_SESSION['_auth']['role'] == static::GENERAL_ROLE){
            $judgeRole = false;
            require_once(__DIR__ . '/../config/error_messages.php');
            $code = h(403);
            $message = h(ERROR_MESSAGES[403]);
        }

        // 配列でまとめて返すこと
        return [
        'judgeRole' => $judgeRole,
        'code' => $code,
        'message' => $message
        ];
    }   
}