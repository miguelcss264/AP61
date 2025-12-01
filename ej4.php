<?php
class Complex {
    public $real;
    public $imag;

    public function __construct($real, $imag) {
        $this->real = $real;
        $this->imag = $imag;
    }

    public function add(Complex $c) {
        return new Complex($this->real + $c->real, $this->imag + $c->imag);
    }

    public function sub(Complex $c) {
        return new Complex($this->real - $c->real, $this->imag - $c->imag);
    }

    public function mul(Complex $c) {
        $real = $this->real * $c->real - $this->imag * $c->imag;
        $imag = $this->real * $c->imag + $this->imag * $c->real;
        return new Complex($real, $imag);
    }

    public function __toString() {
        $sign = ($this->imag >= 0) ? "+" : "-";
        return "{$this->real} {$sign} " . abs($this->imag) . "j";
    }
}

$c1 = new Complex(3, 4);
$c2 = new Complex(1, -2);

echo "Suma: " . $c1->add($c2) . "<br>";
echo "Resta: " . $c1->sub($c2) . "<br>";
echo "Producto: " . $c1->mul($c2);
?>