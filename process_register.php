<?php
session_start();
if (isset($_POST['register'])) {
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $addr = $_POST['addr'];
    $cno = $_POST['cno'];
    $email = $_POST['email'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    $db = mysqli_connect('localhost', 'root', '', 'shop')
        or die('Error connecting to MySQL server.');
    $query = "SELECT UserID FROM user WHERE Username = '$username' or email = '$email' LIMIT 1";
    $result = mysqli_query($db, $query);

    if (mysqli_num_rows($result) == 0 && $fname!=null && $lname!=null && $cno!=null && $addr!=null && $email!=null && $username!=null && $password!=null) {
        $pass_hash = password_hash($password, PASSWORD_DEFAULT);
        // tạo tài khoản đã kích hoạt (status = 1), không cần xác thực email
        $newuser = "INSERT INTO user (Username, Password, Contact_No, Address, FName, LName, status, email)
                        VALUES ('$username', '$pass_hash', $cno, '$addr', '$fname', '$lname', 1, '$email')";
        if (mysqli_query($db, $newuser)) {
            header("location:login.php?success=1");
        } else {
            echo 'Error: ' . $newuser . '<br>' . mysqli_error($db);
        }
    } else if(mysqli_num_rows($result) == 0 && ($fname==null || $lname==null || $cno==null || $addr==null || $email==null || $username==null || $password==null)){
                header("location:register.php?err=3");
            }else{
                //username already exists!
                header("location:register.php?err=2");
            }
}
