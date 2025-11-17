<?php
$animal = new class("Dog") {
    public $species;

    function __construct($species) {
        $this->species = $species;
    }

    function makeSound() {
        switch ($this->species) {
            case "Dog":
                echo "Woof!\n";
                break;
            case "Cat":
                echo "Meow!\n";
                break;
            case "Cow":
                echo "Moo!\n";
                break;
            default:
                echo "Unknown animal sound\n";
        }
    }
};

$animal->makeSound();
echo "Species: " . $animal->species . "\n";
?>