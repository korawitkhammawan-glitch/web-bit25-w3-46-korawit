<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เพิ่มเกมใหม่ - Game Store</title>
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

        /* --- Navbar Style (ขนาด Compact 48px) --- */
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
            max-width: 600px;
            margin: 40px auto 0 auto;
            padding: 0 20px;
            box-sizing: border-box;
            animation: fadeIn 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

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

        /* การ์ดครอบฟอร์มสไตล์ iOS Card */
        .form-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 18px;
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.04);
            border: 1px solid rgba(0, 0, 0, 0.08);
            padding: 32px;
        }

        .form-group {
            margin-bottom: 20px;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        label {
            font-size: 13px;
            font-weight: 500;
            color: #86868b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        input[type="text"],
        input[type="number"],
        select {
            width: 100%;
            padding: 12px 16px;
            font-size: 14px;
            font-family: inherit;
            color: #1d1d1f;
            background-color: rgba(250, 250, 252, 0.8);
            border: 1px solid rgba(0, 0, 0, 0.1);
            border-radius: 12px;
            box-sizing: border-box;
            outline: none;
            transition: all 0.2s ease;
        }

        input[type="text"]:focus,
        input[type="number"]:focus,
        select:focus {
            background-color: #ffffff;
            border-color: #0071e3;
            box-shadow: 0 0 0 3px rgba(0, 113, 227, 0.15);
        }

        .btn-submit {
            width: 100%;
            padding: 12px;
            background-color: #0071e3;
            color: #ffffff;
            font-size: 15px;
            font-weight: 500;
            font-family: inherit;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            margin-top: 10px;
            transition: background-color 0.15s ease, transform 0.15s ease;
        }

        .btn-submit:hover {
            background-color: #0077ed;
            transform: scale(1.01);
        }

        .btn-submit:active {
            transform: scale(0.99);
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
                <li><a href="index.php">หน้าแรก</a></li>
                <li><a href="manage_game.php">จัดการข้อมูลเกม</a></li>
                <li><a href="game_type.php">ประเภทเกม</a></li>
                <li><a href="add_game.php" class="btn-add-nav active">+ เพิ่มเกมใหม่</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">

        <div class="header-actions">
            <h2>เพิ่มเกมใหม่ (Add Game)</h2>
        </div>

        <div class="form-card">
            <form action="action/insert_game.php" method="post">

                <div class="form-group">
                    <label for="game_id">รหัสเกม</label>
                    <input type="text" name="game_id" id="game_id" placeholder="กรอกรหัสเกม..." required>
                </div>

                <div class="form-group">
                    <label for="game_name">ชื่อเกม</label>
                    <input type="text" name="game_name" id="game_name" placeholder="กรอกชื่อเกม..." required>
                </div>

                <div class="form-group">
                    <label for="game_price">ราคา (บาท)</label>
                    <input type="number" name="game_price" id="game_price" placeholder="กรอกราคาเกม..." required>
                </div>

                <div class="form-group">
                    <label for="game_cover">ลิงก์ภาพปก (URL)</label>
                    <input type="text" name="game_cover" id="game_cover" placeholder="https://example.com/image.jpg" required>
                </div>

                <?php
                    error_reporting(E_ALL);
                    ini_set('display_errors', 1);
                    ini_set('display_startup_errors', 1);

                    include 'action/connect.php';
                
                    $sql = "SELECT * FROM game_types";
                    $result = mysqli_query($con, $sql);
                ?>

                <div class="form-group">
                    <label for="type_id">ประเภทเกม</label>
                    <select name="type_id" id="type_id" required>
                        <option value="" disabled selected>-- เลือกประเภทเกม --</option>
                        <?php
                            if ($result && mysqli_num_rows($result) > 0) {
                                foreach($result as $type){
                                    ?>
                                    <option value="<?= htmlspecialchars($type["type_id"]) ?>"> 
                                        <?= htmlspecialchars($type["type_name"]) ?> 
                                    </option>
                                    <?php
                                }
                            }
                        ?>
                    </select>
                </div>

                <button type="submit" class="btn-submit">บันทึกข้อมูล</button>

            </form>
        </div>

        <footer>Game Store © <?= date('Y') ?></footer>

    </div>

</body>
</html>