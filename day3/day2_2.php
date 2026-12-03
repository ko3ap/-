<?php
interface Renderable
{
    public function render();
}

abstract class MediaItem
{
    public $title;
    public $year;
    public $isBorrowed = false;

    public function __construct($title, $year)
    {
        $this->title = $title;
        $this->year = (int) $year;
    }

    abstract public function getType();

    public function matches($query)
    {
        return $query === "" || mb_stripos($this->title, $query) !== false;
    }

    public function getAge()
    {
        return (int) date("Y") - $this->year;
    }

    public function toggleBorrow()
    {
        $this->isBorrowed = !$this->isBorrowed;
    }
}

class Book extends MediaItem implements Renderable
{
    public $author;

    public function __construct($title, $year, $author)
    {
        parent::__construct($title, $year);
        $this->author = $author;
    }

    public function getType()
    {
        return "Книга";
    }

    public function matches($query)
    {
        return parent::matches($query) ||
            ($query !== "" && mb_stripos($this->author, $query) !== false);
    }

    public function render()
    {
        $title = htmlspecialchars($this->title);
        $author = htmlspecialchars($this->author);
        return "<div class='card'><b>📕 $title</b><br>Книга • $author • {$this->year} г."
            . "<br><small>Возраст издания: {$this->getAge()} лет</small></div>";
    }
}

class Magazine extends MediaItem implements Renderable
{
    public $number;

    public function __construct($title, $year, $number)
    {
        parent::__construct($title, $year);
        $this->number = (int) $number;
    }

    public function getType()
    {
        return "Журнал";
    }

    public function render()
    {
        $title = htmlspecialchars($this->title);
        return "<div class='card'><b>📰 $title</b><br>Журнал • №{$this->number} • {$this->year} г.</div>";
    }
}

class Dvd extends MediaItem implements Renderable
{
    public $duration;

    public function __construct($title, $year, $duration)
    {
        parent::__construct($title, $year);
        $this->duration = (int) $duration;
    }

    public function getType()
    {
        return "DVD";
    }

    public function render()
    {
        $title = htmlspecialchars($this->title);
        return "<div class='card'><b>🎬 $title</b><br>DVD • {$this->duration} мин. • {$this->year} г.</div>";
    }
}

class Library
{
    private $items = [];
    private $file = "library.json";

    public function add(MediaItem $item)
    {
        $this->items[] = $item;
    }

    public function search($query)
    {
        $result = [];
        foreach ($this->items as $item) {
            if ($item->matches(trim($query)))
                $result[] = $item;
        }
        return $result;
    }

    public function all()
    {
        return $this->items;
    }

    public function count()
    {
        return count($this->items);
    }

    public function toggleBorrow($index)
    {
        if (isset($this->items[$index])) {
            $this->items[$index]->toggleBorrow();
        }
    }

    public function stats()
    {
        $result = ["Книги" => 0, "Журналы" => 0, "DVD" => 0];
        foreach ($this->items as $item) {
            if ($item instanceof Book)
                $result["Книги"]++;
            elseif ($item instanceof Magazine)
                $result["Журналы"]++;
            elseif ($item instanceof Dvd)
                $result["DVD"]++;
        }
        return $result;
    }

    public function sortYear()
    {
        usort($this->items, fn($a, $b) => $a->year <=> $b->year);
    }

    private function itemToArray(MediaItem $item)
    {
        $data = [
            "title" => $item->title,
            "year" => $item->year,
            "isBorrowed" => $item->isBorrowed
        ];

        if ($item instanceof Book) {
            $data["type"] = "book";
            $data["author"] = $item->author;
        } elseif ($item instanceof Magazine) {
            $data["type"] = "magazine";
            $data["number"] = $item->number;
        } elseif ($item instanceof Dvd) {
            $data["type"] = "dvd";
            $data["duration"] = $item->duration;
        }
        return $data;
    }

    public function save()
    {
        $data = [];
        foreach ($this->items as $item) {
            $data[] = $this->itemToArray($item);
        }
        file_put_contents(
            $this->file,
            json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)
        );
    }

    public function load()
    {
        if (!file_exists($this->file))
            return;
        $data = json_decode(file_get_contents($this->file), true);

        foreach ($data ?? [] as $a) {
            if ($a["type"] === "book") {
                $item = new Book($a["title"], $a["year"], $a["author"]);
            } elseif ($a["type"] === "magazine") {
                $item = new Magazine($a["title"], $a["year"], $a["number"]);
            } elseif ($a["type"] === "dvd") {
                $item = new Dvd($a["title"], $a["year"], $a["duration"]);
            } else {
                continue;
            }
            $item->isBorrowed = $a["isBorrowed"] ?? false;
            $this->items[] = $item;
        }
    }
}

$lib = new Library();
$lib->load();

if (isset($_GET["borrow"])) {
    $lib->toggleBorrow((int) $_GET["borrow"]);
    $lib->save();
    header("Location: index.php");
    exit;
}

if (isset($_POST["title"], $_POST["year"], $_POST["kind"])) {
    $title = trim($_POST["title"]);
    $year = (int) $_POST["year"];
    if ($title !== "" && $year > 1400 && $year <= (int) date("Y")) {
        if ($_POST["kind"] === "book") {
            $lib->add(new Book($title, $year, trim($_POST["author"] ?? "")));
        } elseif ($_POST["kind"] === "magazine") {
            $lib->add(new Magazine($title, $year, (int) ($_POST["number"] ?? 0)));
        } elseif ($_POST["kind"] === "dvd") {
            $lib->add(new Dvd($title, $year, (int) ($_POST["duration"] ?? 0)));
        }
        $lib->save();
    }
    header("Location: index.php");
    exit;
}

if (isset($_GET["sort"]) && $_GET["sort"] === "year") {
    $lib->sortYear();
}

$query = $_GET["q"] ?? "";
$found = $lib->search($query);
$stats = $lib->stats();
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <title>Электронная библиотека</title>
    <style>
        body {
            font-family: sans-serif;
            max-width: 750px;
            margin: 30px auto;
        }

        .card {
            border: 1px solid #ccc;
            border-radius: 8px;
            padding: 12px;
            margin: 8px 0;
        }

        .borrowed {
            background: #eee;
        }

        form {
            margin: 14px 0;
            padding: 12px;
            background: #eef2fb;
            border-radius: 8px;
        }

        a {
            margin-right: 10px;
        }
    </style>
</head>

<body>
    <h1>Электронная библиотека</h1>

    <p>Книги:
        <?= $stats["Книги"] ?> |
        Журналы:
        <?= $stats["Журналы"] ?> |
        DVD:
        <?= $stats["DVD"] ?>
    </p>

    <form method="get">
        <input type="text" name="q" placeholder="Поиск по названию или автору..."
            value="<?= htmlspecialchars($query) ?>">
        <button>Найти</button>
    </form>

    <form method="post">
        <b>Добавить издание:</b><br>
        <select name="kind">
            <option value="book">Книга</option>
            <option value="magazine">Журнал</option>
            <option value="dvd">DVD</option>
        </select>
        <input type="text" name="title" placeholder="Название" required>
        <input type="number" name="year" placeholder="Год" required>
        <input type="text" name="author" placeholder="Автор (для книги)">
        <input type="number" name="number" placeholder="Номер журнала">
        <input type="number" name="duration" placeholder="Длительность DVD">
        <button>Добавить</button>
    </form>

    <p><a href="?sort=year">Сортировать по году</a> Найдено:
        <?= count($found) ?> из
        <?= $lib->count() ?>
    </p>

    <?php foreach ($found as $item): ?>
        <div class="<?= $item->isBorrowed ? "borrowed" : "" ?>">
            <?= $item->render() ?>
            <?php $index = array_search($item, $lib->all(), true); ?>
            <?php if ($item->isBorrowed): ?>
                <span>На руках</span>
                <a href="?borrow=<?= $index ?>">Вернуть</a>
            <?php else: ?>
                <a href="?borrow=<?= $index ?>">Выдать</a>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>

    <?php if (count($found) === 0): ?>
        <p>Ничего не найдено.</p>
    <?php endif; ?>
</body>

</html>