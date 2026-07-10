<!DOCTYPE html>
<html>

<body>
    <input type="number" id="age" placeholder="Nhập tuổi">
    <button onclick="checkAge()">Kiểm tra</button>
    <p id="result"></p>

    <script> 
        function checkAge() { // hàm check số tuổi
            let age = document.getElementById("age").value; //gán biến tuổi
            if (age >= 18) {// lập điều kiện
                document.getElementById("result").innerText = "Bạn đã đủ tuổi";

            } else {
                document.getElementById("result").innerText = "Bạn chưa đủ tuổi";
            }
        }
    </script>
</body>

</html>