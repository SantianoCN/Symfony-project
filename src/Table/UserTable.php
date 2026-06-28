<?php

namespace App\Table;
use App\Model\User;
use ArrayAccess;
use DateTime;
use Exception;
use PDO;
use PDOException;

class UserActionResault {
    public function __construct(bool $success, string $message, bool $serverError = false) {
        $this->success = $success;
        $this->message = $message;
        $this->serverError = $serverError;
    }
    public bool $success;
    public string $message;
    public bool $serverError;
};

class UserTable
{
    private \PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    function getAll(): array {
        $getQuery = 'SELECT user_id, first_name, last_name, avatar_path FROM user';
        $stmt = $this->pdo->prepare($getQuery);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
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

    function updateAvatar(int $userId, $updatedPath): UserActionResault {
        $updateQuery = 'UPDATE user SET avatar_path=:avatar_path WHERE user_id=:user_id';
        $stmt = $this->pdo->prepare($updateQuery);
        
        try {
            $stmt->execute([
                ':user_id' => $userId,
                ':avatar_path' => $updatedPath
            ]);
            return new UserActionResault(true, 'Avatar has been updated');
        } catch (PDOException $ex) {
            return new UserActionResault(false, $ex->getMessage(), true);
        }
    }

    function update(int $id, array $updateUserData): UserActionResault {
        $getQuery = 'SELECT * FROM user WHERE user_id=:user_id';
        $stmt = $this->pdo->prepare($getQuery);
        $stmt->execute([':user_id' => $id]);
        $userData = $stmt->fetch(PDO::FETCH_ASSOC);


        $sourceDate = $updateUserData['birth_date'];
        try {
            $updateUserData['birth_date'] = DateTime::createFromFormat('d.m.Y', $sourceDate)->format('Y-m-d');
        } catch (Exception $ex) {
            return new UserActionResault(false, 'Time format error');
        }

        if (!$userData) {
            return new UserActionResault(false, 'User not found');
        }
    
        $updateQuery = 'UPDATE user SET ';
        $firstParam = true;
        $changesCount = 0;
        $params = [];
        
        foreach($userData as $key => $value) {
            if (isset($updateUserData[$key]) && $updateUserData[$key] !== $value) {
                $userData[$key] = $updateUserData[$key];
                
                if (!$firstParam) {
                    $updateQuery .= ', ';
                }
                
                $updateQuery .= $key . ' = :' . $key;
                $params[':' . $key] = $updateUserData[$key];
                
                $firstParam = false;
                $changesCount++;
            }
        }
        
        if ($changesCount === 0) {
            return new UserActionResault(true, 'Nothing to update');
        }
        
        $updateQuery .= " WHERE user_id = :user_id";
        $params[':user_id'] = $id;
        
        try {
            $stmt = $this->pdo->prepare($updateQuery);
            $stmt->execute($params);
            return new UserActionResault(true, 'User has been updated');
        } catch (PDOException $ex) {
            return new UserActionResault(false, $ex->getMessage(), true);
        }
    }

    function delete(int $id): bool {
        $query = 'DELETE FROM user WHERE user_id = :user_id';
        $stmt = $this->pdo->prepare($query);
        try {
            $stmt->execute([':user_id' => $id]);
            return true;
        } catch (PDOException $ex) {
            echo $ex;
            return false;
        }
    }
}
