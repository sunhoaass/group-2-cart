<nav>
<ul>
<li><a href="index.php">Home (All Products)</a></li>
<?php
// ตัวแปร $categories_result ต้องถูก query มาจากหน้าที่เรียก include
if (isset($categories_result)) {
mysqli_data_seek($categories_result, 0); // รีเซ็ต pointer
while ($cat = mysqli_fetch_assoc($categories_result)) {
echo '<li><a href="category.php?id=' . $cat['id'] . '">' . htmlspecialchars($cat['name']) . '</a></li>';
}
}
?>
<li><a href="admin/index.php" target="_blank">Admin Login</a></li>
</ul>
</nav>