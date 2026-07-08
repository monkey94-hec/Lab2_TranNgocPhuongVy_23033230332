<?php
spl_autoload_register(function ($class) {
    $file = __DIR__ . '/' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($file)) require $file;
    else echo "<b style='color:red;'>[Lỗi]</b> Không tìm thấy: {$file}<br>";
});

use App\Student;
?>

<h3>HỆ THỐNG QUẢN LÝ SINH VIÊN</h3>
<form method="POST">
    <input type="text" name="ten" placeholder="Họ và tên..." value="Trần Ngọc Phương Vy" required>
    <input type="number" name="tuoi" placeholder="Tuổi..." value="21" required>
    <input type="text" name="mssv" placeholder="Mã số sinh viên..." value="2033230332" required>
    <button type="submit">Thêm Sinh Viên</button>
</form>
<hr>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (class_exists('App\Student')) {
        $sv = new Student($_POST['ten'], $_POST['tuoi'], $_POST['mssv']);
        $sv->info();
    }
}
?>