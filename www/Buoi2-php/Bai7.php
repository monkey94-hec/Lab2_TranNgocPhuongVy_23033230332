<form method="POST">
    <input type="text" name="ten" placeholder="Tên sách..." required>
    <input type="text" name="tg" placeholder="Tác giả..." required>
    <input type="number" name="gia" placeholder="Giá tiền..." required>
    <input type="number" step="0.1" name="size" placeholder="Dung lượng MB (Nếu có)">
    
    <select name="loai">
        <option value="book">Sách Giấy (Không tải được)</option>
        <option value="ebook">Ebook (Tải được)</option>
    </select>
    
    <button type="submit">Thêm Sách</button>
</form>
<hr>
<h3>HỆ THỐNG THÊM SÁCH VÀO THƯ VIỆN</h3>

<?php
interface Downloadable { public function download(); }

class Book {
    public $ten, $tg, $gia;
    public function __construct($t, $a, $g) { $this->ten = $t; $this->tg = $a; $this->gia = $g; }
    public function info() { echo " <b>{$this->ten}</b> - {$this->tg} (" . number_format($this->gia) . " VNĐ)"; }
}

class Ebook extends Book implements Downloadable {
    public $size;
    public function __construct($t, $a, $g, $s) { parent::__construct($t, $a, $g); $this->size = $s; }
    public function info() { parent::info(); echo " |  {$this->size}MB"; }
    public function download() { echo "<br> Đang tải file: {$this->ten}.pdf ({$this->size}MB)... Xong!"; }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($_POST['loai'] == 'ebook') {
        $dungLuong = floatval($_POST['size']);
        $sach = new Ebook($_POST['ten'], $_POST['tg'], $_POST['gia'], $dungLuong);
        $sach->info();
        $sach->download();
    } 
    else {
        $sach = new Book($_POST['ten'], $_POST['tg'], $_POST['gia']);
        $sach->info();
    }
}
?>