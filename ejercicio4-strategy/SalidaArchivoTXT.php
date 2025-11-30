<?php

require_once 'EstrategiaSalida.php';

/**
 * Estrategia concreta: Salida a archivo TXT
 */
class SalidaArchivoTXT implements EstrategiaSalida
{
    private string $nombreArchivo;

    public function __construct(string $nombreArchivo = 'salida.txt')
    {
        $this->nombreArchivo = $nombreArchivo;
    }

    public function mostrarMensaje(string $mensaje): void
    {
        $contenido = "=== MENSAJE GUARDADO ===\n";
        $contenido .= "Fecha: " . date('Y-m-d H:i:s') . "\n";
        $contenido .= "Mensaje: " . $mensaje . "\n";
        $contenido .= "========================\n\n";

        // Guardar en archivo
        file_put_contents($this->nombreArchivo, $contenido, FILE_APPEND);

        echo "📁 SALIDA A ARCHIVO TXT:\n";
        echo "✅ Mensaje guardado exitosamente en '{$this->nombreArchivo}'\n";
        echo "Contenido escrito:\n";
        echo $contenido;
    }
}
