<?php
// Start the session
session_start();
require_once 'models/UserModelRedis.php';
$userModel = new UserModelRedis();

$user = NULL; //Add new user
$_id = NULL;

if (!empty($_GET['id'])) {
    $_id = $_GET['id'];
    $user = $userModel->findUserById($_id);//Update existing user
}


if (!empty($_POST['submit'])) {

    if (!empty($_id)) {
        $userModel->updateUser($_POST);
    } else {
        $userModel->insertUser($_POST);
    }
    // Return JSON response for AJAX
    echo json_encode(['success' => true]);
    exit;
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

            <?php if ($user || !isset($_id)) { ?>
                <div class="alert alert-warning" role="alert">
                    User form
                </div>
                <form method="POST">
                    <input type="hidden" name="id" value="<?php echo $_id ?>">
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input class="form-control" name="name" placeholder="Name" value='<?php if (!empty($user[0]['name'])) echo $user[0]['name'] ?>'>
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Password">
                    </div>

                    <button type="submit" name="submit" value="submit" class="btn btn-primary">Submit</button>
                </form>
            <?php } else { ?>
                <div class="alert alert-success" role="alert">
                    User not found!
                </div>
            <?php } ?>
    </div>
    <script>
        // Load data from localStorage on page load
        window.addEventListener('load', function() {
            const name = localStorage.getItem('userName');
            const password = localStorage.getItem('userPassword');
            if (name) document.querySelector('input[name="name"]').value = name;
            if (password) document.querySelector('input[name="password"]').value = password;
        });

        // Save to localStorage on input change
        document.addEventListener('DOMContentLoaded', function() {
            const nameInput = document.querySelector('input[name="name"]');
            const passwordInput = document.querySelector('input[name="password"]');

            nameInput.addEventListener('input', function() {
                localStorage.setItem('userName', this.value);
            });

            passwordInput.addEventListener('input', function() {
                localStorage.setItem('userPassword', this.value);
            });

            // Sync to server (Redis) on form submit
            document.querySelector('form').addEventListener('submit', function(e) {
                e.preventDefault(); // Prevent default submit
                const formData = new FormData(this);
                fetch(window.location.href, {
                    method: 'POST',
                    body: formData
                }).then(response => response.json())
                .then(data => {
                    if (data.success) {
                        localStorage.removeItem('userName');
                        localStorage.removeItem('userPassword');
                        window.location.href = 'list_users.php'; // Redirect after success
                    }
                }).catch(error => {
                    console.error('Error:', error);
                });
            });
        });
    </script>
</body>
</html>