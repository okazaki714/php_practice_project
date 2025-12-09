<?php
/*
 * ユーザクラス
 */
class Newinfos extends Database
{
    public function getNewInfos()
    {
        try {
            $this->connect();

            $sql =
                ' SELECT '
                    . ' id, '
                    . ' content, '
                    . ' release_at, '
                    . ' create_user, '
                    . ' update_user, '
                    . ' created_at, '
                    . ' updated_at, '
                    . ' delete_flg '
                . ' FROM '
                    . ' new_infos '
                . ' WHERE delete_flg = 0 '
            ;

            $stmt = $this->dbh->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } 
        
        catch (PDOException $e) {
            throw new PDOException($e);
        } 
    
} 

    public function editNewInfos($id)
    {
        try {
            $this->connect();

            $sql =
                ' SELECT '
                    
                    . ' content, '
                    . ' release_at '
                   
                . ' FROM '
                    . ' new_infostest '
                . ' WHERE 
                        delete_flg = 0  AND
                        id = :id 
            ';

            $stmt = $this->dbh->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
        catch (PDOException $e) {
            throw new PDOException($e);
        } 
    
} 

    public function updateNewInfos($id,$content,$release_at,$update_user)
        {  
            try {
                    $this->connect();

                    $sql =
                        ' UPDATE '
                            .    ' new_infos '
                                
                         . ' SET ' 
                            .    'content = :content ,'
                            .    'release_at = :release_at ,'   
                            .    'update_user = :update_user ,'
                            .    'updated_at = NOW()'
                            
                         . ' WHERE '                           
                            .    ' id = :id '                               
                        ;
                    
                    $stmt = $this->dbh->prepare($sql);
                    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
                    $stmt->bindValue(':content',$content);
                    $stmt->bindValue(':release_at', $release_at);
                    $stmt->bindValue(':update_user', $update_user);
                    $stmt->execute();
                }catch (PDOException $e) {
                    throw new PDOException($e);
                } 
        }

    public function insertNewInfos($content,$release_at,$create_user)
        {  
            try {
                    $this->connect();

                    $sql =
                        ' INSERT INTO 
                            new_infos (
                                content, 
                                release_at, 
                                create_user, 
                                created_at, 
                                delete_flg) 
                         VALUES ( 
                              :content,
                              :release_at, 
                              :create_user, 
                              NOW(), 
                             0
                        )';
                    
                    $stmt = $this->dbh->prepare($sql);
                    $stmt->bindValue(':content',$content);
                    $stmt->bindValue(':release_at', $release_at);
                    $stmt->bindValue(':create_user', $create_user);
                    $stmt->execute();
                }catch (PDOException $e) {
                    throw new PDOException($e);
                } 
        }


    public function deleteNewInfos($id)
        {  
            try {
                    $this->connect();

                    $sql =
                        ' UPDATE '
                    .      ' new_infos '
                    . ' SET '
                        . ' update_user = :update_user, '
                        . ' updated_at = NOW(), '
                        . ' delete_flg = 1'
                    . ' WHERE ' 
                        . ' id = :id '
                ;

            $stmt = $this->dbh->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->bindValue(':update_user',$_SESSION['_auth']['id']);            
            $stmt->execute();
        } 
        
        catch (PDOException $e) {
            throw new PDOException($e);
        } 
    
        }

        /**
     * 全件取得（トップページ用）
     *
     * @return mixed
     */
    public function getAllNewInfoForTop()
    {
        try {
            $this->connect();

            $sql =
                ' SELECT '
                    . ' content, '
                    . ' release_at '
                . ' FROM '
                    . ' new_infos '
                . ' WHERE '
                    . ' release_at <= CURRENT_DATE() '
                    . ' AND delete_flg = 0 '
                . ' ORDER BY '
                    . ' release_at DESC, '
                    . ' id DESC '
                . ' LIMIT '
                    . ' 3 '
            ;

            $stmt = $this->dbh->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e){
            throw new PDOException($e);
        }
    }
}




 
