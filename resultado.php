<?php
require_once 'modelo/motor.php';
require_once 'modelo/auto.php';
require_once 'modelo/cliente.php';
require_once 'modelo/concesionaria.php';

$motor1 = new Motor();
$motor1->Tipo = "A";
$motor1->Potencia = "Alta";

$motor2 = new Motor();
$motor2->Tipo = "B";
$motor2->Potencia = "Baja";

$auto1 = new Auto();
$auto1->Marca = "Toyota";
$auto1->Modelo = "F100";
$auto1->Motor []= $motor1;

$auto2 = new Auto();
$auto2->Marca = "Ford";
$auto2->Modelo = "Focus";
$auto2->Motor []= $motor2;

$cliente = new Cliente();
$cliente->Nombre = $_POST["nombre"];
$cliente->Apellido = $_POST["apellido"];

$concesionaria = new Concesionaria();
$concesionaria->Nombre = "Pesado Castro";
$concesionaria->Cliente = $cliente;
$concesionaria->Autos []= $auto1;
$concesionaria->Autos []= $auto2;
$concesionaria->mostrarConcesionaria();