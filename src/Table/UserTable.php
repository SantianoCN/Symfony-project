<?php

namespace App\Table;
use App\Model\User;
use PDO;

class UserTable
{
    private \PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    function save(User $user): int
    {
        $sql_query = 'INSERT INTO `user` (`first_name`, `last_name`, `middle_name`, `gender`, `birth_date`, `email`, `phone`, `avatar_path`)
        VALUES (:first_name, :last_name, :middle_name, :gender, :birth_date, :email, :phone, :avatar_path);';
        $stmt = $this->pdo->prepare($sql_query);
        $stmt->execute([
            ':first_name' => $user->getFirstName(),
            ':last_name' => $user->getLastName(),
            ':middle_name' => $user->getMiddleName(),
            ':gender' => $user->getGender(),
            ':birth_date' => $user->getBirthday(), 
            ':email' => $user->getEmail(),
            ':phone' => $user->getPhone(),
            ':avatar_path' =>$user->getAvatarPath()
        ]);
        $lastId = $this->pdo->lastInsertId();
        
        $sql_update_query = 'UPDATE `user` 
            SET avatar_path=:avatar_path
            WHERE user_id=:user_id';
        $stmt = $this->pdo->prepare($sql_update_query);
        $stmt->execute([
            ':user_id' => $lastId,
            ':avatar_path' => explode(".", $user->getAvatarPath())[0] 
                . $lastId . '.' 
                . explode(".", $user->getAvatarPath())[1]
        ]);

        return $lastId;
    }

    function find(int $userId): ?User  {
        $query = 'SELECT `first_name`, `last_name`, `middle_name`, `gender`, `birth_date`,
         `email`, `phone`, `avatar_path`
          FROM `user` 
          WHERE `user_id` = :user_id';
        $stmt = $this->pdo->prepare($query);
        $stmt->execute([':user_id' => $userId]);
        $userData = $stmt->fetch();

        if (!$userData) {
            return null;
        }

        $user = new User(
            $userId,       
            $userData['first_name'],           
            $userData['middle_name'],          
            $userData['last_name'],            
            $userData['birth_date'],           
            $userData['gender'],               
            $userData['email'],                
            $userData['phone'],               
            $userData['avatar_path']     
        );
        return $user;
    }
}
