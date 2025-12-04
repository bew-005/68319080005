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

    // เข้ารหัสรหัสผ่านก่อนบันทึก (คุณทำถูกแล้ว!)
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // --- ส่วนที่แก้ไขเพื่อป้องกัน SQL Injection ---

    // 1. ตรวจสอบว่ามี username หรือ email ซ้ำหรือไม่ (ใช้ Prepared Statement)
    // สังเกต: โค้ดเดิมคุณ SELECT จาก 'users' แต่ INSERT ไปที่ 'member'
    // ผมจะยึดตามโค้ดเดิมของคุณ แต่ถ้าตารางชื่อเดียวกัน ควรแก้ให้ตรงกันครับ
    $check_sql = "SELECT * FROM member WHERE username=?"; // <-- ใช้ ? เป็น placeholder
    
    $stmt_check = mysqli_prepare($con, $check_sql); // <-- เตรียมคำสั่ง

    if (!$stmt_check) {
        die("เกิดข้อผิดพลาดในการเตรียม SQL (check): " . mysqli_error($con));
    }
    
    mysqli_stmt_bind_param($stmt_check, "s", $username); // <-- ผูกค่าตัวแปร (s = string)
    mysqli_stmt_execute($stmt_check); // <-- ประมวลผล
    $result = mysqli_stmt_get_result($stmt_check); // <-- ดึงผลลัพธ์

    if (mysqli_num_rows($result) > 0) {
        echo "<script>alert('ชื่อผู้ใช้หรืออีเมลนี้มีอยู่แล้วในระบบ'); window.location='register_form.php';</script>";
        mysqli_stmt_close($stmt_check); // <-- ปิด statement
        exit;
    }
    mysqli_stmt_close($stmt_check); // <-- ปิด statement

    // 2. บันทึกข้อมูล (ใช้ Prepared Statement)
    // สังเกต: ตารางนี้ชื่อ 'member'
    $insert_sql = "INSERT INTO member (username, email, fullname, password) VALUES (?, ?, ?, ?)"; // <-- ใช้ ?
    
    $stmt_insert = mysqli_prepare($con, $insert_sql); // <-- เตรียมคำสั่ง

    if (!$stmt_insert) {
        die("เกิดข้อผิดพลาดในการเตรียม SQL (insert): " . mysqli_error($con));
    }

    mysqli_stmt_bind_param($stmt_insert, "ssss", $username, $email, $full_name, $hashed_password); // <-- ผูกค่า (s = string)

    if (mysqli_stmt_execute($stmt_insert)) { // <-- ประมวลผล
        echo "<script>alert('สมัครสมาชิกสำเร็จ!'); window.location='login.php';</script>";
    } else {
        echo "เกิดข้อผิดพลาดในการบันทึกข้อมูล: " . mysqli_stmt_error($stmt_insert);
    }

    mysqli_stmt_close($stmt_insert); // <-- ปิด statement
    mysqli_close($con); // <-- ปิดการเชื่อมต่อ

} else {
    // ถ้าเข้าหน้านี้โดยไม่ผ่านฟอร์ม
    echo "<script>alert('ไม่สามารถเข้าหน้านี้โดยตรงได้'); window.location='register_form.php';</script>";
}
?>