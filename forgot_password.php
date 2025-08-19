<?php
session_start();
include 'connect.php';

// Include 3 file PHPMailer
require './phpMailer/PHPMailer.php';
require './phpMailer/SMTP.php';
require './phpMailer/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);

    // Kiểm tra email tồn tại trong DB
    $stmt = $conn->prepare("SELECT username FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        // Lưu email vào session để xác định tài khoản reset
        $_SESSION['email'] = $email;

        // Tạo OTP 6 số
        $otp = rand(100000, 999999);
        $expiry = date("Y-m-d H:i:s", strtotime("+10 minutes"));

        // Lưu OTP vào DB
        $stmt2 = $conn->prepare("UPDATE users SET reset_otp=?, otp_expiry=? WHERE email=?");
        $stmt2->bind_param("sss", $otp, $expiry, $email);
        $stmt2->execute();

        // Gửi OTP qua email
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'komikafevietnam@gmail.com'; // Thay bằng email của bạn
            $mail->Password   = 'ufwx prnh mqxx fdcm';        // App password nếu Gmail
            $mail->SMTPSecure = 'tls';
            $mail->Port       = 587;

            $mail->setFrom('komikafevietnam@gmail.com', 'Website');
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = 'no-reply';
            $mail->Body    = "Vui lòng sử dụng mã OTP dưới đây để xác thực thông tin đăng kí email của bạn: <b>$otp</b>. Hết hạn sau 10 phút.";

            $mail->send();

            // Chuyển sang trang nhập OTP
            header("Location: otp.html");
            exit;

        } catch (Exception $e) {
            echo "Lỗi gửi email: {$mail->ErrorInfo}";
        }

    } else {
        echo "Email không tồn tại!";
    }
}
?>
