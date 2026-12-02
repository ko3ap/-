<?php
class Fraction
{
    private $numerator;
    private $denominator;

    const DEFAULT_DENOMINATOR = 1;

    public function __construct($numerator, $denominator)
    {
        $this->numerator = $numerator;

        if ($denominator == 0) {
            echo "Предупреждение: знаменатель заменён на 1<br>";
            $denominator = self::DEFAULT_DENOMINATOR;
        }

        $this->denominator = $denominator;
    }

    public function __toString()
    {
        return $this->numerator . "/" . $this->denominator;
    }

    public function toDecimal()
    {
        return round($this->numerator / $this->denominator, 2);
    }

    public function __get($name)
    {
        switch ($name) {
            case "decimal":
                return $this->toDecimal();

            case "numerator":
                return $this->numerator;

            case "denominator":
                return $this->denominator;

            default:
                return "нет такого свойства";
        }
    }
}

$fraction1 = new Fraction(3, 4);
$fraction2 = new Fraction(10, 0);

echo $fraction1 . "<br>";
echo $fraction1->decimal . "<br>";

echo $fraction2 . "<br>";
echo $fraction2->decimal . "<br>";


class GameCharacter
{
    const MAX_HP = 100;
    const MIN_DAMAGE = 5;
    const MAX_DAMAGE = 25;

    private $name;
    private $hp;
    private $level;
    private $log = [];

    public function __construct($name)
    {
        $this->name = $name;
        $this->hp = self::MAX_HP;
        $this->level = 1;

        $this->log[] = "Создан персонаж $name";
    }

    public function takeDamage($dmg)
    {
        $this->hp -= $dmg;

        if ($this->hp < 0) {
            $this->hp = 0;
        }

        $this->log[] = "Получен урон: $dmg";
    }

    public function heal($amount)
    {
        $this->hp += $amount;

        if ($this->hp > self::MAX_HP) {
            $this->hp = self::MAX_HP;
        }

        $this->log[] = "Восстановлено здоровья: $amount";
    }

    public function levelUp()
    {
        $this->level++;
        $this->log[] = "Уровень повышен до $this->level";
    }

    public function __toString()
    {
        return "Герой $this->name: HP $this->hp/" . self::MAX_HP . ", уровень $this->level";
    }

    public function __call($name, $args)
    {
        if (str_starts_with($name, "attackWith")) {
            $weapon = substr($name, 10);
            $damage = rand(self::MIN_DAMAGE, self::MAX_DAMAGE);
            $enemy = $args[0];

            $this->log[] = "Атака оружием $weapon по $enemy: урон $damage";

            echo "Атака оружием $weapon по $enemy: урон $damage<br>";
        } else {
            echo "Такой способности нет<br>";
        }
    }

    public function printLog()
    {
        echo "<ol>";

        foreach ($this->log as $item) {
            echo "<li>$item</li>";
        }

        echo "</ol>";
    }
}

$hero = new GameCharacter("Артур");

$hero->attackWithSword("Дракон");
$hero->attackWithBow("Орк");
$hero->attackWithAxe("Гоблин");

$hero->takeDamage(20);
$hero->heal(10);
$hero->levelUp();

echo "<br>$hero";

echo "<h3>Журнал событий</h3>";
$hero->printLog();
?>