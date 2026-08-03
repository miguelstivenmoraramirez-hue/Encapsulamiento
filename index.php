<?php

require_once("../clases/persona.php");

// Crear los 3 objetos
$persona1 = new Persona("Miguel", 20, "Masculino", "123456789", "3001111111");
$persona2 = new Persona("Angy", 18, "Femenino", "987654321", "3002222222");
$persona3 = new Persona("Luis", 15, "Masculino", "456789123", "3003333333");

// Datos incorrectos (simulan entradas del usuario)
$persona1->setEdad("18");
$persona2->setNombre("");
$persona3->setTelefono("31155555555");

echo "<h2>Persona 1</h2>";
echo "Nombre: " . $persona1->getNombre() . "<br>";
echo "Edad: " . $persona1->getEdad() . "<br>";

echo "Sexo: " . $persona1->getSexo() . "<br>";
echo "Documento: " . $persona1->getDocumento() . "<br>";
echo "Telefono: " . $persona1->getTelefono() . "<br>";

echo "<h2>Persona 2</h2>";
echo "Nombre: " . $persona2->getNombre() . "<br>";
echo "Edad: " . $persona2->getEdad() . "<br>";

echo "Sexo: " . $persona2->getSexo() . "<br>";
echo "Documento: " . $persona2->getDocumento() . "<br>";
echo "Telefono: " . $persona2->getTelefono() . "<br>";

echo "<h2>Persona 3</h2>";
echo "Nombre: " . $persona3->getNombre() . "<br>";
echo "Edad: " . $persona3->getEdad() . "<br>";
echo "Sexo: " . $persona3->getSexo() . "<br>";
echo "Documento: " . $persona3->getDocumento() . "<br>";
echo "Telefono: " . $persona3->getTelefono() . "<br>";

?>