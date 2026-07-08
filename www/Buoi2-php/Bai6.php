<form method="POST">
    <input type="number" name="tien" required placeholder="Nhập số tiền...">
    <button name="hd" value="nap">Nạp</button> 
    <button name="hd" value="rut">Rút</button>
</form><hr>
<?php
class BankAccount {
    public $stk, $ten, $soDu;

    public function __construct($stk, $ten, $soDu = 0) {
        $this->stk = $stk; $this->ten = $ten; $this->soDu = $soDu;
    }

    public function deposit($tien) {
        if ($tien > 0) { $this->soDu += $tien; echo "Nạp thành công: " . number_format($tien) . " VNĐ<br>"; }
    }

    public function withdraw($tien) {
        if ($tien > 0 && $tien <= $this->soDu) { $this->soDu -= $tien; echo "Rút thành công: " . number_format($tien) . " VNĐ<br>"; }
        else echo "Rút thất bại (không đủ tiền hoặc sai cú pháp)!<br>";
    }

    public function showBalance() {
        echo "<b>Chủ thẻ:</b> {$this->ten} | <b>STK:</b> {$this->stk} | <b>Số dư:</b> " . number_format($this->soDu) . " VNĐ<br>";
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $acc = new BankAccount("987654321", "Phương Vy", 500000);
    $tien = floatval($_POST['tien']);
    
    // Gọi lệnh nạp/rút siêu tốc bằng toán tử 3 ngôi
    $_POST['hd'] == 'nap' ? $acc->deposit($tien) : $acc->withdraw($tien);
    $acc->showBalance();
}
?>