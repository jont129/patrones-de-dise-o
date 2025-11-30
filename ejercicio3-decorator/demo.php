<?php

require_once 'Guerrero.php';
require_once 'Mago.php';
require_once 'EspadaDecorator.php';
require_once 'ArcoDecorator.php';
require_once 'HachaDecorator.php';
require_once 'VaritaMagicaDecorator.php';

echo "=== PATRÓN DECORATOR - SISTEMA DE ARMAS ===\n\n";

// Guerrero sin armas
$guerrero = new Guerrero();
echo "--- GUERRERO BASE ---\n";
echo "Descripción: " . $guerrero->getDescripcion() . "\n";
echo "Ataque: " . $guerrero->getAtaque() . "\n\n";

// Guerrero con espada
$guerreroConEspada = new EspadaDecorator($guerrero);
echo "--- GUERRERO CON ESPADA ---\n";
echo "Descripción: " . $guerreroConEspada->getDescripcion() . "\n";
echo "Ataque: " . $guerreroConEspada->getAtaque() . "\n\n";

// Guerrero con espada y hacha (decoradores múltiples)
$guerreroConEspadaYHacha = new HachaDecorator($guerreroConEspada);
echo "--- GUERRERO CON ESPADA Y HACHA ---\n";
echo "Descripción: " . $guerreroConEspadaYHacha->getDescripcion() . "\n";
echo "Ataque: " . $guerreroConEspadaYHacha->getAtaque() . "\n\n";

// Mago sin armas
$mago = new Mago();
echo "--- MAGO BASE ---\n";
echo "Descripción: " . $mago->getDescripcion() . "\n";
echo "Ataque: " . $mago->getAtaque() . "\n\n";

// Mago con varita mágica
$magoConVarita = new VaritaMagicaDecorator($mago);
echo "--- MAGO CON VARITA MÁGICA ---\n";
echo "Descripción: " . $magoConVarita->getDescripcion() . "\n";
echo "Ataque: " . $magoConVarita->getAtaque() . "\n\n";

// Mago con varita mágica y arco
$magoConVaritaYArco = new ArcoDecorator($magoConVarita);
echo "--- MAGO CON VARITA MÁGICA Y ARCO ---\n";
echo "Descripción: " . $magoConVaritaYArco->getDescripcion() . "\n";
echo "Ataque: " . $magoConVaritaYArco->getAtaque() . "\n\n";

echo "✅ Patrón Decorator permite añadir armas dinámicamente a los personajes!\n";
