<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");
//controlador
$barraUbi =
    [
        [
            "nombre" => "Inicio",
            "enlace" => "/index.php"
        ],
        [
            "nombre" => "Pruebas",
        ]
    ];

//dibuja la plantilla de la vista
inicioCabecera("PRUEBAS");
cabecera();
finCabecera();
inicioCuerpo("PRUEBAS", $barraUbi);
cuerpo(); //llamo a la vista
finCuerpo();
// **********************************************************


//vista
function cabecera() {}

//vista
function cuerpo()
{
?>
    <br>
    <h3>Páginas de pruebas.</h3>
    <a href="./basicas.php">Funcionamiento básico</a><br>
    <a href="./pasopar.php">Paso parámetros</a><br>
    <a href="./array.php">Prueba arrays</a><br>
    <a href="./cadenas.php">Prueba cadenas</a><br>
    <a href="./expresionesRegulares.php">Prueba expresiones regulares</a><br>
    <a href="./index_funciones.php">Prueba funciones</a><br>
    <a href="./clases.php">Prueba clases</a><br>
    <a href="./pagformulario.php">Prueba formularios</a><br>
    <a href="./cargapagina.php">Ejemplo de como cargar otra página</a><br>
    <a href="./otrapagina.php">La otra página</a><br>
    <a href="./pruebaFicheros.php">Prueba ficheros</a><br>
    <a href="./pruebaImagen.php">Prueba imagen</a><br>
    <a href="./pruebaCookies.php">Prueba cookies</a><br>
    <a href="./pruebaBaseDatos.php">Prueba bases de datos</a><br>
<?php
}
