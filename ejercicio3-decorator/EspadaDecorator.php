<?php

require_once 'ArmaDecorator.php';

/**
 * Decorador concreto: Espada
 */
class EspadaDecorator extends ArmaDecorator
{
    public function getDescripcion(): string
    {
        return $this->personaje->getDescripcion() . " + 🗡️ Espada";
    }

    public function getAtaque(): int
    {
        return $this->personaje->getAtaque() + 25;
    }
}
