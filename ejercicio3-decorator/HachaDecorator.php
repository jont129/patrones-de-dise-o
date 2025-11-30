<?php

require_once 'ArmaDecorator.php';

/**
 * Decorador concreto: Hacha
 */
class HachaDecorator extends ArmaDecorator
{
    public function getDescripcion(): string
    {
        return $this->personaje->getDescripcion() . " + 🪓 Hacha";
    }

    public function getAtaque(): int
    {
        return $this->personaje->getAtaque() + 30;
    }
}
