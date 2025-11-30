<?php

require_once 'PersonajeJuego.php';

/**
 * Personaje concreto: Guerrero
 */
class Guerrero implements PersonajeJuego
{
    public function getDescripcion(): string
    {
        return "⚔️ Guerrero";
    }

    public function getAtaque(): int
    {
        return 50;
    }
}
