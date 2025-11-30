<?php

require_once 'EstrategiaSalida.php';

/**
 * Estrategia concreta: Salida en formato JSON
 */
class SalidaJSON implements EstrategiaSalida
{
    public function mostrarMensaje(string $mensaje): void
    {
        $datos = [
            'tipo' => 'mensaje',
            'contenido' => $mensaje,
            'timestamp' => date('Y-m-d H:i:s'),
            'formato' => 'JSON'
        ];

        echo "📋 SALIDA EN FORMATO JSON:\n";
        echo json_encode($datos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n";
    }
}
