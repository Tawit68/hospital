</form>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php include "connect.php"; ?>
    <!-- //เรียกไฟล์ connect.php เข้ามาใช้ ในไฟล์นี้ต้องมี $conn = new mysqli(...) สําคัญ -->

    <?php
    if (isset($_POST['submit'])) { //เช็คว่า “มีการกดปุ่ม submit หรือยัง”
        $Date = $_POST['Date_of_booking_for_treatment'];  //รับค่าจาก input ใน form
        $Queue = $_POST['QueueID']; //รับค่าจาก input ใน form
        $ID = $_POST['ID_card']; //รับค่าจาก input ใน form

        $sql = "INSERT INTO customer VALUES ('$id','$fname','$lname','$phone','$address')"; //สร้างคำสั่ง SQL เพื่อเพิ่มข้อมูลลงตาราง customer
        $conn->query($sql);
        // //ใช้ $conn ส่งคำสั่ง SQL ไปที่ MySQL

        echo "เพิ่มสำเร็จ <a href='index.php'></a>"; // แสดงข้อความว่าเพิ่มสำเร็จ
    }
    ?>

    <form method="POST">
        <!-- // สร้างฟอร์มส่งข้อมูลแบบ POSTข้อมูลจะถูกส่งกลับมาหน้าเดิม -->
        <!-- name ต้องตรงกับ $_POST[...] -->
        วันที่: <input name="Date_of_booking_for_treatment"><br>
        รหัสคิว: <input name="Lastname"><br>
        บัตรประชาชน: <input name="Phonenumber"><br>
        <option> value="">-กรุณาเลือก</option>
        <option> value="">-1</option>
        <option> value="">-2</option>
        <button name="submit">บันทึก</button>
        <!-- <button name="submit">บันทึก</button> -->


</body>

</html>