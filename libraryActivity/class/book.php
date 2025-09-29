<?php

require_once "database.php";

class Book {
    
    public $id; // For the book's own primary key (book_id)
    public $title = "";
    public $author = "";
    public $publication_year = "";
    public $genre_id = ""; 

   
    protected $db;


    public function __construct(){
        $this->db = new Database();
    }

 
    public function addBook(){
       
        if ($this->isBookExist($this->title)) {
            return false;
        }
    
        $sql = "INSERT INTO book (title, author, publication_year, genre_id) 
                VALUES (:title, :author, :publication_year, :genre_id)";
    
        $query  = $this->db->connect()->prepare($sql);

    
        $query->bindParam(":title", $this->title);
        $query->bindParam(":author", $this->author);
        $query->bindParam(":publication_year", $this->publication_year);
        $query->bindParam(":genre_id", $this->genre_id);
        
        return $query->execute();
    }
    
   
    public function viewBook(){
        $sql = "SELECT b.*, g.genre_name 
                FROM book b 
                LEFT JOIN genre g ON b.genre_id = g.id 
                ORDER BY b.title ASC";
        $query = $this->db->connect()->prepare($sql);

        if ($query->execute()) {
            return $query->fetchAll(PDO::FETCH_ASSOC);
        }
        
        return []; // Return an empty array on failure
    }

    /**
     * Fetches a single book by its primary key (book_id).
     * @param int $book_id The ID of the book to fetch.
     */
    public function fetchBook($book_id) {
        $sql = "SELECT * FROM book WHERE book_id = :book_id";
        $query = $this->db->connect()->prepare($sql);
        $query->bindParam(":book_id", $book_id);

        if($query->execute()){
            return $query->fetch(PDO::FETCH_ASSOC);
        }
        
        return null;
    }

    /**
     * Updates an existing book's record in the database.
     * @param int $book_id The ID of the book to update.
     */
    public function editBook($book_id){
        $sql = "UPDATE book SET 
                    title = :title, 
                    author = :author, 
                    genre_id = :genre_id, 
                    publication_year = :publication_year 
                WHERE book_id = :book_id";

        $query = $this->db->connect()->prepare($sql);

        $query->bindParam(":title", $this->title);
        $query->bindParam(":author", $this->author);
        $query->bindParam(":genre_id", $this->genre_id);
        $query->bindParam(":publication_year", $this->publication_year);
        $query->bindParam(":book_id", $book_id);

        return $query->execute();
    }

    /**
     * Deletes a book from the database.
     * @param int $book_id The ID of the book to delete.
     */
    public function deleteBook($book_id){
        $sql = "DELETE FROM book WHERE book_id = :book_id";
        $query = $this->db->connect()->prepare($sql);
        $query->bindParam(":book_id", $book_id);
        return $query->execute();
    }

    /**
     * Searches for books by a keyword in the title or author.
     * @param string $keyword The term to search for.
     */
    public function searchBook($keyword) {
        $sql = "SELECT b.*, g.genre_name 
                FROM book b 
                LEFT JOIN genre g ON b.genre_id = g.id
                WHERE b.title LIKE :keyword OR b.author LIKE :keyword
                ORDER BY b.title ASC";

        $query = $this->db->connect()->prepare($sql);
        $like = "%$keyword%";
        $query->bindParam(":keyword", $like, PDO::PARAM_STR);
        
        if($query->execute()) {
            return $query->fetchAll(PDO::FETCH_ASSOC);
        }

        return [];
    }

    /**
     * Checks if a book with a given title already exists.
     * @param string $title The title to check.
     * @return bool True if the book exists, false otherwise.
     */
    public function isBookExist($title){
        $sql ="SELECT COUNT(*) as total FROM book WHERE title = :title";
        $query = $this->db->connect()->prepare($sql);
        $query->bindParam(":title", $title);
        
        if ($query->execute()){
            $record = $query->fetch();
            return $record && $record["total"] > 0;
        }

        return false;
    }
    
     
    public function getGenre(){
        $sql = "SELECT * FROM genre ORDER BY genre_name ASC";
        $query  = $this->db->connect()->prepare($sql);
        
        if ($query->execute()) {
            return $query->fetchAll(PDO::FETCH_ASSOC);
        }

        return []; 
    }
}