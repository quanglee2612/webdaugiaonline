<?php
$password = "admin123"; // đổi thành mật khẩu bạn muốn
echo password_hash($password, PASSWORD_BCRYPT);
?>