<?php
include 'inc/cookie.inc.php';
include 'inc/log.inc.php';
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8" />
    <title>Біздің мектептің сайты</title>
    <link rel="stylesheet" href="style.css" />
</head>
<body>
    <div id="header">
        <img src="logo.gif" alt="Біздің логотип" class="logo" width="187" height="29" />
        <span class="slogan">бізге келіп оқыңыз</span>
    </div>

    <div id="content">
        <?php
        if (isset($_GET['id'])) {
            switch ($_GET['id']) {
                case 'about':
                    echo "<h1>Біз туралы</h1><p>Бұл бетте сіз мектеп туралы ақпаратты таба аласыз.</p>";
                    break;
                case 'contacts':
                    echo "<h1>Байланыс</h1><p>Бізбен байланысу үшін мына телефон нөміріне хабарласыңыз: +7 (777) 123-45-67</p>";
                    break;
                case 'info':
                    echo "<h1>Ақпарат</h1><h3>Бірыңғай мемлекеттік емтихан (БМЕ) дегеніміз не?</h3><p>БМЕ - бұл бітіру және жоғары оқу орнына түсу емтиханы.</p>";
                    break;
                case 'guestbook':
                    echo "<h1>Қонақ кітабы</h1><p>Пікірлеріңізді осында қалдырыңыз.</p>";
                    break;
                case 'log':
                    echo "<h1>Кіру журналы</h1>";
                    view_log();
                    break;
                default:
                    echo "<h1>Бет табылмады</h1>";
            }
        } else {
            echo "<h1>Сәлемдесу</h1>";
            if ($visitCounter == 1) {
                echo "<p>Бізге келгеніңізге рахмет!</p>";
            } else {
                echo "<p>Сіз бізге $visitCounter рет кірдіңіз.<br>Соңғы кіру: $lastVisit</p>";
            }
            echo "<hr>";
            echo "<h3>Біз мектепке не үшін барамыз?</h3>";
            echo "<p>Бізде әр минут сайын бірдеңе болып жатыр, өмір қызу жүріп жатыр...</p>";
        }
        ?>
    </div>

    <div id="nav">
        <h2>Сайт бойынша навигация</h2>
        <ul>
            <li><a href="index.php">Басты бет</a></li>
            <li><a href="index.php?id=about">Біз туралы</a></li>
            <li><a href="index.php?id=contacts">Байланыс</a></li>
            <li><a href="index.php?id=info">Ақпарат</a></li>
            <li><a href="index.php?id=guestbook">Қонақ кітабы</a></li>
            <li><a href="index.php?id=log">Кіру журналы</a></li>
            <li><a href="calc.php">Калькулятор</a></li>
        </ul>
    </div>

    <div id="footer">
        &copy; Супер Мега Веб-мастер, 2000 &ndash; 2021
    </div>
</body>
</html>
