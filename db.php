<?php
$conn = mysqli_connect('localhost', 'root', '', 'books_collection');
if (!$conn) {
    echo "Connection Failed:" . mysqli_connect_error();
}

?>