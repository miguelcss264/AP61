<?php
class Triangle {
    public $a;
    public $b;
    public $c;

    public function __construct($a, $b, $c) {
        $this->a = $a;
        $this->b = $b;
        $this->c = $c;
    }

    public function getPerimeter() {
        return $this->a + $this->b + $this->c;
    }

    public function getArea() {
        $s = $this->getPerimeter() / 2;
        return sqrt($s * ($s - $this->a) * ($s - $this->b) * ($s - $this->c));
    }
}

// Ejemplo:
$tri = new Triangle(3, 4, 5);
echo "Perímetro: ".$tri->getPerimeter()."<br>";
echo "Área: ".$tri->getArea();
?>