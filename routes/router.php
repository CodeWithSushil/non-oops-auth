<?php

$method = $_SERVER['REQUEST_METHOD'];
$uri = $_SERVER['REQUEST_URI'];
$filePath = APP_ROOT . "/pages/".$uri.".php";
$file = APP_ROOT . "/php/".$uri.".php";

if ($method === "GET" && $uri === "/" || $uri === "/dashboard"){
  require_once(APP_ROOT."/pages/dashboard.php");
} else if ($method === "GET" && $uri === "/login"){
require_once($filePath);
} else if ($method === "GET" && $uri === "/register"){
  require_once($filePath);
} else if($method === "POST" && $uri === "/login") {
  require_once($file);
  $data = $_POST;
  submitLogin($data, $pdo);
} else if($method === "POST" && $uri === "/register") {
    require_once($file);
    $data = $_POST;
    submitRegister($data, $pdo);
} else if($method === "GET" && $uri === "/logout") {
  require_once($file);
}else {
  throw new Exception("404 - Page not found", $uri);
}

/*
function routes($method, $uri){
    $method = ucwords($method);
    $requestUri = $_SERVER['REQUEST_URI'];
    $requestMethod = $_SERVER['REQUEST_METHOD'];
    
    if($method === $requestMethod && $uri === $requestUri && $method === "GET"
    && $uri === "/" || $uri === "/dashboard"){
        $home = APP_ROOT ."/pages".$uri.".php";
        require_once($home);
    } else if($method === $requestMethod && $uri === $requestUri){
        $file = APP_ROOT . "/pages". $uri.".php";
        require_once($file);
    } else {
        //print("404 - Page not found");
    }
}

//routes('get', '');
*/ 
