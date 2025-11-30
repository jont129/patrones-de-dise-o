<?php

require_once 'ArmaDecorator.php';

/**
 * Decorador concreto: Varita Mágica
 */
class VaritaMagicaDecorator extends ArmaDecorator
{
    public function getDescripcion(): string
    {
        return $this->personaje->getDescripcion() . " + 🪄 Varita Mágica";
    }

    public function getAtaque(): int
    {
        return $this->personaje->getAtaque() + 35;
    }
}
