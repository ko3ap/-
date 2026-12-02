<?php
abstract class Animal
{
    protected $name;

    public function __construct($name)
    {
        $this->name = $name;
    }

    abstract public function makeSound();

    public function introduce()
    {
        echo "Меня зовут $this->name, и я говорю: " . $this->makeSound() . "<br>";
    }
}

interface Pet
{
    public function play();
}

class Dog extends Animal implements Pet
{
    public function makeSound()
    {
        return "Гав!";
    }

    public function play()
    {
        echo "$this->name играет с мячом<br>";
    }
}

class Cat extends Animal implements Pet
{
    public function makeSound()
    {
        return "Мяу!";
    }

    public function play()
    {
        echo "$this->name играет с клубком<br>";
    }
}

class Cow extends Animal
{
    public function makeSound()
    {
        return "Му-у!";
    }
}

$animals = [
    new Dog("Шарик"),
    new Cat("Мурка"),
    new Cow("Бурёнка")
];

foreach ($animals as $animal) {
    $animal->introduce();
}

echo "<h3>Домашние животные</h3>";

foreach ($animals as $animal) {
    if ($animal instanceof Pet) {
        $animal->play();
    }
}


trait Formatter
{
    public static $uppercase = true;

    public function format($text)
    {
        if (self::$uppercase) {
            $text = mb_strtoupper($text);
        }

        return "[" . date("d.m.Y H:i") . "] " . $text;
    }
}

interface Notifiable
{
    public function send($message);
    public function getChannel();
}

abstract class Notification implements Notifiable
{
    use Formatter;

    protected $recipient;

    public function __construct($recipient)
    {
        $this->recipient = $recipient;
    }

    public function log($message)
    {
        echo $this->format($message);
        echo " | Канал: " . $this->getChannel();
        echo " | Получатель: $this->recipient<br>";
    }

    abstract public function send($message);
}

class EmailNotification extends Notification
{
    public function send($message)
    {
        echo "Письмо отправлено на $this->recipient: $message<br>";
    }

    public function getChannel()
    {
        return "Email";
    }
}

class SmsNotification extends Notification
{
    public function send($message)
    {
        echo "SMS отправлено на номер $this->recipient: $message<br>";
    }

    public function getChannel()
    {
        return "SMS";
    }
}

class PushNotification extends Notification
{
    public function send($message)
    {
        echo "Push-уведомление отправлено пользователю $this->recipient: $message<br>";
    }

    public function getChannel()
    {
        return "Push";
    }
}

function notifyAll(array $channels, $message)
{
    foreach ($channels as $ch) {
        $ch->send($message);
        $ch->log($message);
    }
}

$email = new EmailNotification("user@mail.ru");
$sms = new SmsNotification("+79991234567");
$push = new PushNotification("Пользователь 1");

$channels = [$email, $sms, $push];

notifyAll($channels, "Завтра переносится пара по информатике");
?>