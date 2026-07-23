<?php

$currentPage = basename($_SERVER['PHP_SELF']);

?>
<div class="navbar">

<div class="logo">

    <img
        src="images/logo.png"
        alt="logo">

</div>

<div>

<?php
if($_SESSION['role']!='student'){
?>
<a
href="home.php"
class="<?php echo ($currentPage=='home.php') ? 'active' : ''; ?>">
Home
</a>
<?php
}
?>

<a
href="books.php"
class="<?php echo ($currentPage=='books.php') ? 'active' : ''; ?>">
Books
</a>

<?php
if($_SESSION['role']!='student'){
?>
<a
href="add_book.php"
class="<?php echo ($currentPage=='add_book.php') ? 'active' : ''; ?>">
Add Book
</a>

<?php
}
?>

<?php
if($_SESSION['role']=='admin'){
?>
<a
href="add_user.php"
class="<?php echo ($currentPage=='add_user.php') ? 'active' : ''; ?>">
Add User
</a>
<?php
}
?>

<a href="logout.php" class="logout-btn">
Logout
</a>

</div>

</div>