<?php 
require_once "../class/book.php";
$bookObj = new Book();

$keyword = isset($_GET['search']) ? trim($_GET['search']) : '';
$books = $keyword ? $bookObj->searchBook($keyword) : $bookObj->viewBook();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View book</title>
</head>
<body>
<h1>Book List</h1>

<form method="GET" action="">
    <input type="text" name="search" placeholder="Search books..." value="<?php echo htmlspecialchars($keyword); ?>">
    <button type="submit">Search</button>
    <a href="viewbook.php"><button type="button">Reset</button></a>
</form>

<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>No.</th>
        <th>Title</th>
        <th>Author</th> 
        <th>Genre</th>
        <th>Publication Year</th>
        <th>Actions</th>
    </tr>
    <?php 
    $no = 1;
    if (!empty($books)) {
        foreach ($books as $book) {
            $message ="Are you sure you want to delete book " . htmlspecialchars($book['title']) . "?";
    ?>
    <tr>
        <td><?php echo $no++ ?></td>
        <td><?php echo htmlspecialchars($book["title"]) ?></td>
        <td><?php echo htmlspecialchars($book["author"]) ?></td>
        <td><?php echo $book["genre_name"] ?></td>
        <td><?php echo htmlspecialchars($book["publication_year"]) ?></td>
        <td>
            <a href="editbook.php?id=<?= $book["book_id"] ?>">Edit</a>
            <a href="deletebook.php?id=<?= $book["book_id"] ?>" onclick="return confirm('<?= $message ?>')">Delete</a>

        </td>
    </tr>
    <?php 
        }
    } else {
        echo "<tr><td colspan='6'>No books found.</td></tr>";
    }
    ?>
</table>

<a href="addbook.php"><button type="button">Add book</button></a>

</body>
</html>
