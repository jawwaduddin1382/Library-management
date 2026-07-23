<?php
include "auth.php";
include "config/db.php";
if($_SESSION['role']=="student"){
    die("Access Denied");
}

if(isset($_POST['add'])){

    $name=$_POST['name'];
    $author=$_POST['author'];
    $year=$_POST['year'];
    $category=$_POST['category'];

    $stmt=mysqli_prepare(
        $conn,
        "INSERT INTO books(name,author,year,category)
         VALUES(?,?,?,?)"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "ssis",
        $name,
        $author,
        $year,
        $category
    );

    mysqli_stmt_execute($stmt);

    header("Location: books.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Book</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include "navbar.php"; ?>

<div class="form-box">
    <div class="form-logo">
    <img src="images/logo.png" alt="LMS Logo">
</div>
    <h2>Add New Book</h2>

    <form method="POST">

        <input
            type="text"
            name="name"
            placeholder="Book Name"
            required>

        <input
            type="text"
            name="author"
            placeholder="Author"
            required>

        <input
            type="number"
            name="year"
            placeholder="Year"
            required>

        <select name="category">

            <option value="">
                Select Category
            </option>

            <option>Programming</option>
            <option>Database</option>
            <option>Networking</option>
            <option>Science</option>
            <option>History</option>
            <option>Mathematics</option>

        </select>

        <button name="add">
            Add Book
        </button>

    </form>

</div>

</body>
</html>