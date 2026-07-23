<?php

include "auth.php";
include "config/db.php";

$limit = 10;

$page = isset($_GET['page'])
    ? (int)$_GET['page']
    : 1;

if($page < 1){
    $page = 1;
}

$offset = ($page - 1) * $limit;

$search = isset($_GET['search'])
    ? trim($_GET['search'])
    : '';

if($search != ''){

    $searchTerm = "%".$search."%";

    $countSql = "
    SELECT COUNT(*) total
    FROM books
    WHERE
        name LIKE ?
        OR author LIKE ?
        OR category LIKE ?
    ";

    $countStmt = mysqli_prepare(
        $conn,
        $countSql
    );

    mysqli_stmt_bind_param(
        $countStmt,
        "sss",
        $searchTerm,
        $searchTerm,
        $searchTerm
    );

    mysqli_stmt_execute($countStmt);

    $countResult =
    mysqli_stmt_get_result($countStmt);

    $totalBooks =
    mysqli_fetch_assoc($countResult)['total'];

    $sql = "
    SELECT *
    FROM books
    WHERE
        name LIKE ?
        OR author LIKE ?
        OR category LIKE ?
    LIMIT ?,?
    ";

    $stmt = mysqli_prepare(
        $conn,
        $sql
    );

    mysqli_stmt_bind_param(
        $stmt,
        "sssii",
        $searchTerm,
        $searchTerm,
        $searchTerm,
        $offset,
        $limit
    );

}else{

    $countResult =
    mysqli_query(
        $conn,
        "SELECT COUNT(*) total FROM books"
    );

    $totalBooks =
    mysqli_fetch_assoc($countResult)['total'];

    $stmt = mysqli_prepare(
        $conn,
        "SELECT * FROM books
         LIMIT ?,?"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "ii",
        $offset,
        $limit
    );
}

mysqli_stmt_execute($stmt);

$result =
mysqli_stmt_get_result($stmt);

$totalPages =
ceil($totalBooks / $limit);

?>
<!DOCTYPE html>
<html>
<head>
<title>Books</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<?php include "navbar.php"; ?>

<div class="container">

<h2>Books</h2>

<form method="GET" class="search-form">

<input
type="text"
name="search"
placeholder="Search books..."
value="<?php echo htmlspecialchars($search); ?>">

<button type="submit">
Search
</button>

<?php if($search != ''){ ?>

<a href="books.php" class="clear-btn">
Clear
</a>

<?php } ?>

</form>

<table>

<tr>

<th>ID</th>
<th>Name</th>
<th>Author</th>
<th>Year</th>
<th>Category</th>

<?php if($_SESSION['role']!='student'){ ?>

<th>Actions</th>

<?php } ?>

</tr>

<?php while($book =
mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $book['id']; ?></td>

<td><?php echo htmlspecialchars($book['name']); ?></td>

<td><?php echo htmlspecialchars($book['author']); ?></td>

<td><?php echo $book['year']; ?></td>

<td><?php echo htmlspecialchars($book['category']); ?></td>

<?php if($_SESSION['role']!='student'){ ?>

<td>

<a
class="edit-btn"
href="edit_book.php?id=<?php echo $book['id']; ?>">
Edit
</a>

<a
class="delete-btn"
onclick="return confirm('Delete this book?')"
href="delete_book.php?id=<?php echo $book['id']; ?>">
Delete
</a>

</td>

<?php } ?>

</tr>

<?php } ?>

</table>

<div class="book-info">

Showing

<?php
echo $totalBooks == 0
? 0
: $offset + 1;
?>

-

<?php
echo min(
    $offset + $limit,
    $totalBooks
);
?>

of

<?php echo $totalBooks; ?>

books

</div>

<div class="pagination">

<?php if($page > 1){ ?>

<a
href="?page=<?php echo $page-1; ?>&search=<?php echo urlencode($search); ?>">
Previous
</a>

<?php } ?>

<span>

Page

<?php echo $page; ?>

of

<?php echo max(1,$totalPages); ?>

</span>

<?php if($page < $totalPages){ ?>

<a
href="?page=<?php echo $page+1; ?>&search=<?php echo urlencode($search); ?>">
Next
</a>

<?php } ?>

</div>

</div>

</body>
</html>