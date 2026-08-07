<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Game Management - Minimal Style</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
  :root {
    --bg-color: #f5f5f7;
    --card-bg: rgba(255, 255, 255, 0.8);
    --text-primary: #1d1d1f;
    --text-secondary: #86868b;
    --border-color: rgba(0, 0, 0, 0.08);
    --accent-blue: #0071e3;
    --accent-red: #ff3b30;
    --radius: 16px;
  }

  body {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    background-color: var(--bg-color);
    color: var(--text-primary);
    margin: 0;
    padding: 0 0 40px 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    -webkit-font-smoothing: antialiased;
  }

  /* --- Navbar Style (ปรับขนาดตามภาพ) --- */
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
    max-width: 1400px; /* ขยายความกว้างขอบข้างให้ดูโปร่ง */
    margin: 0 auto;
    padding: 0 40px;
    height: 48px; /* ปรับความสูงสลิมกระชับแบบในรูป */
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
    font-weight: 500;
  }

  /* ปุ่ม + เพิ่มเกมใหม่ ขนาด Pill Button เล็กเรียว */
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

  /* --- Container & Content --- */
  .container {
    width: 100%;
    max-width: 1000px;
    padding: 40px 20px 0 20px;
    box-sizing: border-box;
  }

  h1 {
    font-weight: 600;
    font-size: 26px;
    letter-spacing: -0.5px;
    margin-bottom: 24px;
    color: var(--text-primary);
  }

  /* ตารางสไตล์ Apple Card */
  table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    background: var(--card-bg);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border-radius: var(--radius);
    box-shadow: 0 4px 24px rgba(0, 0, 0, 0.04);
    border: 1px solid var(--border-color);
    overflow: hidden;
  }

  th, td {
    padding: 16px 20px;
    text-align: left;
    vertical-align: middle;
  }

  th {
    background-color: rgba(250, 250, 252, 0.8);
    font-weight: 500;
    font-size: 12px;
    color: var(--text-secondary);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border-bottom: 1px solid var(--border-color);
  }

  td {
    font-size: 14px;
    border-bottom: 1px solid var(--border-color);
    transition: background 0.2s ease;
  }

  tr:last-child td {
    border-bottom: none;
  }

  tr:hover td {
    background-color: rgba(0, 0, 0, 0.015);
  }

  td img {
    width: 110px !important;
    height: auto;
    border-radius: 8px;
    object-fit: cover;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    transition: transform 0.2s ease;
  }

  td img:hover {
    transform: scale(1.04);
  }

  .btn-action {
    display: inline-flex;
    align-items: center;
    padding: 5px 12px;
    font-size: 12px;
    font-weight: 500;
    border-radius: 20px;
    text-decoration: none;
    transition: all 0.2s ease;
    margin-right: 4px;
  }

  a[href*="edit_game"] {
    color: var(--accent-blue);
    background-color: rgba(0, 113, 227, 0.1);
  }

  a[href*="edit_game"]:hover {
    background-color: var(--accent-blue);
    color: #fff;
  }

  a[href*="delete_game"] {
    color: var(--accent-red);
    background-color: rgba(255, 59, 48, 0.1);
  }

  a[href*="delete_game"]:hover {
    background-color: var(--accent-red);
    color: #fff;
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

<nav class="navbar">
  <div class="navbar-container">
    <a href="index.php" class="navbar-brand">Game Store</a>
    <ul class="navbar-menu">
      <li><a href="index.php">หน้าแรก</a></li>
      <li><a href="manage_game.php" class="active">จัดการข้อมูลเกม</a></li>
      <li><a href="game_type.php">ประเภทเกม</a></li>
      <li><a href="add_game.php" class="btn-add-nav">+ เพิ่มเกมใหม่</a></li>
    </ul>
  </div>
</nav>

<div class="container">
    <h1>จัดการข้อมูลเกม</h1>

    <?php
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);

    include 'action/connect.php';

    $sql = "SELECT * FROM games";

    $result = mysqli_query($con, $sql);
    ?>

    <table border="0">
    <thead>
        <tr>
            <th>รหัสเกม</th>
            <th>ชื่อเกม</th>
            <th>ราคา</th>
            <th>ภาพปก</th>
            <th>ประเภท</th>
            <th>จัดการ</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if ($result && mysqli_num_rows($result) > 0) {
            foreach($result as $game){
            ?>
            <tr>
                <td> <?= $game["game_id"] ?> </td>
                <td> <strong><?= $game["game_name"] ?></strong> </td>
                <td> <?= number_format($game["game_price"], 2) ?> ฿ </td>
                <td>
                <img
                src="<?= $game["game_cover"] ?>"
                alt="Cover"
                >
                </td>
                <td> <?= $game["type_id"] ?> </td>

                <td>
                    <a href="edit_game.php?id=<?= $game['game_id'] ?>" class="btn-action">แก้ไข</a>
                    <a href="action/delete_game.php?id=<?= $game['game_id'] ?>" class="btn-action">ลบ</a>
                </td>
            </tr>
            <?php
            }
        } else {
            echo "<tr><td colspan='6' style='text-align:center; color: var(--text-secondary); padding: 30px;'>ไม่มีข้อมูลเกมในระบบ</td></tr>";
        }
        ?>
    </tbody>
    </table>

    <footer class="site-footer">
        <div class="footer-content">
            <div>
                Game Store © 2026
            </div>
        
        </div>
    </footer>
</div>

</body>
</html>