<?php

require_once "db/Database.php";

class User extends Database
{
    public function register($name,$age,$mobile,$email,$password)
    {
        $role = "user";
    
        $check = $this->conn->query(
            "SELECT id FROM user WHERE email='$email'"
        );
    
        if($check->num_rows > 0)
        {
            return "Email already exists";
        }
    
        $password = password_hash($password,PASSWORD_DEFAULT);
    
        $result = $this->conn->query(
            "INSERT INTO user
            (name,age,mobileno,email,password,role)
            VALUES
            ('$name','$age','$mobile','$email','$password','$role')"
        );
    
        if($result)
        {
            return "success";
        }
    
        return "Registration Failed";
    }

    public function login($email,$password)
    {
        $result = $this->conn->query(
            "SELECT * FROM user WHERE email='$email'"
        );
    
        if($result->num_rows > 0)
        {
            $user = $result->fetch_assoc();
    
            if(password_verify($password, $user['password']))
            {
                return $user;
            }
        }
    
        return false;
    }

    public function getAllUsers()
    {
        return $this->conn->query(
            "SELECT * FROM user"
        );
    }

    public function getUserById($id)
    {
        $result = $this->conn->query(
            "SELECT * FROM user WHERE id=$id"
        );

        return $result->fetch_assoc();
    }

    public function updateUser($id,$name,$age,$mobile,$email)
    {
        return $this->conn->query(
            "UPDATE user SET
             name='$name',
             age='$age',
             mobileno='$mobile',
             email='$email'
             WHERE id=$id"
        );
    }

    public function deleteUser($id)
    {
        return $this->conn->query(
            "DELETE FROM user WHERE id=$id"
        );
    }
}
?>