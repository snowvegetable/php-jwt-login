<?php

require_once __DIR__ . '/jwt.php';

$jwt = $_COOKIE['jwt_token'] ?? null;

if($jwt === null || !Jwt::verify($jwt)){
    echo '沒有權限';
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>登入成功</h1>

    <form method="post" action="./logout.php">
        <button>登出</button>
    </form>
</body>
</html>