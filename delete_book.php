<?php

include "auth.php";
include "config/db.php";

if($_SESSION['role']=="student"){
die("Access Denied");
}

$id=$_GET['id'];

mysqli_query(
$conn,
"DELETE FROM books WHERE id=$id"
);

header("location:books.php");