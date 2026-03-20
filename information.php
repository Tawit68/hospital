<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php include "connect.php";
    session_start(); ?> /
    <!-- รียกไฟล์เชื่อมฐานข้อมูล (มี $conn) -->

    <h2> รายชื่อคนไข้</h2>
    <!-- แสดงหัวข้อหน้า -->

    <table border="1">
        <tr>
            <th>ชื่อคนไข้</th>
            <th>วันที่จองเข้ารับรักษา</th>
            <th>รหัสคิว</th>
        </tr>

        <?php
        $result = $conn->query("SELECT Customer.FirstName_LastName, reservation.Date_of_booking_for_treatment, queue.QueueID
FROM `reservation` 
INNER JOIN customer ON reservation.CustomerID = customer.CustomerID
INNER JOIN queue ON reservation.QueneID = queue.QueueID
WHERE 1");
        // สั่ง SQL ไปที่ database เอาข้อมูลจากตาราง food ทั้งหมด

        while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
            // fetch() → ดึงข้อมูลทีละแถวPDO::FETCH_ASSOC → ดึงแบบ associative array
        ?>
            <tr>
                <td><?= $row['FirstName_LastName'] ?></td>
                <td><?= $row['Date_of_booking_for_treatment'] ?></td>
                <td><?= $row['QueueID'] ?></td>
                <!-- echo แบบสั้นแสดงชื่อเมนู + ราคา -->
                <td>
                    <form method="POST" action="index.php">
                        <input type="hidden" name="FirstName_LastName" value="<?= $row['FirstName_LastName'] ?>">
                        <button name="add">เพิ่ม</button>
                    </form>
                    <!-- ส่งข้อมูลไป cart.phpส่ง FoodID แบบ hidden -->
                </td>
            </tr>
        <?php } ?>
        <!-- จบ while loop -->
    </table>

    <br>
    <a href="index.php"> ดูรายชื่อคนไข้</a>



</body>

</html>