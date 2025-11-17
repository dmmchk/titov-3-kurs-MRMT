<?php
class Shape {
    function area() {
        // Можно оставить как пустой или вернуть 0
        return 0;
    }
}

class Circle extends Shape {
    public $radius;
    

    function __construct($radius) {
        $this->radius = $radius;
    }

    function area() {
        return 3.14 * $this->radius * $this->radius; // Площадь круга
    }
}

$myCircle = new Circle(5);
echo "Area of the circle: " . $myCircle->area() . "\n";
?>