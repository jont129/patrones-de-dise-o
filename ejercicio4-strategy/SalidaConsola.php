<?php

require_once 'EstrategiaSalida.php';

/**
 * Estrategia concreta: Salida por consola
 */
class SalidaConsola implements EstrategiaSalida
{
    public function mostrarMensaje(string $mensaje): void
    {
        $ancho = max(50, strlen($mensaje) + 4);

        echo "┌" . str_repeat("─", $ancho) . "┐\n";
        echo "│ 💻 SALIDA POR CONSOLA" . str_repeat(" ", $ancho - 22) . "│\n";
        echo "├" . str_repeat("─", $ancho) . "┤\n";
        echo "│ " . $mensaje . str_repeat(" ", $ancho - strlen($mensaje) - 1) . "│\n";
        echo "└" . str_repeat("─", $ancho) . "┘\n";
    }
}
