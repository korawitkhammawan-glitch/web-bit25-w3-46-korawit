<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ประเภทเกม (Game Types)</title>
    <style>
        /* กำหนดสไตล์ธีม ดำ-ทอง เหมือนหน้าแรก */
        body {
            background-color: #121212; /* สีดำโทนพรีเมียม */
            color: #e0e0e0; /* สีตัวอักษรขาวนวล */
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 40px 20px;
        }

        .container {
            max-width: 800px; /* กระชับพื้นที่ตารางประเภทเกมให้พอดีสายตา */
            margin: 0 auto;
        }

        /* ส่วนหัวและปุ่มลิงก์ย้อนกลับ */
        .header-actions {
            text-align: left; /* จัดปุ่มให้อยู่ฝั่งซ้ายสำหรับปุ่มย้อนกลับ */
            margin-bottom: 30px;
        }

        .btn-gold {
            display: inline-block;
            padding: 10px 20px;
            background: linear-gradient(135deg, #d4af37 0%, #aa7c11 100%); /* ไล่เฉดสีทอง */
            color: #121212; /* ตัวหนังสือสีมืดตัดกับปุ่ม */
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            font-size: 15px;
            box-shadow: 0 4px 15px rgba(212, 175, 55, 0.2);
            transition: all 0.3s ease;
        }

        .btn-gold:hover {
            transform: translateY(-2px); /* เอฟเฟกต์ลอยขึ้นเมื่อชี้ */
            box-shadow: 0 6px 20px rgba(212, 175, 55, 0.4);
            background: linear-gradient(135deg, #f3e5ab 0%, #d4af37 100%);
        }

        h2 {
            color: #d4af37; /* หัวข้อสีทอง */
            border-left: 4px solid #d4af37;
            padding-left: 15px;
            margin-bottom: 25px;
        }

        /* ตกแต่งตารางใหม่ให้โมเดิร์น ไร้เส้นขอบโบราณ */
        .custom-table {
            width: 100%;
            border-collapse: collapse;
            background-color: #1a1a1a;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 8px 24px rgba(0,0,0,0.5);
        }

        .custom-table th {
            background-color: #262626;
            color: #d4af37; /* หัวตารางสีทอง */
            font-weight: 600;
            text-transform: uppercase;
            font-size: 14px;
            letter-spacing: 0.5px;
            padding: 16px;
            text-align: left;
            border-bottom: 2px solid #3a3a3a;
        }

        .custom-table td {
            padding: 16px;
            border-bottom: 1px solid #2a2a2a;
            font-size: 15px;
            vertical-align: middle;
        }

        /* ไฮไลท์แถวเมื่อเมาส์ชี้ */
        .custom-table tbody tr:hover {
            background-color: #222222;
        }

        .type-badge {
            background: #2a2a2a; 
            padding: 4px 12px; 
            border-radius: 4px; 
            border: 1px solid #444; 
            color: #ffdb4d;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <div class="container">

        <div class="header-actions">
            <a href="index.php" class="btn-gold">
                กลับไปหน้ารายการเกม
            </a>
        </div>
        <hr style="border-color: #2a2a2a; margin-bottom: 30px;">

        <h2>ประเภทเกม (Game Types)</h2>

        <?php
        // 1. เปิดแสดง Error สำหรับตรวจสอบการทำงาน
        error_reporting(E_ALL);
        ini_set('display_errors', 1);
        ini_set('display_startup_errors', 1);

        // 2. นำเข้าไฟล์เชื่อมต่อฐานข้อมูล
        include 'action/connect.php';

        // 3. ใช้คำสั่ง SQL ดึงข้อมูลจากตาราง game_types
        $sql = "SELECT * FROM game_types";
        $result = mysqli_query($con, $sql);
        ?>

        <table class="custom-table">
            <thead>
                <tr>
                    <th style="width: 30%;">type_id (รหัสประเภท)</th>
                    <th>type_name</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // วนลูปแสดงผลข้อมูลประเภทเกม
                if ($result && mysqli_num_rows($result) > 0) {
                    foreach($result as $type){
                        ?>
                        <tr>
                            <td><span style="color: #888;">#</span><?= htmlspecialchars($type["type_id"]) ?></td>
                            <td>
                                <span class="type-badge">
                                    <?= htmlspecialchars($type["type_name"]) ?>
                                </span>
                            </td>
                        </tr>
                        <?php
                    }
                } else {
                    echo "<tr><td colspan='2' style='text-align:center; color:#888;'>ไม่พบข้อมูลประเภทเกม</td></tr>";
                }
                ?>
            </tbody>
        </table>

    </div>

</body>
</html>