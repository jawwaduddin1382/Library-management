<?php

include "auth.php";
include "config/db.php";

if($_SESSION['role']!="admin"){
die("Access Denied");
}

$id=$_GET['id'];

mysqli_query(
$conn,
"DELETE FROM users WHERE id=$id"
);

header("location:add_user.php");