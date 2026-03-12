<?php
//Abrimos la conexión a la base de datos
$conexion=mysqli_connect("localhost","root","","cursos");

//Verificamos la conexión con la base de datos
if(!$conexion){
    die ("Error de conexión con la base de datos." . mysqli_connect_error());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cursos</title>
</head>
<body>
<form action="gestion_total.php" method="post"> 

<input type="hidden" name="id" value="<?php echo isset($fila['id']) ? $fila['id'] : ''; ?>">>
<label>Nombre:</label>
<input type="text" name="nombre"><br>

<label>Curso</label>
<select name="cursos">
    <option value="1">PHP Básico</option>
    <option value="2">BBDD Avanzado</option>
    <option value="3">Diseño Web</option>
</select><br>

<button type="submit">Enviar</button>

</form>

<?php
//Creamos la consulta JOIN
$sql5="SELECT a.id AS ID,a.nombre AS Alumno,c.nombre AS Curso,c.aula AS Aula
      FROM cursos c
      LEFT JOIN alumnos a
      ON a.id_curso=c.id;";
        
        //Ejecutamos la consulta
        $resultado=mysqli_query($conexion,$sql5);
            
        
?>

<h2>Lista de alumnos</h2>

<table border="1">

<tr>
<th>Alumno</th>
<th>Curso</th>
<th>Aula</th>
<th>Acciones</th>
</tr>

<?php

while($fila = mysqli_fetch_assoc($resultado)){

echo "<tr>";

echo "<td>".$fila["Alumno"]."</td>";
echo "<td>".$fila["Curso"]."</td>";
echo "<td>".$fila["Aula"]."</td>";

echo "<td>
<a href='gestion_total.php?edit=".$fila["id"]."'>Editar</a>
<a href='gestion_total.php?del=".$fila["id"]."'>Eliminar</a>
</td>";

echo "</tr>";

}

?>

</table>

</body>
</html>