<?php

/**
 * Interfaz base para todos los personajes
 */
interface Personaje {
    public function atacar(): string;
    public function getVelocidad(): int;
    public function getNombre(): string;
}
