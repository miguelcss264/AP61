<?php
class Average {
    public function calcularPromedio($a, $b, $c) {
        return ($a + $b + $c) / 3;
    }
}

// Ejemplo:
$avg = new Average();
echo "Promedio: " . $avg->calcularPromedio(4, 6, 8);
?>