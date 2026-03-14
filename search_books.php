<?php
include 'db.php'; // your DB connection
header("Content-Type: application/json");

$query = isset($_POST['query']) ? $_POST['query'] : '';

if ($query === '') {
    $sql = "SELECT * FROM books_list ORDER BY id DESC";
} else {
    $query = $conn->real_escape_string($query);
    $sql = "SELECT * FROM books_list WHERE book_title LIKE '%$query%' OR book_author LIKE '%$query%'";
}

$result = $conn->query($sql);
$books = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $books[] = [
            'title' => $row['book_title'],
            'author' => $row['book_author'],
            'file' => $row['path']
        ];
    }
}

echo json_encode($books);
?>