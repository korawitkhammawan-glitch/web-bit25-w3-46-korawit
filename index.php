<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game Store - Dashboard</title>
    <style>
        /* กำหนดสไตล์ธีม ดำ-ทอง */
        body {
            background-color: #121212; /* สีดำโทนสบายตา ไม่มืดสนิทเกินไป */
            background-image: radial-gradient(circle at 15% 10%, rgba(212,175,55,0.06) 0%, transparent 40%),
                               radial-gradient(circle at 85% 90%, rgba(212,175,55,0.05) 0%, transparent 40%);
            color: #e0e0e0; /* สีตัวอักษรขาวนวล */
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 40px 20px;
            min-height: 100vh;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-8px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ส่วนหัวและปุ่มลิงก์ */
        .header-actions {
            text-align: right; /* ย้ายปุ่มไปฝั่งขวาให้ดูเป็นระเบียบเหมือนเว็บจริง */
            margin-bottom: 30px;
        }

        .btn-gold {
            display: inline-block;
            padding: 12px 28px;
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
            color: #d4af37; /* หัวข้อสีทองทองคำขาว */
            border-left: 4px solid #d4af37;
            padding-left: 15px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
            text-shadow: 0 0 12px rgba(212,175,55,0.25);
        }

        

        /* ตกแต่งตารางใหม่หมดจดลบเส้นขอบหนาๆ แบบเดิมออก */
        .custom-table {
            width: 100%;
            border-collapse: collapse;
            background-color: #1a1a1a;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 8px 24px rgba(0,0,0,0.5), 0 0 0 1px rgba(212,175,55,0.08);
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

        .custom-table tbody tr:last-child td {
            border-bottom: none;
        }

        /* ไฮไลท์แถวเมื่อเมาส์ชี้ */
        .custom-table tbody tr {
            transition: background-color 0.2s ease;
        }

        .custom-table tbody tr:hover {
            background-color: #222222;
        }

        /* จัดการรูปภาพปกเกมให้ดูมีมิติ */
        .game-img {
            width: 140px;
            height: auto;
            border-radius: 6px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.4);
            border: 1px solid #333;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .game-img:hover {
            transform: scale(1.05); /* รูปขยายใหญ่ขึ้นเล็กน้อยเมื่อชี้ */
            box-shadow: 0 6px 16px rgba(212,175,55,0.25);
        }

        .price-tag {
            color: #ffdb4d; /* สีราคาให้เด่นขึ้นมานิดนึง */
            font-weight: bold;
        }

        .custom-table tbody tr:hover span[style*="border: 1px solid #444"] {
            border-color: #d4af37;
            box-shadow: 0 0 10px rgba(212,175,55,0.3);
        }

        footer {
            text-align: center;
            margin-top: 30px;
            font-size: 12px;
            color: #555;
            letter-spacing: 0.5px;
        }
    </style>
</head>
<body>

    <div class="container">

        <div class="header-actions">
            <a href="game_type.php" class="btn-gold">
                จัดการประเภทเกม 
            </a>
        </div>

        <h2>เกมทั้งหมด</h2>

        <?php
        // เปิดการแสดง Error ของ PHP
        error_reporting(E_ALL);
        ini_set('display_errors', 1);
        ini_set('display_startup_errors', 1);

        include 'action/connect.php';

        // คิวรีข้อมูลจากตาราง games
        $sql = "SELECT * FROM games";
        $resutl = mysqli_query($con, $sql);
        ?>

        <table class="custom-table">
            <thead>
                <tr>
                    <th>รหัสเกม</th>
                    <th>ชื่อเกม</th>
                    <th>ราคา</th>
                    <th style="width: 180px;">ภาพปก</th>
                    <th>ประเภท</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($resutl && mysqli_num_rows($resutl) > 0) {
                    foreach($resutl as $game){
                        ?>
                        <tr>
                            <td><span style="color: #888;">#</span><?= $game["game_id"] ?></td>
                            <td style="font-weight: 500; color: #fff;"> <?= $game["game_name"] ?> </td>
                            <td><span class="price-tag"><?= number_format($game["game_price"]) ?></span> บาท</td>
                            <td> 
                                <img src="<?= $game["game_cover"] ?>" class="game-img" alt="Cover">
                            </td>
                            <td> 
                                <span style="background: #2a2a2a; padding: 4px 10px; border-radius: 4px; border: 1px solid #444; color: #d4af37;">
                                    <?= $game["type_id"] ?>
                                </span>
                            </td>
                        </tr>
                        <?php
                    }
                } else {
                    echo "<tr><td colspan='5' style='text-align:center; color:#888;'>ไม่มีข้อมูลเกมในระบบ</td></tr>";
                }
                ?>
            </tbody>
        </table>

        <footer>Game Store © 2026</footer>

    </div>
    
</body>
</html>