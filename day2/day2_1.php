<?php
class Book
{
    public $title;
    public $author;
    private $year;
    private $pages;

    public function __construct($title, $author, $year, $pages)
    {
        $this->title = $title;
        $this->author = $author;
        $this->year = $this->validateYear($year);
        $this->pages = $pages;
    }

    private function validateYear($y)
    {
        if ($y < 1450 || $y > date("Y")) {
            return 0;
        }
        return $y;
    }

    public function getInfo()
    {
        return "\"$this->title\", $this->author, $this->year г., $this->pages стр.";
    }

    public function isThick()
    {
        return $this->pages > 500;
    }

    public function getYear()
    {
        return $this->year;
    }

    public function setYear($y)
    {
        $this->year = $this->validateYear($y);
    }
}

$book1 = new Book("Война и мир", "Л. Н. Толстой", 1869, 1225);
$book2 = new Book("Маленький принц", "Антуан де Сент-Экзюпери", 1943, 96);
$book3 = new Book("Преступление и наказание", "Ф. М. Достоевский", 1866, 671);

$books = [$book1, $book2, $book3];

foreach ($books as $book) {
    echo $book->getInfo();

    if ($book->isThick()) {
        echo " — объёмное издание";
    }

    echo "<br>";
}


class Product
{
    public $name;
    public $price;

    public function __construct($name, $price)
    {
        $this->name = $name;
        $this->price = $price;
    }
}

class Cart
{
    private $items = [];
    public static $totalCarts = 0;

    public function __construct()
    {
        self::$totalCarts++;
    }

    public function addProduct(Product $p)
    {
        $this->items[] = $p;
    }

    public function getTotal()
    {
        $sum = 0;

        foreach ($this->items as $item) {
            $sum += $item->price;
        }

        return $sum;
    }

    public function getCount()
    {
        return count($this->items);
    }

    public function printReceipt()
    {
        echo "<h3>Чек</h3>";

        foreach ($this->items as $item) {
            echo $item->name . " — " . $item->price . " руб.<br>";
        }

        $sum = $this->getTotal();

        echo "Количество товаров: " . $this->getCount() . "<br>";
        echo "Сумма: $sum руб.<br>";

        if ($sum > 10000) {
            $discount = $sum * 0.05;
            $sum = $sum - $discount;

            echo "Скидка 5%: $discount руб.<br>";
        }

        echo "Итого: $sum руб.<br>";
    }
}

$cart = new Cart();

$cart->addProduct(new Product("Телефон", 15000));
$cart->addProduct(new Product("Наушники", 2500));
$cart->addProduct(new Product("Мышка", 1200));
$cart->addProduct(new Product("Клавиатура", 1800));

$cart->printReceipt();

echo "Создано корзин: " . Cart::$totalCarts;
?>