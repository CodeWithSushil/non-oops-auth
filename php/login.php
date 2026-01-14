<?php
require_once(APP_ROOT.'/php/dbcon.php');

function submitLogin($data, $conn) {
  $email = $data['email'];
  $password = $data['password'];

  $sql = "SELECT id, name, email, password FROM users WHERE email=:email";
  $stmt = $conn->prepare($sql);

  $stmt->bindParam(':email', $email);
  $stmt->execute();

  $result = $stmt->fetch(PDO::FETCH_ASSOC);
  
  $hashed = $result['password'];

  if(password_verify($password, $hashed))
  {
    $_SESSION['user_id']=$result['id'];
    $_SESSION['user_name']=$result['name'];
    setcookie('user_name', $result['name'], time() + (86400 * 30), "/");

    header('Location: /dashboard');
    exit();
  } else {
    setcookie('user_name', '', time() - (86400 * 30), "/");
    header('Location: /login');
    exit();
  }
}

//function input($input){
  //$input = 
//}
