<?php
/*
 * バリデーションクラス
 */
class Validation//本来はlibrary/common/Validation.phpにこれがあるのでその中に以下を書いたほうが良い
{
    public static function validateReport($post)
    {
        $errors = [];

        // 掲載内容
        if (empty($post['content'])){
            $errors['content'] = '掲載内容を入力してください。';
        } elseif (mb_strlen($post['content']) > 100) {
            $errors['content'] = '掲載内容は100文字以内で入力してください。';
        }

        // 発生日時
        if (empty($post['release_at'])) {
            $errors['release_at'] =  '発生日時を入力してください。';
        }

        return $errors;
    }
}
