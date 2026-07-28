<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test1</title>
    <style>
        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            /* font-family: Arial, sans-serif; */

        }

          body {
            background-color: #f8f9fa;
            padding: 20px;
        }

        nav{
            background-color: #0d2862;
            
        }

        /* css flex: cha/con */
        nav ul{
            display: flex;
            list-style-type: none
        }

        nav ul li{
            flex: 1;
        }

        nav a{
            text-decoration: none;
            color: white;
            display: block;
            text-align: center;
            padding:15px 20px;
            
        }
          .s1 {
            max-width: 600px;
            margin: 40px auto;
            background-color: #ffffff;
            padding: 20px;
            border-radius: 15px;
        }


        .s1 ul{
            list-style-type: none;
        }

        .s1 ul li{
            background-color: #eaf2ff;
            margin: 10px 0;
            padding: 10px;
            border-radius: 10px;
            border-left:5px solid blue;
        }
        .s1 h3{
            text-align: center;

            color: blue;
        }
    </style>
</head>
<body>
    <!-- khai bao mang -->
     <?php
     $menus = ["Trang chủ", "Tin tức", "Liên hệ","Giới thiệu"];

     $subjects = ["HTML", "CSS", "JavaScript", "PHP", "MySQL"];
    ?>

    <nav>
        <ul>
            <?php foreach ($menus as $item) { ?>
            <li><a href="#"><?= $item?></a></li>
            <?php }?>
        </ul>
    </nav>
    
    <section class="s1">
        <h3>Danh sách ngôn ngữ sử dụng trong môn học</h3>
        <ul>
            <?php foreach ($subjects as $item) {?>
              <li><?= $item?></li>
            <?php } ?>
        </ul>
    </section>
</body>
</html>


<!--  Khai báo mảng nhiều chiều chứa danh sách sinh viên -->
<?php
$students = [
    [1, "SV001", "Nguyễn Văn An", "Nam", "CNTT1"],
    [2, "SV002", "Trần Thị Bình", "Nữ", "CNTT2"],
    [3, "SV003", "Lê Văn Cường", "Nam", "CNTT1"],
    [4, "SV004", "Phạm Thị Dung", "Nữ", "CNTT3"]
];
?>

<!--  Thẻ section class s2 bao quanh bảng -->
<section class="s2">
    <h3>Danh sách sinh viên</h3>
    
    <!-- Tạo bảng hiển thị -->
    <table  border="1">
        <tr>
            <th>STT</th>
            <th>Mã sinh viên</th>
            <th>Họ và tên</th>
            <th>Giới tính</th>
            <th>Lớp</th>
        </tr>

        <?php foreach ($students as $sv) { ?>
            <tr>
                <td><?php echo $sv[0]; ?></td>
                <td><?php echo $sv[1]; ?></td>
                <td><?php echo $sv[2]; ?></td>
                <td><?php echo $sv[3]; ?></td>
                <td><?php echo $sv[4]; ?></td>
            </tr>
        <?php } ?>
    </table>
</section>

<!--   CSS  -->
<style>
    .s2 {
        width: 600px;
        margin: 20px auto;
        padding: 20px;
        background-color: white;
    }

    .s2 table {
        width: 100%;
        border-collapse: collapse;
        text-align: center;
    }

    .s2 th {
        background-color: #2563eb;
        color: white;
        padding: 10px;
        border: 1px solid #ddd;

    }

    .s2 td {
        padding: 8px;
        border: 1px solid #ddd;
    }

</style>




