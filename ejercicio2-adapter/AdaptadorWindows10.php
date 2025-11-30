<?php

require_once 'ArchivoWindows7.php';
require_once 'IArchivoWindows10.php';

/**
 * Adaptador que permite abrir archivos de Windows 7 en Windows 10
 */
class AdaptadorWindows10 implements IArchivoWindows10
{
    private ArchivoWindows7 $archivoWindows7;

    public function __construct(ArchivoWindows7 $archivoWindows7)
    {
        $this->archivoWindows7 = $archivoWindows7;
    }

    /**
     * Adapta el método de Windows 7 para que sea compatible con Windows 10
     */
    public function abrirEnWindows10(): string
    {
        // Obtener el contenido del archivo de Windows 7
        $contenidoOriginal = $this->archivoWindows7->abrirEnWindows7();

        // Adaptar para Windows 10
        $resultado = "🔄 ADAPTADOR ACTIVADO - Convirtiendo formato Windows 7 a Windows 10...\n";
        $resultado .= "✅ Conversión exitosa!\n";
        $resultado .= "🖥️ Windows 10 - Modo de compatibilidad:\n";
        $resultado .= $contenidoOriginal;

        return $resultado;
    }
}
