<?php
$resultMessage = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $num1 = filter_input(INPUT_POST, 'num1', FILTER_VALIDATE_INT);
    $num2 = filter_input(INPUT_POST, 'num2', FILTER_VALIDATE_INT);
    $operator = filter_input(INPUT_POST, 'operator', FILTER_SANITIZE_STRING);

    if ($num1 === false || $num2 === false || empty($operator)) {
        $resultMessage = "Ошибка: Все поля должны быть заполнены корректными целыми числами.";
    } else {
        switch ($operator) {
            case '+':
                $result = $num1 + $num2;
                $resultMessage = "Результат: $num1 + $num2 = $result";
                break;
            case '-':
                $result = $num1 - $num2;
                $resultMessage = "Результат: $num1 - $num2 = $result";
                break;
            case '*':
                $result = $num1 * $num2;
                $resultMessage = "Результат: $num1 * $num2 = $result";
                break;
            case '/':
                if ($num2 == 0) {
                    $resultMessage = "Ошибка: Деление на ноль невозможно.";
                } else {
                    $result = $num1 / $num2;
                    $resultMessage = "Результат: $num1 / $num2 = $result";
                }
                break;
            default:
                $resultMessage = "Ошибка: Неверный оператор. Используйте +, -, *, или /.";
                break;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8" />
    <title>Калькулятор</title>
    <link rel="stylesheet" href="style.css" />
</head>
<body>
    <div id="header">
        <img src="logo.gif" alt="Наш логотип" class="logo" width="187" height="29" />
        <span class="slogan">приходите к нам учиться</span>
    </div>

    <div id="content">
        <h1>Калькулятор школьника</h1>
        <?php if ($resultMessage): ?>
            <p><strong><?php echo htmlspecialchars($resultMessage); ?></strong></p>
        <?php endif; ?>

        <form action="calc.php" method="post">
            <label>Число 1:</label><br />
            <input name="num1" type="number" required /><br />

            <label>Оператор:</label><br />
            <select name="operator" required>
                <option value="+">+</option>
                <option value="-">-</option>
                <option value="*">×</option>
                <option value="/">÷</option>
            </select><br />

            <label>Число 2:</label><br />
            <input name="num2" type="number" required /><br /><br />

            <input type="submit" value="Считать" />
        </form>
    </div>

    <div id="nav">
        <h2>Навигация по сайту</h2>
        <ul>
            <li><a href="index.php">Домой</a></li>
            <li><a href="index.php?id=about">О нас</a></li>
            <li><a href="index.php?id=contacts">Контакты</a></li>
            <li><a href="index.php?id=info">Информация</a></li>
            <li><a href="index.php?id=guestbook">Гостевая книга</a></li>
            <li><a href="index.php?id=log">Журнал посещений</a></li>
            <li><a href="calc.php">Калькулятор</a></li>
        </ul>
    </div>

    <div id="footer">
        &copy; Супер Мега Веб-мастер, 2000 &ndash; 2021
    </div>
</body>
</html>
