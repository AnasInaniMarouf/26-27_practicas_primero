<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");

mysqli_report(MYSQLI_REPORT_OFF);

//controlador

//datos basicos

$usuario=getenv("MYSQL_USER");
$contrasenia=getenv("MYSQL_PASSWORD");
$servidor=getenv("MYSQL_SERVIDOR");
$basedatos=getenv("MYSQL_DATABASE");


$bd = mysqli_connect($servidor, $usuario, $contrasenia,$basedatos);
if (!$bd)
    {
        paginaerror("No se ha podido conectar a la base de datos");
        exit;
    }
$bd->set_charset("utf8");

$consulta = mysqli_query($bd, "SELECT * from personas ");

$filas = [];

while($fila = mysqli_fetch_assoc($consulta)) {
    $fila["enlace"] = "<a href='\abrir.php?'id={$fila['id_persona']}<img src'/imagenes/24x24/ver.png' alt='ver'></a>";

    $filas[] = $fila;
}

$fila = mysqli_fetch_assoc($consulta);


//dibuja la plantilla de la vista
inicioCabecera("Mi aplicacion");
cabecera();
finCabecera();
inicioCuerpo("BASE datos");
cuerpo($filas);  //llamo a la vista
finCuerpo();
// **********************************************************

//vista
function cabecera() 
{
    ?>
    <!-- esto va en el head -->
    <?php   



}

//vista
function cuerpo(array $filas)
{
?>
    <br><br>
    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Operaciones</th>
            </tr>
        </thead>
        <tbody>
            <tr>
            <?php
                foreach($filas as $fila) { ?>
                    <th><?php echo $fila["nombre"]; ?></th>
                    <th><?php echo $fila["enlace"]; ?></th>
            <?php } ?>
            </tr>
        </tbody>
    </table>
<?php

}
