<?php
include 'connect.php';

// ตรวจสอบว่ามีข้อมูลถูกส่งมาจากฟอร์มหรือไม่
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // รับค่าจากฟอร์มอย่างปลอดภัย
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $full_name = isset($_POST['full_name']) ? trim($_POST['full_name']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $confirm_password = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';

    // ตรวจสอบค่าว่าง
    if (empty($username) || empty($email) || empty($full_name) || empty($password) || empty($confirm_password)) {
        echo "<script>alert('กรุณากรอกข้อมูลให้ครบทุกช่อง'); window.location='register_form.php';</script>";
        exit;
    }

    // ตรวจสอบรหัสผ่านตรงกันไหม
    if ($password !== $confirm_password) {
        echo "<script>alert('รหัสผ่านและยืนยันรหัสผ่านไม่ตรงกัน'); window.location='register_form.php';</script>";
        exit;
    }

    // เข้ารหัสรหัสผ่านก่อนบันทึก
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // ตรวจสอบว่ามี username หรือ email ซ้ำหรือไม่
    $check = "SELECT * FROM users WHERE username='$username' OR email='$email'";
    $result = mysqli_query($conn, $check);

    if (!$result) {
        // ถ้า query ผิด แสดง error เพื่อ debug
        die("เกิดข้อผิดพลาดในคำสั่ง SQL: " . mysqli_error($conn));
    }

    if (mysqli_num_rows($result) > 0) {
        echo "<script>alert('ชื่อผู้ใช้หรืออีเมลนี้มีอยู่แล้วในระบบ'); window.location='register_form.php';</script>";
        exit;
    }

    // บันทึกข้อมูล
    $sql = "INSERT INTO users (username, email, full_name, password)
            VALUES ('$username', '$email', '$full_name', '$hashed_password')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('สมัครสมาชิกสำเร็จ!'); window.location='login_form.php';</script>";
    } else {
        echo "เกิดข้อผิดพลาดในการบันทึกข้อมูล: " . mysqli_error($conn);
    }

    mysqli_close($conn);
} else {
    // ถ้าเข้าหน้านี้โดยไม่ผ่านฟอร์ม
    echo "<script>alert('ไม่สามารถเข้าหน้านี้โดยตรงได้'); window.location='register_form.php';</script>";
}
?>
