<?php

require_once 'ContextoMensaje.php';
require_once 'SalidaConsola.php';
require_once 'SalidaJSON.php';
require_once 'SalidaArchivoTXT.php';

echo "=== PATRÓN STRATEGY - SISTEMA DE SALIDA DE MENSAJES ===\n\n";

$contexto = new ContextoMensaje();
$mensaje = "Hola! Este es un mensaje de prueba del patrón Strategy";

// 1. Salida por consola
echo "1️⃣ ESTRATEGIA: CONSOLA\n";
$contexto->setEstrategia(new SalidaConsola());
$contexto->ejecutarSalida($mensaje);
echo "\n";

// 2. Salida en formato JSON
echo "2️⃣ ESTRATEGIA: JSON\n";
$contexto->setEstrategia(new SalidaJSON());
$contexto->ejecutarSalida($mensaje);
echo "\n";

// 3. Salida a archivo TXT
echo "3️⃣ ESTRATEGIA: ARCHIVO TXT\n";
$contexto->setEstrategia(new SalidaArchivoTXT('mensajes_output.txt'));
$contexto->ejecutarSalida($mensaje);
echo "\n";

// Demostración de cambio dinámico de estrategia
echo "--- CAMBIO DINÁMICO DE ESTRATEGIA ---\n\n";

$mensajes = [
    "Primer mensaje - por consola",
    "Segundo mensaje - en JSON",
    "Tercer mensaje - a archivo"
];

$estrategias = [
    new SalidaConsola(),
    new SalidaJSON(),
    new SalidaArchivoTXT('mensajes_output.txt')
];

for ($i = 0; $i < count($mensajes); $i++) {
    echo "Mensaje " . ($i + 1) . ":\n";
    $contexto->setEstrategia($estrategias[$i]);
    $contexto->ejecutarSalida($mensajes[$i]);
    echo "\n";
}

echo "✅ Patrón Strategy permite cambiar el comportamiento de salida dinámicamente!\n";
