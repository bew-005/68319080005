<?php
  include_once 'connect.php';
  $username = $_POST['username'];
  $password = $_POST['password'];
  $sql = "select * from member where username='$username' AND password='$password'";//สร้างประโยคคำสั่งภาษา SQL
  $result = mysqli_query($con,$sql);//คิวรี่
  $row=mysqli_fetch_assoc($result);//แยกข้อมูลออกเป็นคอลัมน์
  $num=mysqli_num_rows($result);//นับจำนวนแถวที่ select มาได้
  if($num == 1){
    echo "<script>alert('login สำเร็จ')</script>";
  }else{
    echo "<script>alert('username หรือ password ผิดพลาด');window.history.back();</script>";
  }
?>   