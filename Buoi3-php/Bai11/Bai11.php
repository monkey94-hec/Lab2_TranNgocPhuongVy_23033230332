<?php
// BACKEND: Giả lập API trả về JSON
if (isset($_GET['api'])) {
    header('Content-Type: application/json');
    // Random số để bạn thấy nó có cập nhật thực sự
    echo json_encode([
        ['NgoaiTe' => 'USD (Đô la Mỹ)', 'Mua' => rand(25000, 25500), 'Ban' => rand(25500, 26000)],
        ['NgoaiTe' => 'EUR (Đồng Euro)', 'Mua' => rand(27000, 27500), 'Ban' => rand(27500, 28000)],
        ['NgoaiTe' => 'JPY (Yên Nhật)', 'Mua' => rand(160, 170), 'Ban' => rand(170, 180)]
    ]);
    exit;
}
?>

<h3>TỶ GIÁ NGOẠI TỆ (Cập nhật tự động)</h3>
<p id="time" style="color:red;"></p>
<table border="1" cellpadding="5">
    <thead><tr><th>Ngoại tệ</th><th>Giá mua</th><th>Giá bán</th></tr></thead>
    <tbody id="tableBody"></tbody>
</table>

<script>
    function loadTyGia() {
        // Gọi thẳng vào file này nhưng thêm ?api=1 để kích hoạt PHP Backend
        fetch('Bai11.php?api=1')
        .then(res => res.json())
        .then(data => {
            let html = '';
            data.forEach(item => {
                html += `<tr><td>${item.NgoaiTe}</td><td>${item.Mua}</td><td>${item.Ban}</td></tr>`;
            });
            document.getElementById('tableBody').innerHTML = html;
            
            // In ra giờ cập nhật
            let now = new Date();
            document.getElementById('time').innerText = "Cập nhật lúc: " + now.toLocaleTimeString();
        });
    }

    // Tải lần đầu tiên
    loadTyGia();
    
    // Cài đặt lặp lại mỗi 10 phút (600,000 milliseconds)
    // Bạn có thể đổi số 600000 thành 2000 (2 giây) để test thử nó nhảy số cho nhanh nhé!
    setInterval(loadTyGia, 600000); 
</script>