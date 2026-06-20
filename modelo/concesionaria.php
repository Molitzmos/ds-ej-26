<?php
class Concesionaria{
    public $Nombre;
    public $Cliente;
    public $Autos =[];

    public function mostrarConcesionaria()
    {
        echo "Nombre Concesionaria " . $this->Nombre. "<br>";
            echo "Nombre Cliente " . $this->Cliente->Nombre . "<br>";
            echo "Apellido " . $this->Cliente->Apellido . "<br>";
        
        foreach ($this->Autos as $auto){
            echo "Marca " . $auto->Marca . "<br>";
            echo "Modelo " . $auto->Modelo . "<br";
            foreach ($auto->Motor as $motor){
                echo "Tipo " . $motor->Tipo . "<br>";
                echo "Potencia " . $motor->Potencia . "<br>";
            }
        }
    }
}