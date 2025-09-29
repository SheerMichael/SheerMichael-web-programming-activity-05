<?php
require_once "../class/book.php";
$bookObj = new Book();

if($_SERVER["REQUEST_METHOD"] == "GET"){
    if(isset($_GET["id"])){
        $bid = trim(htmlspecialchars($_GET["id"]));
        $book = $bookObj->fetchBook($bid);
        if(!$book){
            echo "<a href='viewbook.php'>View Books</a>";
            exit("No book found");
        }else{
            $bookObj->deleteBook($bid);
            header("location: viewbook.php");
            exit;
        }
    }else{
        echo "<a href='viewbook.php'>View Books</a>";
        exit("No book found");
    }
}
