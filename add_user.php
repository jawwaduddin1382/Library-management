<?php

include "auth.php";
include "config/db.php";

if($_SESSION['role']!="admin"){
    die("Access Denied");
}

if(isset($_POST['add'])){

$name=$_POST['name'];
$password=$_POST['password'];
$role=$_POST['role'];

$sql="
INSERT INTO users
(name,password,role)
VALUES
(?,?,?)
";

$stmt=mysqli_prepare($conn,$sql);

mysqli_stmt_bind_param(
$stmt,
"sss",
$name,
$password,
$role
);

mysqli_stmt_execute($stmt);

header("location:add_user.php");
}
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
    <body>

    <?php include "navbar.php"; ?>

    <div class="form-box">
    <div class="form-logo">
        <img src="images/logo.png" alt="LMS Logo">
    </div>
    <form method="POST">

    <input
    type="text"
    name="name"
    placeholder="Name"
    required>

    <input
    type="password"
    name="password"
    placeholder="Password"
    required>

    <select name="role">

    <option value="admin">
    Admin
    </option>

    <option value="librarian">
    Librarian
    </option>

    <option value="student">
    Student
    </option>

    </select>

    <button name="add">
    Add User
    </button>

    </form>

    </div>

    <hr>

    <table>

    <tr>
    <th>ID</th>
    <th>Name</th>
    <th>Role</th>
    <th>Action</th>
    </tr>

    <?php

    $result=mysqli_query(
    $conn,
    "SELECT * FROM users"
    );

    while($row=mysqli_fetch_assoc($result)){
    ?>

    <tr>

    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['role']; ?></td>

    <td>

    <a href="edit_user.php?id=<?php echo $row['id']; ?>" class="edit-btn">
    Edit
    </a>

    <a href="delete_user.php?id=<?php echo $row['id']; ?>" class="delete-btn">
    Delete
    </a>

    </td>

    </tr>

    <?php } ?>

    </table>

</body>
</html>