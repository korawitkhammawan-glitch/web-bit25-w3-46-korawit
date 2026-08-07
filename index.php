<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game Store - Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        /* สไตล์ Apple Light / iOS Minimal */
        body {
            background-color: #f5f5f7;
            color: #1d1d1f;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "SF Pro Display", "SF Pro Text", "Helvetica Neue", Helvetica, Arial, sans-serif;
            margin: 0;
            padding: 0 0 50px 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            -webkit-font-smoothing: antialiased;
        }

        /* --- Navbar Style (สเปกสลิมกระชับ 48px) --- */
        .navbar {
            width: 100%;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(0, 0, 0, 0.06);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 40px;
            height: 48px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar-brand {
            font-size: 15px;
            font-weight: 600;
            color: #1d1d1f;
            text-decoration: none;
            letter-spacing: -0.2px;
        }

        .navbar-menu {
            display: flex;
            align-items: center;
            gap: 28px;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .navbar-menu a {
            text-decoration: none;
            color: #1d1d1f;
            font-size: 13px;
            font-weight: 400;
            transition: opacity 0.15s ease;
        }

        .navbar-menu a:hover {
            opacity: 0.6;
        }

        .navbar-menu a.active {
            font-weight: 600;
        }

        /* ปุ่ม + เพิ่มเกมใหม่ สไตล์ Pill Button */
        .btn-add-nav {
            background-color: #0071e3;
            color: #ffffff !important;
            padding: 6px 16px;
            border-radius: 980px;
            font-size: 13px !important;
            font-weight: 500 !important;
            display: inline-flex;
            align-items: center;
            transition: background-color 0.15s ease, transform 0.15s ease !important;
        }

        .btn-add-nav:hover {
            background-color: #0077ed;
            opacity: 1 !important;
            transform: scale(1.02);
        }

        .btn-add-nav:active {
            transform: scale(0.98);
        }

        /* --- Main Content Container --- */
        .container {
            width: 100%;
            max-width: 1000px;
            margin: 40px auto 0 auto;
            padding: 0 20px;
            box-sizing: border-box;
            animation: fadeIn 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ส่วนหัวเรื่อง */
        .header-actions {
            margin-bottom: 24px;
        }

        h2 {
            color: #1d1d1f;
            font-size: 26px;
            font-weight: 600;
            letter-spacing: -0.5px;
            margin: 0;
        }

        /* กรอบตารางสไตล์ iOS Card */
        .table-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 16px;
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.04);
            border: 1px solid rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .custom-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .custom-table th {
            background-color: rgba(250, 250, 252, 0.8);
            color: #86868b;
            font-weight: 500;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 16px 20px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.08);
        }

        .custom-table td {
            padding: 18px 20px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.06);
            font-size: 14px;
            vertical-align: middle;
        }

        .custom-table tbody tr:last-child td {
            border-bottom: none;
        }

        .custom-table tbody tr {
            transition: background-color 0.15s ease;
        }

        .custom-table tbody tr:hover {
            background-color: rgba(0, 0, 0, 0.015);
        }

        .game-img {
            width: 90px;
            height: 60px;
            object-fit: cover;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            transition: transform 0.2s ease;
        }

        .game-img:hover {
            transform: scale(1.04);
        }

        .badge-type {
            background-color: #e8e8ed;
            color: #1d1d1f;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 500;
            display: inline-block;
        }

        .price-tag {
            font-weight: 600;
            color: #1d1d1f;
        }

        footer {
            text-align: center;
            margin-top: 40px;
            font-size: 12px;
            color: #86868b;
        }
    </style>
</head>
<body>

    <!-- Apple Navigation Bar -->
    <nav class="navbar">
        <div class="navbar-container">
            <a href="index.php" class="navbar-brand">Game Store</a>
            <ul class="navbar-menu">
                <li><a href="index.php" class="active">หน้าแรก</a></li>
                <li><a href="manage_game.php">จัดการข้อมูลเกม</a></li>
                <li><a href="game_type.php">ประเภทเกม</a></li>
                <li><a href="add_game.php" class="btn-add-nav">+ เพิ่มเกมใหม่</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">

        <div class="header-actions">
            <h2>เกมทั้งหมด</h2>
        </div>

        <?php
        error_reporting(E_ALL);
        ini_set('display_errors', 1);
        ini_set('display_startup_errors', 1);

        include 'action/connect.php';

        $sql = "SELECT * FROM games";
        $resutl = mysqli_query($con, $sql);
        ?>

        <div class="table-card">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>รหัสเกม</th>
                        <th>ชื่อเกม</th>
                        <th>ราคา</th>
                        <th style="width: 140px;">ภาพปก</th>
                        <th>ประเภท</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($resutl && mysqli_num_rows($resutl) > 0) {
                        foreach($resutl as $game){
                            ?>
                            <tr>
                                <td style="color: #86868b; font-size: 14px;">#<?= $game["game_id"] ?></td>
                                <td style="font-weight: 600;"> <?= $game["game_name"] ?> </td>
                                <td><span class="price-tag"><?= number_format($game["game_price"]) ?></span> <span style="font-size: 13px; color: #86868b;">บาท</span></td>
                                <td> 
                                    <img src="<?= $game["game_cover"] ?>" class="game-img" alt="Cover">
                                </td>
                                <td> 
                                    <span class="badge-type">
                                        <?= $game["type_id"] ?>
                                    </span>
                                </td>
                            </tr>
                            <?php
                        }
                    } else {
                        echo "<tr><td colspan='5' style='text-align:center; color:#86868b; padding: 40px;'>ไม่มีข้อมูลเกมในระบบ</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <footer>Game Store © <?= date('Y') ?></footer>

    </div>
    
</body>
</html>