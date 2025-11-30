# 🎯 Ejercicios de Patrones de Diseño en PHP

Este repositorio contiene 4 ejercicios prácticos sobre patrones de diseño implementados en PHP.

## 📋 Contenido

### Ejercicio 1: Patrón Factory
**Directorio:** `ejercicio1-factory/`

Sistema de creación de personajes para un videojuego que genera diferentes enemigos según el nivel de dificultad.

- **Nivel Fácil:** Crea un Esqueleto
- **Nivel Difícil:** Crea un Zombi

**Archivos:**
- `Personaje.php` - Interfaz base
- `Esqueleto.php` - Personaje para nivel fácil
- `Zombi.php` - Personaje para nivel difícil
- `PersonajeFactory.php` - Factory para crear personajes
- `demo.php` - Demostración del patrón

**Ejecutar:**
```bash
cd ejercicio1-factory
php demo.php
```

---

### Ejercicio 2: Patrón Adapter
**Directorio:** `ejercicio2-adapter/`

Sistema de compatibilidad que permite abrir archivos de Windows 7 (Word, Excel, PowerPoint) en Windows 10.

**Archivos:**
- `ArchivoWindows7.php` - Clases de archivos de Windows 7
- `IArchivoWindows10.php` - Interfaz para Windows 10
- `AdaptadorWindows10.php` - Adaptador de compatibilidad
- `demo.php` - Demostración del patrón

**Ejecutar:**
```bash
cd ejercicio2-adapter
php demo.php
```

---

### Ejercicio 3: Patrón Decorator
**Directorio:** `ejercicio3-decorator/`

Sistema que permite añadir diferentes armas a personajes de videojuegos de forma dinámica.

**Personajes:**
- Guerrero
- Mago

**Armas disponibles:**
- Espada (+25 ataque)
- Arco (+20 ataque)
- Hacha (+30 ataque)
- Varita Mágica (+35 ataque)

**Archivos:**
- `PersonajeJuego.php` - Interfaz base
- `Guerrero.php` - Personaje Guerrero
- `Mago.php` - Personaje Mago
- `ArmaDecorator.php` - Decorador base
- `EspadaDecorator.php`, `ArcoDecorator.php`, `HachaDecorator.php`, `VaritaMagicaDecorator.php` - Decoradores de armas
- `demo.php` - Demostración del patrón

**Ejecutar:**
```bash
cd ejercicio3-decorator
php demo.php
```

---

### Ejercicio 4: Patrón Strategy
**Directorio:** `ejercicio4-strategy/`

Sistema de salida de mensajes con diferentes estrategias de visualización.

**Estrategias disponibles:**
- Salida por consola (formato visual)
- Salida en formato JSON
- Salida a archivo TXT

**Archivos:**
- `EstrategiaSalida.php` - Interfaz Strategy
- `SalidaConsola.php` - Estrategia de consola
- `SalidaJSON.php` - Estrategia JSON
- `SalidaArchivoTXT.php` - Estrategia de archivo
- `ContextoMensaje.php` - Contexto que usa las estrategias
- `demo.php` - Demostración del patrón

**Ejecutar:**
```bash
cd ejercicio4-strategy
php demo.php
```

---

## 🚀 Requisitos

- PHP 7.4 o superior
- Ninguna dependencia externa requerida

## 📦 Estructura del Proyecto

```
ejercicios-patrones-de-diseño/
├── ejercicio1-factory/
│   ├── Personaje.php
│   ├── Esqueleto.php
│   ├── Zombi.php
│   ├── PersonajeFactory.php
│   └── demo.php
├── ejercicio2-adapter/
│   ├── ArchivoWindows7.php
│   ├── IArchivoWindows10.php
│   ├── AdaptadorWindows10.php
│   └── demo.php
├── ejercicio3-decorator/
│   ├── PersonajeJuego.php
│   ├── Guerrero.php
│   ├── Mago.php
│   ├── ArmaDecorator.php
│   ├── EspadaDecorator.php
│   ├── ArcoDecorator.php
│   ├── HachaDecorator.php
│   ├── VaritaMagicaDecorator.php
│   └── demo.php
├── ejercicio4-strategy/
│   ├── EstrategiaSalida.php
│   ├── SalidaConsola.php
│   ├── SalidaJSON.php
│   ├── SalidaArchivoTXT.php
│   ├── ContextoMensaje.php
│   └── demo.php
└── README.md
```

## 🎓 Patrones Implementados

1. **Factory Pattern** - Creación de objetos sin especificar la clase exacta
2. **Adapter Pattern** - Permite que interfaces incompatibles trabajen juntas
3. **Decorator Pattern** - Añade funcionalidad a objetos dinámicamente
4. **Strategy Pattern** - Define una familia de algoritmos intercambiables

## ✅ Criterios de Evaluación

- ✅ Ejercicio 1: Aplicación del patrón Factory - 2 puntos
- ✅ Ejercicio 2: Aplicación del patrón Adapter - 2 puntos
- ✅ Ejercicio 3: Aplicación del patrón Decorator - 2 puntos
- ✅ Ejercicio 4: Aplicación del patrón Strategy - 2 puntos
- ✅ Completitud y corrección de los programas - 1 punto
- ✅ Organización y claridad del código - 1 punto

## 👨‍💻 Autor

Ejercicios desarrollados para la actividad de Patrones de Diseño en PHP.

## 📝 Notas

- Cada ejercicio es independiente y puede ejecutarse por separado
- Los archivos `demo.php` muestran ejemplos de uso de cada patrón
- El código incluye comentarios explicativos en español
- Se utilizan emojis para mejorar la visualización de la salida
