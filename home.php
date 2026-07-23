<?php
include "auth.php";
include "config/db.php";

if($_SESSION['role']=="student"){
    header("location:books.php");
    exit;
}

$books = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT COUNT(*) total FROM books")
)['total'];

$users = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT COUNT(*) total FROM users")
)['total'];

$categories = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(DISTINCT category) total FROM books"
    )
)['total'];
?>
<!DOCTYPE html>
<html>
<head>
<title>Home</title>
<link rel="stylesheet" href="style.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<?php include "navbar.php"; ?>

<<div class="hero">

    <img src="images/library.jpg" alt="Library Image">

    <div class="hero-content">

        <h1>Library Management System</h1>

        <p>Manage Books, Users and Knowledge</p>

    </div>

</div>

<div class="stats">

<div class="card">
    <canvas id="booksChart"></canvas>
    <h3><?php echo $books; ?></h3>
    <p>Total Books</p>
</div>

<div class="card">
    <canvas id="catChart"></canvas>
    <h3><?php echo $categories; ?></h3>
    <p>Categories</p>
</div>

<?php if($_SESSION['role']=="admin"){ ?>

<div class="card">
    <canvas id="userChart"></canvas>
    <h3><?php echo $users; ?></h3>
    <p>Total Users</p>
</div>

<?php } ?>

</div>

<script>

new Chart(document.getElementById("booksChart"),{
type:"doughnut",
data:{
labels:["Books"],
datasets:[{
data:[<?php echo $books; ?>,10]
}]
}
});

new Chart(document.getElementById("catChart"),{
type:"doughnut",
data:{
labels:["Categories"],
datasets:[{
data:[<?php echo $categories; ?>,10]
}]
}
});

<?php if($_SESSION['role']=="admin"){ ?>

new Chart(document.getElementById("userChart"),{
type:"doughnut",
data:{
labels:["Users"],
datasets:[{
data:[<?php echo $users; ?>,10]
}]
}
});

<?php } ?>

</script>

</body>
</html>