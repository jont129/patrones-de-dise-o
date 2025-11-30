<?php

require_once 'EstrategiaSalida.php';

/**
 * Contexto que utiliza una estrategia de salida
 */
class ContextoMensaje
{
    private EstrategiaSalida $estrategia;

    public function setEstrategia(EstrategiaSalida $estrategia): void
    {
        $this->estrategia = $estrategia;
    }

    public function ejecutarSalida(string $mensaje): void
    {
        if (!isset($this->estrategia)) {
            throw new Exception("No se ha definido una estrategia de salida");
        }

        $this->estrategia->mostrarMensaje($mensaje);
    }
}
