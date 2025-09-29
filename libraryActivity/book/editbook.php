<?php
require_once "../class/book.php";
$bookObj = new Book();

$book = ["book_id"=>"", "title"=>"", "author"=>"", "genre_id"=>"", "publication_year"=>""];
$error = ["title"=>"", "author"=>"", "genre_id"=>"", "publication_year"=>""];

// Fetch available genres for dropdown
$genres = $bookObj->db->connect()->query("SELECT * FROM genre ORDER BY genre_name ASC")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    if (isset($_GET["id"])) {
        $book_id = trim(htmlspecialchars($_GET["id"]));
        $book = $bookObj->fetchBook($book_id);
        if (!$book) {
            echo "<a href='viewbook.php'>View Book</a>";
            exit("No book found");
        }
    } else {
        echo "<a href='viewbook.php'>View Book</a>";
        exit("No book found");
    }
}

elseif ($_SERVER["REQUEST_METHOD"] == "POST") {
    $book_id = isset($_GET["id"]) ? $_GET["id"] : null;
    if (!$book_id) {
        exit("Invalid book ID.");
    }

    $book["title"] = trim(htmlspecialchars($_POST["title"]));
    $book["author"] = trim(htmlspecialchars($_POST["author"]));
    $book["genre_id"] = trim(htmlspecialchars($_POST["genre_id"])); 
    $book["publication_year"] = trim(htmlspecialchars($_POST["publication_year"]));

    if (empty($book["title"])) $error["title"] = "Title is required.";
    if (empty($book["author"])) $error["author"] = "Author is required.";
    if (empty($book["genre_id"])) $error["genre_id"] = "Genre is required.";
    if (empty($book["publication_year"])) {
        $error["publication_year"] = "Publication year is required.";
    } elseif (!ctype_digit($book["publication_year"]) || strlen($book["publication_year"]) != 4) {
        $error["publication_year"] = "Please enter a valid 4-digit year.";
    } elseif ((int)$book["publication_year"] > (int)date("Y")) {
        $error["publication_year"] = "Please input a valid publication year.";
    }

    if (empty(array_filter($error))) {
        $bookObj->title = $book["title"];
        $bookObj->author = $book["author"];
        $bookObj->genre_id = $book["genre_id"];
        $bookObj->publication_year = $book["publication_year"];

        if ($bookObj->editBook($book_id)) {
            header("Location: viewbook.php");
            exit;
        } else {
            echo "Failed to update book.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit book</title>
    <style>
        label { display:block }
        span, .error { color:red; margin:0 }
    </style>
</head>
<body>
    <h1>Edit book</h1>
    <form action="editbook.php?id=<?php echo $book["book_id"]; ?>" method="POST">

        <label for="">Field with <span>*</span> is required.</label>

        <label for="title">Title <span>*</span></label>
        <input type="text" name="title" id="title" value="<?php echo htmlspecialchars($book["title"]); ?>"><br>
        <p class="error"><?php echo $error["title"] ?></p>

        <label for="author">Author <span>*</span></label>   
        <input type="text" name="author" id="author" value="<?php echo htmlspecialchars($book["author"]); ?>"><br>
        <p class="error"><?php echo $error["author"] ?></p>

        <label for="genre_id">Genre <span>*</span></label>
        <select name="genre_id" id="genre_id">
            <option value="">--Select Genre--</option>
            <?php foreach($genres as $g): ?>
                <option value="<?= $g['id'] ?>" <?= ($book["genre_id"] == $g['id']) ? "selected" : "" ?>>
                    <?= htmlspecialchars($g['genre_name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

<p class="error"><?php echo $error["genre_id"] ?></p>


        <label for="publication_year">Publication Year <span>*</span></label>
        <input type="number" name="publication_year" id="publication_year"
        value="<?php echo htmlspecialchars($book["publication_year"]); ?>" min="1000" max="<?php echo date("Y") ?>">
        <p class="error"><?php echo $error["publication_year"] ?></p>

        <button type="submit">Submit</button> <br>
        <a href="viewbook.php"><button type="button">View Books</button></a>
    </form>
</body>
</html>
