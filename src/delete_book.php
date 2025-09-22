<?php
include 'connect_db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['book_id'])) {
    $book_id = intval($_POST['book_id']);
    $sql = "DELETE FROM books WHERE id = $book_id";
    if ($conn->query($sql)) {
        header("Location: delete_book.php?success=1");
        exit;
    } else {
        echo "❌ Error: " . $conn->error;
    }
}

$result = $conn->query("SELECT * FROM books");
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>🗑️ ลบหนังสือ</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container" style="padding:40px;">
    <h2>🗑️ จัดการลบหนังสือ</h2>

    <?php if (isset($_GET['success'])) { ?>
        <p style="color:green; font-weight:bold;">✅ ลบหนังสือสำเร็จ</p>
    <?php } ?>

    <table class="cart-table">
        <tr>
            <th>ปก</th>
            <th>ชื่อหนังสือ</th>
            <th>ผู้แต่ง</th>
            <th>ราคา</th>
            <th>ลบ</th>
        </tr>
        <?php
        if ($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "
                <tr>
                    <td><img src='".$row['cover_image']."' width='60'></td>
                    <td>".$row['title']."</td>
                    <td>".$row['author']."</td>
                    <td>฿".$row['price']."</td>
                    <td>
                        <form method='post' onsubmit=\"return confirm('คุณแน่ใจว่าต้องการลบหนังสือเล่มนี้?');\">
                            <input type='hidden' name='book_id' value='".$row['id']."'>
                            <button type='submit' class='btn-danger'>ลบ</button>
                        </form>
                    </td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='5'>❌ ไม่มีหนังสือในระบบ</td></tr>";
        }
        ?>
    </table>

    <!-- ✅ ปุ่มกลับหน้าหลัก -->
    <div style="margin-top:20px; text-align:center;">
        <a href="index.php" class="btn-primary">🏠 กลับหน้าหลัก</a>
    </div>
</div>
</body>
</html>
