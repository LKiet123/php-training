<?php
require_once 'models/UserModelRedis.php';
$userModel = new UserModelRedis();

$user = NULL; //Add new user
$id = NULL;

if (!empty($_GET['id'])) {
    $id = $_GET['id'];
    $user = $userModel->findUserById($id);//Update existing user
}


if (!empty($_POST['submit'])) {

    if (!empty($id)) {
        $userModel->updateUser($_POST);
    } else {
        $userModel->insertUser($_POST);
    }
    header('location: list_users.php');
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>User form</title>
    <?php include 'views/meta.php' ?>
</head>
<body>
<?php include 'views/header.php'?>
<div class="container">

    <?php if ($user || empty($id)) { ?>
        <div class="alert alert-warning" role="alert">
            User profile
        </div>
        <div class="form-group">
            <label for="name">ID</label>
            <span><?php if (!empty($user['id'])) echo $user['id'] ?></span>
        </div>
        <div class="form-group">
            <label for="name">Name</label>
            <span><?php if (!empty($user['name'])) echo $user['name'] ?></span>
        </div>
    <?php } else { ?>
        <div class="alert alert-success" role="alert">
            User not found!
        </div>
    <?php } ?>
</div>
</body>
</html>