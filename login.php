<?php

session_start();

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

if(isset($_SESSION['id'])){
    header("Location: home.php");
    exit;
}
?>
<?php

include "config/db.php";

$msg="";

if(isset($_POST['login'])){

    $name = $_POST['name'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users
            WHERE name=? AND password=?";

    $stmt = mysqli_prepare($conn,$sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ss",
        $name,
        $password
    );

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if(mysqli_num_rows($result)==1){

        $user = mysqli_fetch_assoc($result);

        $_SESSION['id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = $user['role'];

        header("location:home.php");
        exit;
    }

    $msg="Invalid Login";
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="login-box">

<div class="form-logo">
    <img src="images/logo.png" alt="LMS Logo">
</div>
<h2>Kateb Digital library</h2>

<form method="POST">

<input
type="text"
name="name"
placeholder="Username"
required>

<input
type="password"
name="password"
placeholder="Password"
required>

<button
name="login">
Login
</button>

</form>

<p><?php echo $msg; ?></p>

</div>

</body>
</html>