<?php

include "auth.php";
include "config/db.php";

if($_SESSION['role']!="admin"){
die("Access Denied");
}

$id=$_GET['id'];

$result=mysqli_query(
$conn,
"SELECT * FROM users WHERE id=$id"
);

$user=mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

$name=$_POST['name'];
$password=$_POST['password'];
$role=$_POST['role'];

mysqli_query(
$conn,
"UPDATE users
SET
name='$name',
password='$password',
role='$role'
WHERE id=$id"
);

header("location:add_user.php");
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Book</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include "navbar.php"; ?>
<div class="form-box">
<form method="POST">
<div class="form-logo">
    <img src="images/logo.png" alt="LMS Logo">
</div>
<input
value="<?php echo $user['name']; ?>"
name="name">

<input
value="<?php echo $user['password']; ?>"
name="password">

<select name="role">

<option
<?php if($user['role']=="admin") echo "selected"; ?>>
admin
</option>

<option
<?php if($user['role']=="librarian") echo "selected"; ?>>
librarian
</option>

<option
<?php if($user['role']=="student") echo "selected"; ?>>
student
</option>

</select>

<button name="update">
Update
</button>

</form>
</div>