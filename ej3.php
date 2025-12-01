<?php
class Empleado {
    public $nombre;
    public $salarioHora;
    public $horasDia;

    public function __construct($nombre, $salarioHora, $horasDia) {
        $this->nombre = $nombre;
        $this->salarioHora = $salarioHora;
        $this->horasDia = $horasDia;
    }

    public function getInfo() {
        return $this->salarioHora * $this->horasDia * 30;
    }

    public function AddSal() {
        if ($this->getInfo() < 500) {
            $this->salarioHora += 10;
        }
    }

    public function AddWork() {
        if ($this->horasDia > 6) {
            $this->salarioHora += 5;
        }
    }

    public function salarioFinal() {
        $this->AddSal();
        $this->AddWork();
        return $this->getInfo();
    }
}

$emp = new Empleado("Juan", 10, 7);
echo "Salario final: ".$emp->salarioFinal();
?>