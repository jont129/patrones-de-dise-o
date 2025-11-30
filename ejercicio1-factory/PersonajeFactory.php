<?php

require_once 'Esqueleto.php';
require_once 'Zombi.php';

/**
 * Factory para crear personajes según el nivel del juego
 */
class PersonajeFactory
{

    /**
     * Crea un personaje según el nivel especificado
     * 
     * @param string $nivel El nivel del juego ('facil' o 'dificil')
     * @return Personaje El personaje creado
     * @throws Exception Si el nivel no es válido
     */
    public static function crearPersonaje(string $nivel): Personaje
    {
        $nivel = strtolower($nivel);

        switch ($nivel) {
            case 'facil':
                return new Esqueleto();
            case 'dificil':
                return new Zombi();
            default:
                throw new Exception("Nivel no válido. Use 'facil' o 'dificil'");
        }
    }
}
