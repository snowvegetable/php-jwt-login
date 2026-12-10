<?php

require_once __DIR__ . '/jwt.php';

$users = [
    'admin' => [
        'name' => 'admin',
        'email' => 'admin@gmail.com',
        'password' => 'fff'
    ]
];

if($users[$_POST['account']]['password'] === $_POST['password']){
    $jwt = Jwt::generate($_POST['account']);
    header("Set-Cookie: jwt_token=$jwt;HttpOnly;");
    header("Location: http://localhost:8000/main.php");
}else{
    header("Location: http://localhost:8000");
}

exit();