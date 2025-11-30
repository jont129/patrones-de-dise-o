<?php

require_once 'AdaptadorWindows10.php';

echo "=== PATRÓN ADAPTER - COMPATIBILIDAD WINDOWS 7/10 ===\n\n";

// Crear archivos de Windows 7
$archivoWord = new WordWindows7("Documento.docx", "Este es un documento de texto");
$archivoExcel = new ExcelWindows7("Hoja_Calculo.xlsx", "Datos financieros 2024");
$archivoPowerPoint = new PowerPointWindows7("Presentacion.pptx", "Slides de la reunión");

echo "--- Intentando abrir archivos de Windows 7 en Windows 10 ---\n\n";

// Usar el adaptador para abrir archivo Word
echo "1️⃣ ARCHIVO WORD:\n";
$adaptadorWord = new AdaptadorWindows10($archivoWord);
echo $adaptadorWord->abrirEnWindows10() . "\n\n";

// Usar el adaptador para abrir archivo Excel
echo "2️⃣ ARCHIVO EXCEL:\n";
$adaptadorExcel = new AdaptadorWindows10($archivoExcel);
echo $adaptadorExcel->abrirEnWindows10() . "\n\n";

// Usar el adaptador para abrir archivo PowerPoint
echo "3️⃣ ARCHIVO POWERPOINT:\n";
$adaptadorPowerPoint = new AdaptadorWindows10($archivoPowerPoint);
echo $adaptadorPowerPoint->abrirEnWindows10() . "\n\n";

echo "✅ Todos los archivos de Windows 7 fueron abiertos exitosamente en Windows 10!\n";
