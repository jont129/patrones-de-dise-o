<?php

require_once 'ArmaDecorator.php';

/**
 * Decorador concreto: Arco
 */
class ArcoDecorator extends ArmaDecorator
{
    public function getDescripcion(): string
    {
        return $this->personaje->getDescripcion() . " + 🏹 Arco";
    }

    public function getAtaque(): int
    {
        return $this->personaje->getAtaque() + 20;
    }
}
