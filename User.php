<?php

require_once "db/Database.php";

class User extends Database
{
    public function register(
        $name,
        $age,
        $mobileNumber,
        $email,
        $password
    )
    {
        try
        {
            $role = "user";

            $emailCheckStatement = $this->conn->prepare(
                "SELECT id FROM user WHERE email = ?"
            );

            $emailCheckStatement->bind_param(
                "s",
                $email
            );

            $emailCheckStatement->execute();

            $existingUserResult =
                $emailCheckStatement->get_result();

            if($existingUserResult->num_rows > 0)
            {
                return "Email already exists";
            }

            $hashedPassword =
                password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

            $insertUserStatement =
                $this->conn->prepare(
                    "INSERT INTO user
                    (name,age,mobileno,email,password,role)
                    VALUES (?,?,?,?,?,?)"
                );

            $insertUserStatement->bind_param(
                "sissss",
                $name,
                $age,
                $mobileNumber,
                $email,
                $hashedPassword,
                $role
            );

            if($insertUserStatement->execute())
            {
                return "success";
            }

            return "Registration Failed";
        }
        catch(Exception $exception)
        {
            return $exception->getMessage();
        }
    }

    public function login(
        $email,
        $password
    )
    {
        try
        {
            $loginStatement =
                $this->conn->prepare(
                    "SELECT * FROM user WHERE email = ?"
                );

            $loginStatement->bind_param(
                "s",
                $email
            );

            $loginStatement->execute();

            $userResult =
                $loginStatement->get_result();

            if($userResult->num_rows > 0)
            {
                $loggedInUser =
                    $userResult->fetch_assoc();

                if(
                    password_verify(
                        $password,
                        $loggedInUser['password']
                    )
                )
                {
                    return $loggedInUser;
                }
            }

            return false;
        }
        catch(Exception $exception)
        {
            return false;
        }
    }

    public function getAllUsers()
    {
        return $this->conn->query(
            "SELECT * FROM user"
        );
    }

    public function getUserById($userId)
    {
        $userStatement =
            $this->conn->prepare(
                "SELECT * FROM user WHERE id=?"
            );

        $userStatement->bind_param(
            "i",
            $userId
        );

        $userStatement->execute();

        return $userStatement
                ->get_result()
                ->fetch_assoc();
    }

    public function updateUser(
        $userId,
        $name,
        $age,
        $mobileNumber,
        $email
    )
    {
        $updateStatement =
            $this->conn->prepare(
                "UPDATE user
                 SET name=?,
                     age=?,
                     mobileno=?,
                     email=?
                 WHERE id=?"
            );

        $updateStatement->bind_param(
            "sissi",
            $name,
            $age,
            $mobileNumber,
            $email,
            $userId
        );

        return $updateStatement->execute();
    }

    public function deleteUser($userId)
    {
        $deleteStatement =
            $this->conn->prepare(
                "DELETE FROM user WHERE id=?"
            );

        $deleteStatement->bind_param(
            "i",
            $userId
        );

        return $deleteStatement->execute();
    }
}
?>