<?php
include 'auth.php';
$name = '';
$id = 0;
$is_edit = false;
$error = '';
// --- (Check for Update Mode) ---
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
$id = (int)$_GET['id'];
$is_edit = true;
$stmt = mysqli_prepare($db, "SELECT name FROM categories WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$category = mysqli_fetch_assoc($result);
if (!$category) {
header("location: categories.php");
exit;
}
$name = $category['name'];
}
// --- (Handle Form Submission - Create & Update) ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
$name = $_POST['name'];
$id = (int)$_POST['id'];
if (empty($name)) {
$error = "Category name is required.";
}
 else {
if ($id > 0) { // Update Mode
$stmt = mysqli_prepare($db, "UPDATE categories SET name = ? WHERE id = ?");
mysqli_stmt_bind_param($stmt, "si", $name, $id);
} else { // Create Mode
$stmt = mysqli_prepare($db, "INSERT INTO categories (name) VALUES (?)");
mysqli_stmt_bind_param($stmt, "s", $name);
}
if (mysqli_stmt_execute($stmt)) {
header("location: categories.php?success=true");
exit;
} else {
$error = "Error saving category: " . mysqli_error($db);
}
}
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title><?php echo $is_edit ? 'Edit' : 'Add'; ?> Category</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>
<?php include 'admin_nav.php'; ?>
<div class="container">
<h2><?php echo $is_edit ? 'แก้ไข' : 'เพิ่ม'; ?>หมวดสินค้า</h2>
<?php if ($error) { ?>
<p class="error"><?php echo $error; ?></p>
<?php } ?>
<form action="category_form.php<?php echo $is_edit ? '?id=' . $id : ''; ?>" method="post">
<input type="hidden" name="id" value="<?php echo $id; ?>">
<div class="form-group">
<label for="name">ชื่อหมวดสินค้า</label>
<input type="text" name="name" id="name" value="<?php echo htmlspecialchars($name); ?>" required>
</div>
<div class="form-group">
<button type="submit" class="btn btn-primary">บันทึก</button>
<a href="categories.php" class="btn btn-secondary">ยกเลิก</a>
</div>
</form>
</div>
</body>
</html>
/admin/products.php
<?php
include 'auth.php';
// --- (Delete) ---
if (isset($_GET['delete_id']) && is_numeric($_GET['delete_id'])) {
$id_to_delete = (int)$_GET['delete_id'];
// 1. (ปรับปรุง) ดึง URL รูปภาพมาก่อนลบข้อมูล
$stmt_img = mysqli_prepare($db, "SELECT image_url FROM products WHERE id = ?");
mysqli_stmt_bind_param($stmt_img, "i", $id_to_delete);
mysqli_stmt_execute($stmt_img);
$result_img = mysqli_stmt_get_result($stmt_img);
$product = mysqli_fetch_assoc($result_img);
if ($product) {
// 2. (ปรับปรุง) ลบไฟล์รูปภาพออกจากเซิร์ฟเวอร์
$image_to_delete = $product['image_url'];
// ตรวจสอบว่าเป็นไฟล์ที่เราอัปโหลด (ไม่ใช่ placeholder)
if (!empty($image_to_delete) && strpos($image_to_delete, 'images/') === 0) {
if (file_exists('../' . $image_to_delete)) {
@unlink('../' . $image_to_delete); // @unlink จะพยายามลบไฟล์ ถ้าไม่เจอก็ไม่ error
}
}
}
// 3. ลบข้อมูลสินค้าออกจากฐานข้อมูล
$stmt = mysqli_prepare($db, "DELETE FROM products WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id_to_delete);
mysqli_stmt_execute($stmt);
header("location: products.php?deleted=true");
exit;
}
// --- (Read) ---
$result = mysqli_query(
$db,
"SELECT p.*, c.name AS category_name
FROM products p
JOIN categories c ON p.category_id = c.id
ORDER BY p.id DESC"
);
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>Manage Products</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>
<?php include 'admin_nav.php'; ?>
<div class="container">
<h2>จัดการสินค้า</h2>
<a href="product_form.php" class="btn btn-primary">เพิ่มสินค้าใหม</่ a>
<table>
<thead>
<tr>
<th>ID</th>
<th>ภาพสินค้า</th>
<th>ชื่อสินค้า</th>
<th>หมวดหมู่</th>
<th>ราคา</th>
<th>ด าเนินการ</th>
</tr>
</thead>
<tbody>
<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td>
<?php
// ตรรกะส าหรับแสดงผลรูปภาพ
// เนื่องจากไฟล์นี้อยู่ใน /admin/ แต่รูปอยู่ใน /images/
// เราจึงต้องใช้ ../ เพื่อถอยกลับไปที่ root ก่อน
$display_url = $row['image_url'];
if (strpos($display_url, 'images/') === 0) {
$display_url = '../' . $display_url;
}
?>
<img src="<?php echo htmlspecialchars($display_url); ?>"
alt="<?php echo htmlspecialchars($row['name']); ?>" class="product-thumb">
</td>
<td><?php echo htmlspecialchars($row['name']); ?></td>
<td><?php echo htmlspecialchars($row['category_name']); ?></td>
<td><?php echo number_format($row['price'], 2); ?></td>
<td>
<a href="product_form.php?id=<?php echo $row['id']; ?>">แก้ไข</a>
<a href="products.php?delete_id=<?php echo $row['id']; ?>" class="delete"
onclick="return confirm('Are you sure you want to delete this product?');">ลบ</a>
</td>
</tr>
<?php
} // end while
?>
</tbody>
</table>
</div>
</body>
</html>