<?php
$file = 'todo.json';
if (!file_exists($file)) file_put_contents($file, '[]'); // Tạo file rỗng nếu chưa có

// XỬ LÝ BACKEND (Nhận AJAX từ JS)
if (isset($_POST['action'])) {
    $data = json_decode(file_get_contents($file), true);
    $act = $_POST['action'];
    
    if ($act == 'load') { /* Chỉ lấy dữ liệu */ }
    if ($act == 'add') $data[] = ['id' => time(), 'task' => $_POST['task'], 'done' => false];
    if ($act == 'del') $data = array_filter($data, fn($i) => $i['id'] != $_POST['id']);
    if ($act == 'toggle') foreach($data as &$i) if($i['id'] == $_POST['id']) $i['done'] = !$i['done'];
    
    $data = array_values($data); // Reset lại key của mảng
    file_put_contents($file, json_encode($data));
    echo json_encode($data);
    exit; // Dừng luồng PHP ở đây, không in giao diện HTML ra nữa
}
?>

<h3>TO-DO LIST </h3>
<input type="text" id="task" placeholder="Nhập công việc...">
<button style="backgroundcolor:lightblue" onclick="sendData('add')">Thêm</button>
<ul id="list"></ul>

<script>
    // Hàm gửi dữ liệu ngầm và vẽ lại danh sách
    function sendData(action, id = '', task = '') {
        if(action == 'add') task = document.getElementById('task').value;
        
        let formData = new FormData();
        formData.append('action', action);
        formData.append('id', id);
        formData.append('task', task);

        fetch('Bai10.php', { method: 'POST', body: formData })
        .then(res => res.json())
        .then(data => {
            let html = '';
            data.forEach(item => {
                let check = item.done ? 'checked' : '';
                let style = item.done ? 'text-decoration: line-through;' : '';
                html += `<li style="${style}">
                            <input type="checkbox" ${check} onclick="sendData('toggle', ${item.id})"> 
                            ${item.task} 
                            <button onclick="sendData('del', ${item.id})">Xóa</button>
                         </li>`;
            });
            document.getElementById('list').innerHTML = html;
            document.getElementById('task').value = ''; // Xóa ô nhập
        });
    }
    // Tải danh sách ngay khi mở web
    sendData('load');
</script>