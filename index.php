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
            $username = "root";
            $password = "";
            $dbname = "biblioteka_gier";

            // Create connection
            $conn = new mysqli($servername, $username, $password, $dbname);
            $sql = "SELECT * FROM gry";
            $result = $conn->query($sql);
        ?>

        <header>
            <form method="post">
                <input type="text" value="Wiedzmin" name="search">

            </form>
            
        </header>
        <main>
            <form action="index.php" method="post">
                <label for="f_name">
                    Nazwa gry <br>
                </label>
                <input type="text" id="f_name" required>
                <br>
                <label for="f_date">
                    Rok wydania <br>
                </label>
                <input type="number" min="1900" max="2026" step="1" id="f_date" required>
                <br>

                <label for="f_genre">
                    Gatunek <br>
                </label>
                <input type="text" id="f_genre" required>
                <br>
                <label for="f_grade">
                    Ocena <br>
                </label>
                <input type="number" min="1" max="10" step="1" id="f_grade" required>
                <br>
                <input type="submit" class="submit_btn">
            </form>
            <div class="container">
                <?php
                if(!isset($_POST["search"])){
                while($row = $result->fetch_assoc()) {
                    $_name = $row["tytul"];
                    $_genre = $row["gatunek"];
                    $_year = $row["rok_wydania"];
                    $_grade = $row["ocena"];
                    echo "                <div class=\"game\">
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
                }}
                ?>

            </div>
        </main>
    </body>
</html>