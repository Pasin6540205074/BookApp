<?php 
session_start();
include 'connect_db.php';

if (!isset($_GET['id'])) {
    die("❌ ไม่พบหนังสือ");
}

$id = intval($_GET['id']);
$sql = "SELECT * FROM books WHERE id = $id";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $book = $result->fetch_assoc();
} else {
    die("❌ ไม่พบข้อมูลหนังสือ");
}

// ✅ ถ้ากดปุ่มซื้อ
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    $_SESSION['cart'][] = $book;

    header("Location: cart.php"); 
    exit;
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($book['title']); ?></title>
    <link href="style.css" rel="stylesheet"> <!-- ✅ ดึง style.css -->
</head>
<body>
    <div class="container">
        <div class="book-detail">
            <div class="book-image">
                <img src="<?php echo htmlspecialchars($book['cover_image']); ?>" 
                     alt="<?php echo htmlspecialchars($book['title']); ?>">
            </div>
            <div class="book-info">
                <h2><?php echo htmlspecialchars($book['title']); ?></h2>
                <p><b>ผู้แต่ง:</b> <?php echo htmlspecialchars($book['author']); ?></p>
                <p><b>รายละเอียด:</b> <?php echo htmlspecialchars($book['description']); ?></p>
                <p><b>ประเภทไฟล์:</b> <?php echo htmlspecialchars($book['file_type']); ?></p>
                <p><b>วันที่วางขาย:</b> <?php echo htmlspecialchars($book['release_date']); ?></p>
                <p><b>จำนวนหน้า:</b> <?php echo $book['pages']; ?> หน้า</p>
                <div class="book-price">฿<?php echo $book['price']; ?></div>
                <form method="post">
                    <button type="submit" name="add_to_cart" class="btn-primary">🛒 ซื้อเลย</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
