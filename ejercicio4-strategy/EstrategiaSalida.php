<?php

/**
 * Interfaz Strategy para diferentes tipos de salida de mensajes
 */
interface EstrategiaSalida
{
    public function mostrarMensaje(string $mensaje): void;
}
