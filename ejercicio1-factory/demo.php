<?php

require_once 'PersonajeFactory.php';

echo "=== PATRÓN FACTORY - CREACIÓN DE PERSONAJES ===\n\n";

// Crear personaje para nivel fácil
echo "🎮 Nivel: FÁCIL\n";
$personajeFacil = PersonajeFactory::crearPersonaje('facil');
echo "Personaje creado: " . $personajeFacil->getNombre() . "\n";
echo "Velocidad: " . $personajeFacil->getVelocidad() . "\n";
echo "Ataque: " . $personajeFacil->atacar() . "\n\n";

// Crear personaje para nivel difícil
echo "🎮 Nivel: DIFÍCIL\n";
$personajeDificil = PersonajeFactory::crearPersonaje('dificil');
echo "Personaje creado: " . $personajeDificil->getNombre() . "\n";
echo "Velocidad: " . $personajeDificil->getVelocidad() . "\n";
echo "Ataque: " . $personajeDificil->atacar() . "\n\n";

// Intentar crear con nivel inválido
try {
    echo "🎮 Nivel: MEDIO (inválido)\n";
    $personajeInvalido = PersonajeFactory::crearPersonaje('medio');
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
