<?php 
include 'connect_db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    $file_type = $_POST['file_type'];
    $release_date = $_POST['release_date'];
    $pages = $_POST['pages'];
    $cover_image = $_POST['cover_image']; // ✅ รับ URL ตรงๆ

    $sql = "INSERT INTO books (title, author, price, description, file_type, release_date, pages, cover_image) 
            VALUES ('$title','$author','$price','$description','$file_type','$release_date','$pages','$cover_image')";
    if ($conn->query($sql)) {
        header("Location: index.php");
        exit;
    } else {
        echo "❌ Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>➕ เพิ่มหนังสือ</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container" style="padding:40px;">
    <h2>➕ เพิ่มหนังสือใหม่</h2>
    <form method="post" class="book-form">
        <input type="text" name="title" placeholder="ชื่อหนังสือ" required><br>
        <input type="text" name="author" placeholder="ผู้แต่ง" required><br>
        <input type="number" name="price" step="0.01" placeholder="ราคา" required><br>
        <textarea name="description" placeholder="รายละเอียดหนังสือ"></textarea><br>
        <input type="text" name="file_type" placeholder="ประเภทไฟล์ (PDF, ePub, ฯลฯ)"><br>
        <input type="date" name="release_date" required><br>
        <input type="number" name="pages" placeholder="จำนวนหน้า"><br>
        <input type="url" name="cover_image" placeholder="ลิงก์รูปปกหนังสือ (https://...)" required><br><br>

        <button type="submit" class="btn-primary">💾 บันทึก</button>
        <a href="delete_book.php" class="btn-danger" style="margin-left:15px;">🗑️ ไปหน้าลบหนังสือ</a>
    </form>
</div>
</body>
</html>
