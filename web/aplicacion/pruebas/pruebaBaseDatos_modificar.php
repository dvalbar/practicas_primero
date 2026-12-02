<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");
//controlador

// =======================================================================================
// === BASE DE DATOS ===
mysqli_report(MYSQLI_REPORT_OFF); // Desactiva los informes automáticos de errores y warnings de mysqli

$user = getenv("MYSQL_USER");
$password = getenv("MYSQL_PASSWORD");
$server = getenv("MYSQL_SERVIDOR");
$baseDatos = getenv("MYSQL_DATABASE");

$bd = @mysqli_connect($server, $user, $password, $baseDatos); // Conectar (@ para los warnings)

if (!$bd || $bd->connect_errno) {
    paginaError("No se ha podido conectar a la base de datos");
    exit;
}

$bd->set_charset("utf8"); // Poner UTF-8

$datos = [
    "id_persona" => 0,
    "nombre" => "",
    "domicilio" => "",
    "edad" => 0,
];

// Array donde guardamos los errores del formulario
$errores = [];

// mysqli_query es para ejecutar las consultas

// 1. Recogemos el id tanto de GET como de POST
$id = intval($_POST["id"] ?? $_GET["id"] ?? -1);

if ($id <= 0) {
    paginaError("No se ha indicado la persona");
    exit;
}

// Verificar que existe la persona
$sentencia = "SELECT * from personas where id_persona=$id";
$consulta = mysqli_query($bd, $sentencia);

if (!$consulta) {
    paginaError("Se ha producido un error en base de datos");
    exit;
}

// 2. Guardamos la fila directamente en $datos (y comprobamos que exista)
$datos = $consulta->fetch_assoc();
if (!$datos) {
    paginaError("No existe la persona indicada");
    exit;
}

// Formulario
if (isset($_POST["mod"])) {
    $nombre = "";
    if (isset($_POST["nombre"])) {
        $nombre = mb_trim($_POST["nombre"]);
    }

    // 3. Usar || para que valide bien
    if (!$nombre || !validaCadena($nombre, 10, $nombre)) {
        $nombre = mb_substr($nombre, 0, 10);
        $errores["Nombre"] = "El nombre no puede estar vacio y debe tener 10 caracteres como máximo";
    }

    $datos["nombre"] = $nombre;

    // Actualizamos $datos para que el input mantenga lo escrito
    $datos["nombre"] = $nombre;

    // 4. Si no hay errores, hacemos el UPDATE en la BD
    if (empty($errores)) {

        // Convertir / escapar (Hacerlo siempre !!!)
        $nombre = $bd->escape_string($nombre);
        // $edad = intval($edad);

        $sentenciaUpdate = "UPDATE personas SET " .
            "  nombre='$nombre'" .
            "  WHERE id_persona=$id";

        if (!mysqli_query($bd, $sentenciaUpdate)) {
            paginaError("Error al actualizar en base de datos");
            exit;
        }

        header("Location: pruebaBaseDatos.php");
    }
}

// =======================================================================================

$barraUbi =
    [
        [
            "nombre" => "Inicio",
            "enlace" => "/index.php"
        ],
        [
            "nombre" => "Pruebas",
            "enlace" => "/aplicacion/pruebas/index.php"
        ],
        [
            "nombre" => "Base de Datos"
        ]
    ];

//dibuja la plantilla de la vista
inicioCabecera("PRUEBA BASE DE DATOS");
cabecera();
finCabecera();
inicioCuerpo("Prueba Base de Datos", $barraUbi);
cuerpo($datos, $errores); // 5. Pasamos también $errores a la vista
finCuerpo();
// **********************************************************


//vista
function cabecera() {}

//vista
function cuerpo(array $datos, array $errores = [])
{

?>
    <br>
    <h3>Modificar.</h3>
    <br>
    <?php
    if (!empty($errores)) {
        foreach ($errores as $error) {
            echo "<p style='color:red;'>$error</p>";
        }
    }
    ?>
    <form action="" method="POST">
        <input type="hidden" name="id" value="<?= $datos["id_persona"] ?>">
        Nombre: <input type="text" name="nombre" value="<?= $datos["nombre"] ?>"><br>
        <input type="submit" value="Modificar" name="mod">
    </form>
<?php

}
