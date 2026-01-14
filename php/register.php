<?php
require_once(APP_ROOT."/php/dbcon.php");
/*
if(isset($_POST['register']) && $_SERVER['REQUEST_METHOD'] === "POST"){
  $name = $_POST['name'];
  $email = $_POST['email'];
  $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

  $stmt = $pdo->prepare("INSERT INTO users(name, email, password) VALUES (:name, :email, :password)");

$stmt->bindParam(':name', $name);
 $stmt->bindParam(':email', $email);
 $stmt->bindParam(':password', $password);
  
  $stmt->execute();

  header("Location: ../pages/dashboard.php");
  exit();
}
*/

function submitRegister($data, $conn)
{
    if(isset($data['register']))
    {
        $name = $data['name'];
        $email = $data['email'];
        $password = $data['password'];
        
        $hashed = password_hash($password, PASSWORD_BCRYPT);
        
        $sql = "INSERT INTO users (name, email, password) VALUES (:name, :email, :password)";
        
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hashed);
        $stmt->execute();
        
        header('Location: /dashboard');
        exit();
    }
}