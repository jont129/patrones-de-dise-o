<?php

require_once 'PersonajeJuego.php';

/**
 * Decorador base para armas
 */
abstract class ArmaDecorator implements PersonajeJuego
{
    protected PersonajeJuego $personaje;

    public function __construct(PersonajeJuego $personaje)
    {
        $this->personaje = $personaje;
    }

    public function getDescripcion(): string
    {
        return $this->personaje->getDescripcion();
    }

    public function getAtaque(): int
    {
        return $this->personaje->getAtaque();
    }
}
