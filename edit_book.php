<?php

include "auth.php";
include "config/db.php";

if($_SESSION['role']=="student"){
    die("Access Denied");
}

$id = $_GET['id'];

$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM books WHERE id=?"
);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $id
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$book = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

    $name = $_POST['name'];
    $author = $_POST['author'];
    $year = $_POST['year'];
    $category = $_POST['category'];

    $stmt = mysqli_prepare(
        $conn,
        "UPDATE books
         SET name=?,
             author=?,
             year=?,
             category=?
         WHERE id=?"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "ssisi",
        $name,
        $author,
        $year,
        $category,
        $id
    );

    mysqli_stmt_execute($stmt);

    header("Location: books.php");
    exit;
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
    <div class="form-logo">
    <img src="images/logo.png" alt="LMS Logo">
    </div>
    <h2>Edit Book</h2>

    <form method="POST">

        <input
            type="text"
            name="name"
            value="<?php echo htmlspecialchars($book['name']); ?>"
            required>

        <input
            type="text"
            name="author"
            value="<?php echo htmlspecialchars($book['author']); ?>"
            required>

        <input
            type="number"
            name="year"
            value="<?php echo $book['year']; ?>"
            required>

        <select name="category">

            <option <?php if($book['category']=="Programming") echo "selected"; ?>>
                Programming
            </option>

            <option <?php if($book['category']=="Database") echo "selected"; ?>>
                Database
            </option>

            <option <?php if($book['category']=="Networking") echo "selected"; ?>>
                Networking
            </option>

            <option <?php if($book['category']=="Science") echo "selected"; ?>>
                Science
            </option>

            <option <?php if($book['category']=="History") echo "selected"; ?>>
                History
            </option>

            <option <?php if($book['category']=="Mathematics") echo "selected"; ?>>
                Mathematics
            </option>

        </select>

        <button type="submit" name="update">
            Update Book
        </button>

    </form>

</div>

</body>
</html>