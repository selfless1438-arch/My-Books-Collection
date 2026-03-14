<?php
include 'db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $author = $_POST['author'] ?? '';
    $file = $_FILES['book'] ?? null;

    if (!$title || !$author || !$file) {
        echo "Missing required fields.";
        exit;
    }

    $targetDir = "files/";
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true);
    }

    $fileName = basename($file['name']);
    $targetFile = $targetDir . $fileName;

    $fileType = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    if ($fileType !== "pdf") {
        echo "Only PDF files are allowed.";
        exit;
    }

    if (move_uploaded_file($file["tmp_name"], $targetFile)) {
        $stmt = $conn->prepare("INSERT INTO books_list (book_title, book_author, path) VALUES (?,?,?)");
        $stmt->bind_param("sss", $title, $author, $targetFile);
        if ($stmt->execute()) {
            echo "✅ Uploaded Successfully  ";
        } else {
            echo "File Moved But Not Added To Database";
        }
    } else {
        echo "❌ Error uploading file.";
    }
} else {
    echo "Invalid request.";
}
?>