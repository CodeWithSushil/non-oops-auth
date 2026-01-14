<?php

//session_start();

if(isset($_SESSION['user_id']) || isset($_COOKIE['user_name'])){
  header("Location: /dashboard");
  exit();
}
