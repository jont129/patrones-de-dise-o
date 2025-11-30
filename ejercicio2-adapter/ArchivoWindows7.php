<?php

/**
 * Clase base para archivos de Windows 7
 */
abstract class ArchivoWindows7
{
    protected string $nombre;
    protected string $contenido;

    public function __construct(string $nombre, string $contenido)
    {
        $this->nombre = $nombre;
        $this->contenido = $contenido;
    }

    abstract public function abrirEnWindows7(): string;
}

/**
 * Archivo Word de Windows 7
 */
class WordWindows7 extends ArchivoWindows7
{
    public function abrirEnWindows7(): string
    {
        return "📄 Abriendo {$this->nombre} en Word 2007 (Windows 7)\nContenido: {$this->contenido}";
    }
}

/**
 * Archivo Excel de Windows 7
 */
class ExcelWindows7 extends ArchivoWindows7
{
    public function abrirEnWindows7(): string
    {
        return "📊 Abriendo {$this->nombre} en Excel 2007 (Windows 7)\nContenido: {$this->contenido}";
    }
}

/**
 * Archivo PowerPoint de Windows 7
 */
class PowerPointWindows7 extends ArchivoWindows7
{
    public function abrirEnWindows7(): string
    {
        return "📽️ Abriendo {$this->nombre} en PowerPoint 2007 (Windows 7)\nContenido: {$this->contenido}";
    }
}
