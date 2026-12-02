<?php 
$strona = $_GET['strona'] ?? 'Strona Główna';
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $strona; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <nav>
            <ul>
                <a href="index.php"><li>Strona główna</li></a>
                <a href="index.php?strona=Podstrona"><li>Podstrona</li></a>
                <a href="index.php?strona=Kontakt"><li>Kontakt</li></a>
            </ul>
        </nav>
    </header>
    <main>
        <?php
            switch ($strona) {
                case "Strona Główna":
                    include __DIR__ . '/stronaGlowna.html';
                    break;
                case "Podstrona":
                    include __DIR__ . '/podstrona.html';
                    break;
                case "Kontakt":
                    include __DIR__ . '/kontakt.html';
                    break;
                default:
                    include __DIR__ . '/404.html';
                    break;
            }
        ?>
    </main>
    <footer>
        &copy; 2026 Szablony stron itp.
        <address>Kontakt: <a href="mailto:kontakt@domena.pl">kontakt@domena.pl</a></address>
    </footer>
</body>
</html>