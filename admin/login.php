<?php
session_start();
require_once '../includes/config.php';

if(isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $result = mysqli_query($conn, "
        SELECT * FROM admin_users 
        WHERE username='$username' AND password='$password'
    ");

    if(mysqli_num_rows($result) == 1) {
        $_SESSION['admin'] = $username;
        header("Location: index.php");
        exit;
    } else {
        $error = "Invalid login!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

<div class="col-md-4 mx-auto">

<h3 class="text-center mb-4">Admin Login</h3>

<?php if(isset($error)) echo "<p class='text-danger text-center'>$error</p>"; ?>

<form method="POST">

<input type="text" name="username" class="form-control mb-3" placeholder="Username">

<input type="password" name="password" class="form-control mb-3" placeholder="Password">

<button type="submit" name="login" class="btn btn-dark w-100">
Login
</button>

</form>

</div>

</div>

</body>
</html>