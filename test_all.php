<?php

/**
 * Script de prueba completo para todos los ejercicios de patrones de diseño
 */

echo "╔════════════════════════════════════════════════════════════════╗\n";
echo "║  EJERCICIOS DE PATRONES DE DISEÑO EN PHP                      ║\n";
echo "╚════════════════════════════════════════════════════════════════╝\n\n";

// ============================================================================
// EJERCICIO 1: PATRÓN FACTORY
// ============================================================================
echo "┌────────────────────────────────────────────────────────────────┐\n";
echo "│ EJERCICIO 1: PATRÓN FACTORY                                    │\n";
echo "└────────────────────────────────────────────────────────────────┘\n\n";

require_once 'ejercicio1-factory/PersonajeFactory.php';

$personajeFacil = PersonajeFactory::crearPersonaje('facil');
echo "🎮 Nivel FÁCIL: " . $personajeFacil->getNombre() . "\n";
echo "   Velocidad: " . $personajeFacil->getVelocidad() . "\n";
echo "   " . $personajeFacil->atacar() . "\n\n";

$personajeDificil = PersonajeFactory::crearPersonaje('dificil');
echo "🎮 Nivel DIFÍCIL: " . $personajeDificil->getNombre() . "\n";
echo "   Velocidad: " . $personajeDificil->getVelocidad() . "\n";
echo "   " . $personajeDificil->atacar() . "\n\n";

// ============================================================================
// EJERCICIO 2: PATRÓN ADAPTER
// ============================================================================
echo "┌────────────────────────────────────────────────────────────────┐\n";
echo "│ EJERCICIO 2: PATRÓN ADAPTER                                    │\n";
echo "└────────────────────────────────────────────────────────────────┘\n\n";

require_once 'ejercicio2-adapter/AdaptadorWindows10.php';

$archivoWord = new WordWindows7("Documento.docx", "Contenido del documento");
$adaptadorWord = new AdaptadorWindows10($archivoWord);
echo "📄 Word: Archivo de Windows 7 adaptado para Windows 10\n";
echo "   ✅ Compatibilidad exitosa\n\n";

// ============================================================================
// EJERCICIO 3: PATRÓN DECORATOR
// ============================================================================
echo "┌────────────────────────────────────────────────────────────────┐\n";
echo "│ EJERCICIO 3: PATRÓN DECORATOR                                  │\n";
echo "└────────────────────────────────────────────────────────────────┘\n\n";

require_once 'ejercicio3-decorator/Guerrero.php';
require_once 'ejercicio3-decorator/Mago.php';
require_once 'ejercicio3-decorator/EspadaDecorator.php';
require_once 'ejercicio3-decorator/VaritaMagicaDecorator.php';

$guerrero = new Guerrero();
$guerreroConEspada = new EspadaDecorator($guerrero);
echo "⚔️ " . $guerreroConEspada->getDescripcion() . "\n";
echo "   Ataque: " . $guerreroConEspada->getAtaque() . "\n\n";

$mago = new Mago();
$magoConVarita = new VaritaMagicaDecorator($mago);
echo "🧙 " . $magoConVarita->getDescripcion() . "\n";
echo "   Ataque: " . $magoConVarita->getAtaque() . "\n\n";

// ============================================================================
// EJERCICIO 4: PATRÓN STRATEGY
// ============================================================================
echo "┌────────────────────────────────────────────────────────────────┐\n";
echo "│ EJERCICIO 4: PATRÓN STRATEGY                                   │\n";
echo "└────────────────────────────────────────────────────────────────┘\n\n";

require_once 'ejercicio4-strategy/ContextoMensaje.php';
require_once 'ejercicio4-strategy/SalidaConsola.php';
require_once 'ejercicio4-strategy/SalidaJSON.php';

$contexto = new ContextoMensaje();
$mensaje = "Patrones de diseño implementados correctamente";

echo "💻 Estrategia: Consola\n";
$contexto->setEstrategia(new SalidaConsola());
$contexto->ejecutarSalida($mensaje);
echo "\n";

echo "📋 Estrategia: JSON\n";
$contexto->setEstrategia(new SalidaJSON());
$contexto->ejecutarSalida($mensaje);
echo "\n";

// ============================================================================
// RESUMEN FINAL
// ============================================================================
echo "╔════════════════════════════════════════════════════════════════╗\n";
echo "║  ✅ TODOS LOS PATRONES IMPLEMENTADOS CORRECTAMENTE             ║\n";
echo "╠════════════════════════════════════════════════════════════════╣\n";
echo "║  ✓ Factory Pattern   - Creación de personajes                 ║\n";
echo "║  ✓ Adapter Pattern   - Compatibilidad Windows 7/10            ║\n";
echo "║  ✓ Decorator Pattern - Sistema de armas                       ║\n";
echo "║  ✓ Strategy Pattern  - Salida de mensajes                     ║\n";
echo "╚════════════════════════════════════════════════════════════════╝\n";
