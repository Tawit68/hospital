<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-F3w7mX95PdgyTmZZMECAngseQB83DfGTowi0iMjiWaeVhAn4FJkqJByhZMI3AhiU" crossorigin="anonymous">
    <title>67 CRUD Customer Information 67</title>
</head>

<body>
    <div class="hospital">
        <div class="row">
            <div class="col-md-12"> <br>
                <h3>รายชื่อคนไข้ <a href="information.php" class="btn btn-info float-end">+เพิ่มข้อมูล</a> </h3>
                <table class="table table-striped  table-hover table-responsive table-bordered">
                    <thead align="center">
                        <tr>
                            <th width="20%">วันที่จองเข้ารับรักษา</th>
                            <th width="15%">รหัสคิว</th>
                            <th width="25%">ชื่อ-นามสกุล</th>
                            <th width="20%">เพศ</th>
                            <th width="20%">ภาพผู้ป่วย</th>
                            <th width="20%">สถานะคิว</th>

                            <th width="5%">แก้ไข</th>
                            <th width="5%">ลบ</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        //https://pad.riseup.net/p/np-db-keep

                        $sql =
                            $stmt = $conn->prepare($sql);

                        foreach ($result as $r) { ?>
                            <tr>
                                <td><?= $r['Date_of_booking_for_treatment'] ?></td>
                                <td><?= $r['Firstname_Lastname'] ?></td>
                                <td><?= $r['QueueID'] ?></td>
                                <td><?= $r['Sex'] ?></td>
                                <td><?= $r['Patient_pictiure'] ?></td>
                                <td><?= $r['Queue_status'] ?></td>
                                <td><a href="updateCustomerForm.php?CustomerID=<?= $strCustomerID             ?>" class="btn btn-warning btn-sm">แก้ไข</a></td>
                                <td><a href="deleteCustomer.php?CustomerID=<?= $r['CustomerID'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('ยืนยันการลบข้อมูล !!');">ลบ</a></td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>