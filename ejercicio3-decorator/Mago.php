<?php

require_once 'PersonajeJuego.php';

/**
 * Personaje concreto: Mago
 */
class Mago implements PersonajeJuego
{
    public function getDescripcion(): string
    {
        return "🧙 Mago";
    }

    public function getAtaque(): int
    {
        return 40;
    }
}
