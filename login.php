<?php
    include 'connect.php';
    if($_SERVER["REQUEST_METHOD"]=="POST"){
        $username =trim($_POST['username']);
        $password =trim($_POST['password']);
        $sql = $conn->prepare("SELECT password from users WHERE username=?");
        $sql->bind_param('s',$username);//gán giá trị thực tế vào các dấu ? trong câu lệnh SQL.
        $sql->execute(); //Thực thi câu lệnh SQL đã chuẩn bị với giá trị username đã gán.
        $result =$sql->get_result();
        if($row = $result->fetch_assoc()){
            if(password_verify($password,$row['password'])){
                echo "Dang nhap thanh cong";
            }else{
                echo"Sai tai khoan hoac mat khau";
            }
        }else{
            echo "Tai khoan khong ton tai";
        }
    }
?>