<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
        <link rel="stylesheet" href="style.css">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Work+Sans:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    </head>
    <body>
        <?php
            $servername = "localhost";
            $username = "phpmyadmin";
            $password = "Admin";
            $dbname = "biblioteka_gier";

            // Create connection
            $conn = new mysqli($servername, $username, $password, $dbname);
            $sql = "SELECT * FROM gry";
            $result = $conn->query($sql);
        ?>

        <header>
        <form action="index.php" method="get">
            <input type="text" value="<?php echo $_GET["f_search"] ?? '';?>" name="f_search" id="f_search">
            <input type="submit" value="Szukaj">
        </form>
        
        </header>
        <main>
            <form class="f_add" action="index.php" method="post">
                <label for="f_name">
                    Nazwa gry <br>
                </label>
                <input type="text" id="f_name" name="f_name" maxlength="17" required>
                <br>
                <label for="f_date">
                    Rok wydania <br>
                </label>
                <input type="number" min="1900" max="2026" step="1" id="f_date" name="f_date" required>
                <br>

                <label for="f_genre">
                    Gatunek <br>
                </label>
                <input type="text" id="f_genre" name="f_genre" maxlength="22" required>
                <br>
                <label for="f_grade">
                    Ocena <br>
                </label>
                <input type="number" min="1" max="10" step="1" id="f_grade" name="f_grade" required>
                <br>
                <input type="submit" class="submit_btn">
            </form>
            <div class="container">
                <?php

                function load_games($result) { 
                while($row = $result->fetch_assoc()) {
                    $_name = $row["tytul"];
                    $_genre = $row["gatunek"];
                    $_year = $row["rok_wydania"];
                    $_grade = $row["ocena"];
                    echo "
                    <div class=\"game\">
                        <div style=\"flex: 1;\">
                            <h1 style=\" max-height: 20px;\">$_name</h1>
                            <h2>$_genre</h2>
                        </div>
        
                        <div style=\"flex: 1; max-width: fit-content; max-height: fit-content;\">
                            <p>Rok wydania: $_year</p>
                            <p>Ocena: $_grade</p>
        
                        </div>
                    </div>";
                //   echo "id: " . $row["id"]. " - Imie: " . $row["imie"]. " " . $row["nazwisko"]. " ". $row["klasa"]. "<br>";
                }};

                if(isset($_GET["f_search"])){
                    $search = $_GET['f_search'] ?? '';
                    $s_sql = "SELECT * FROM gry WHERE tytul COLLATE utf8mb4_unicode_ci LIKE '%$search%'";
                    $s_result = $conn->query($s_sql);
                    while($s_row = $s_result->fetch_assoc()) {
                        $_s_name = $s_row["tytul"];
                        $_s_genre = $s_row["gatunek"];
                        $_s_year = $s_row["rok_wydania"];
                        $_s_grade = $s_row["ocena"];
                        echo "
                        <div class=\"game\">
                        <div style=\"flex: 1;\">
                            <h1 style=\" max-height: 20px;\">$_s_name</h1>
                            <h2>$_s_genre</h2>
                        </div>
        
                        <div style=\"flex: 1; max-width: fit-content; max-height: fit-content;\">
                            <p>Rok wydania: $_s_year</p>
                            <p>Ocena: $_s_grade</p>
        
                        </div>
                    </div>";
                //   echo "id: " . $row["id"]. " - Imie: " . $row["imie"]. " " . $row["nazwisko"]. " ". $row["klasa"]. "<br>";
                }} else if (isset($_POST['f_name'])) {
                    // echo "<script>alert(1)</script>";
                    $stmt = $conn->prepare(
                        "INSERT INTO gry (tytul, gatunek, rok_wydania, ocena)
                        VALUES (?, ?, ?, ?)"
                    );

                    $stmt->bind_param("ssii",
                        $_POST['f_name'],
                        $_POST['f_genre'],
                        $_POST['f_date'],
                        $_POST['f_grade']
                    );

                    $stmt->execute();
                    header("Location: index.php");
                    exit;
                } else {
                    load_games($result);
                };
                ?>

            </div>
        </main>
    </body>
</html>