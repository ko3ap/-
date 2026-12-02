<?php
if (isset($_GET['n'])) {
    $n = (int) $_GET['n'];

    if ($n >= 2 && $n <= 9) {
        echo "<h2>Таблица умножения на $n</h2>";
        echo "<table border='1'>";

        for ($i = 1; $i <= 10; $i++) {
            $res = $n * $i;

            if ($res % 2 == 0) {
                echo "<tr style='background:#ffe9d2'>";
            } else {
                echo "<tr>";
            }

            echo "<td>$n × $i</td>";
            echo "<td>$res</td>";
            echo "</tr>";
        }

        echo "</table>";
    }
}
?>

<form method="GET">
    <select name="n">
        <?php
        for ($i = 2; $i <= 9; $i++) {
            echo "<option value='$i'>$i</option>";
        }
        ?>
    </select>
    <button type="submit">Показать</button>
</form>

<?php
if (!isset($_GET['n'])) {
    echo 'Выберите число и нажмите "Показать"';
}
?>

<hr>

<form method="POST">
    ФИО: <input type="text" name="name"><br><br>

    Возраст: <input type="number" name="age"><br><br>

    Любимый язык:
    <select name="language">
        <option>PHP</option>
        <option>Python</option>
        <option>JavaScript</option>
        <option>C++</option>
    </select><br><br>

    <input type="checkbox" name="agree">
    Согласен на обработку данных<br><br>

    <button type="submit">Отправить</button>
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $age = (int) $_POST['age'];
    $language = $_POST['language'];

    if ($name == "" || $age == 0 || !isset($_POST['language'])) {
        echo "<p style='color:red'>Заполните все поля</p>";
    } elseif ($age < 14) {
        echo "<p style='color:red'>Возраст должен быть не меньше 14 лет</p>";
    } elseif (!isset($_POST['agree'])) {
        echo "<p style='color:red'>Без согласия анкета не принимается</p>";
    } else {
        echo "<h3>Анкета принята!</h3>";
        echo "Имя: " . htmlspecialchars($name) . "<br>";
        echo "Возраст: " . htmlspecialchars($age) . "<br>";
        echo "Любимый язык: " . htmlspecialchars($language) . "<br>";

        if ($language == "PHP") {
            echo "Отличный выбор!";
        }
    }
}

?>