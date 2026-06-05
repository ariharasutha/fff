<?php

class Database
{
    protected $conn;

    public function __construct()
    {
        try
        {
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

            $this->conn = new mysqli(
                "localhost",
                "root",
                "novalnet"
            );

            $this->conn->query(
                "CREATE DATABASE IF NOT EXISTS project"
            );

            $this->conn->select_db("project");

            $this->conn->query("
                CREATE TABLE IF NOT EXISTS user(
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    name VARCHAR(100) NOT NULL,
                    age INT NOT NULL,
                    mobileno VARCHAR(15) NOT NULL,
                    email VARCHAR(100) UNIQUE,
                    password VARCHAR(255) NOT NULL,
                    role VARCHAR(20) DEFAULT 'user',
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                )
            ");

            $this->conn->query("
                CREATE TABLE IF NOT EXISTS orders(
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    order_id VARCHAR(50),
                    customer_name VARCHAR(100),
                    customer_email VARCHAR(100),
                    product_name VARCHAR(100),
                    qty INT,
                    price DECIMAL(10,2),
                    total DECIMAL(10,2),
                    payment_method VARCHAR(50),
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                )
            ");
        }
        catch(Exception $exception)
        {
            die("Database Connection Failed : " . $exception->getMessage());
        }
    }
}
?>