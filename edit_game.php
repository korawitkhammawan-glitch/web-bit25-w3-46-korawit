<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Game - Minimal Style</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
      :root {
        --bg-color: #f5f5f7;
        --card-bg: rgba(255, 255, 255, 0.85);
        --text-primary: #1d1d1f;
        --text-secondary: #86868b;
        --border-color: rgba(0, 0, 0, 0.1);
        --input-bg: #ffffff;
        --accent-blue: #173a5d;
        --accent-blue-hover: #1e6fc0;
        --radius: 18px;
        --input-radius: 10px;
      }

      body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        background-color: var(--bg-color);
        color: var(--text-primary);
        margin: 0;
        padding: 40px 20px;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        box-sizing: border-box;
        -webkit-font-smoothing: antialiased;
      }

      .form-card {
        width: 100%;
        max-width: 480px;
        background: var(--card-bg);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border-radius: var(--radius);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.06);
        border: 1px solid var(--border-color);
        padding: 36px 32px;
      }

      .form-title {
        font-size: 22px;
        font-weight: 600;
        letter-spacing: -0.5px;
        margin: 0 0 24px 0;
        text-align: center;
        color: var(--text-primary);
      }

      .form-group {
        margin-bottom: 20px;
      }

      label {
        display: block;
        font-size: 13px;
        font-weight: 500;
        color: var(--text-secondary);
        margin-bottom: 8px;
      }

      /* สไตล์ Input และ Select สไตล์ iOS/Mac UI */
      input[type="text"],
      input[type="number"],
      select {
        width: 100%;
        padding: 12px 14px;
        font-size: 14px;
        font-family: inherit;
        color: var(--text-primary);
        background-color: var(--input-bg);
        border: 1px solid var(--border-color);
        border-radius: var(--input-radius);
        box-sizing: border-box;
        transition: all 0.2s ease;
        outline: none;
      }

      /* อ่านได้อย่างเดียวสำหรับรหัสเกม */
      input[name="game_id"] {
        background-color: rgba(0, 0, 0, 0.03);
        color: var(--text-secondary);
      }

      input[type="text"]:focus,
      input[type="number"]:focus,
      select:focus {
        border-color: var(--accent-blue);
        box-shadow: 0 0 0 3px rgba(0, 113, 227, 0.15);
      }

      select {
        appearance: none;
        background-image: url("data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%22292.4%22%20height%3D%22292.4%22%3E%3Cpath%20fill%3D%22%2386868b%22%20d%3D%22M287%2069.4a17.6%2017.6%200%200%200-13-5.4H18.4c-5%200-9.3%201.8-12.9%205.4A17.6%2017.6%200%200%200%200%2082.2c0%205%201.8%209.3%205.4%2012.9l128%20127.9c3.6%203.6%207.8%205.4%2012.8%205.4s9.2-1.8%2012.8-5.4L287%2095c3.5-3.5%205.4-7.8%205.4-12.8%200-5-1.9-9.2-5.5-12.8z%22%2F%3E%3C%2Fsvg%3E");
        background-repeat: no-repeat;
        background-position: right 14px top 50%;
        background-size: 10px auto;
        padding-right: 36px;
      }

      /* ปุ่มกดสไตล์ Apple */
      button {
        width: 100%;
        padding: 12px;
        margin-top: 10px;
        background-color: var(--accent-blue);
        color: #ffffff;
        border: none;
        border-radius: var(--input-radius);
        font-size: 15px;
        font-weight: 500;
        font-family: inherit;
        cursor: pointer;
        transition: all 0.2s ease;
      }

      button:hover {
        background-color: var(--accent-blue-hover);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(0, 113, 227, 0.25);
      }

      button:active {
        transform: translateY(0);
      }
    </style>
</head>
<body>

    <div class="form-card">
        <h2 class="form-title">แก้ไขข้อมูลเกม</h2>

        <?php
            $id = $_GET['id'];

            include 'action/connect.php';

            $sql = "SELECT * FROM games WHERE game_id = '$id' ";

            $result = mysqli_query($con, $sql);

            $game = mysqli_fetch_assoc($result);

            //var_dump($game);

        ?>
        
        <form action="action/update_game.php" method="post">

            <div class="form-group">
                <label for="">รหัสเกม</label>
                <input type="text" name="game_id" value="<?= $game['game_id'] ?>" >
            </div>

            <div class="form-group">
                <label for="">ชื่อเกม</label>
                <input type="text" name="game_name" value="<?= $game['game_name'] ?>" >
            </div>

            <div class="form-group">
                <label for="">ราคา</label>
                <input type="number" name="game_price" value="<?= $game['game_price'] ?>" >
            </div>

            <div class="form-group">
                <label for="">ลิ้งก์ภาพปก</label>
                <input type="text" name="game_cover" value="<?= $game['game_cover'] ?>">
            </div>

            <?php
                include 'action/connect.php';
            
                $sql = "SELECT * FROM game_types";

                $result = mysqli_query($con, $sql);
            ?>

            <div class="form-group">
                <label for="">ประเภท</label>
                <select name="type_id" id="">
                    <?php
                        foreach($result as $type){
                            ?>
                                <option 
                                    value="<?= $type["type_id"] ?>"
                                    <?= $type["type_id"] == $game["type_id"] ? "selected" : "" ?>
                                    > 
                                    
                                    <?= $type["type_name"] ?> 
                            
                                </option>
                            <?php


                        }
                    ?>

                </select>
            </div>

            <button type="submit">บันทึก</button>

        </form>
    </div>

</body>
</html>