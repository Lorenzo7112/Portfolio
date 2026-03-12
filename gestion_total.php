<?php
// -------------------- CONEXIÓN --------------------
$conexion = mysqli_connect("localhost","root","","cursos");

if(!$conexion){
    die("Error de conexión: " . mysqli_connect_error());
}

// -------------------- CREAR TABLAS (solo si no existen) --------------------
$sql1 = "CREATE TABLE IF NOT EXISTS cursos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) UNIQUE NOT NULL,
    aula VARCHAR(20)
);";
mysqli_query($conexion,$sql1);

$sql2 = "CREATE TABLE IF NOT EXISTS alumnos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    id_curso INT,
    FOREIGN KEY(id_curso) REFERENCES cursos(id)
);";
mysqli_query($conexion,$sql2);

// -------------------- INSERTAR CURSOS INICIALES (solo la primera vez) --------------------
$sql3="INSERT IGNORE INTO cursos (nombre,aula)
      VALUES ('PHP Básico','Aula 101'),('Diseño Web','Aula 202'),('BBDD Avanzada','Aula 303');";
mysqli_query($conexion,$sql3);

// -------------------- ELIMINAR ALUMNO --------------------
if(isset($_GET["del"])){
    $id=$_GET["del"];
    $stmt = mysqli_prepare($conexion, "DELETE FROM alumnos WHERE id=?");
    mysqli_stmt_bind_param($stmt,"i",$id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("Location: formulario.php");
    exit;
}

// -------------------- CARGAR DATOS PARA EDITAR --------------------
$fila = null;
if(isset($_GET["edit"])){
    $id = $_GET["edit"];
    $stmt = mysqli_prepare($conexion, "SELECT * FROM alumnos WHERE id=?");
    mysqli_stmt_bind_param($stmt,"i",$id);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
    $fila = mysqli_fetch_assoc($resultado);
    mysqli_stmt_close($stmt);
}

// -------------------- INSERTAR O ACTUALIZAR ALUMNO --------------------
if($_SERVER["REQUEST_METHOD"]=="POST"){
    $nombre = $_POST["nombre"];
    $curso  = $_POST["cursos"];

    if(isset($_POST["id"]) && $_POST["id"]!=""){
        // UPDATE
        $id = $_POST["id"];
        $stmt = mysqli_prepare($conexion, "UPDATE alumnos SET nombre=?, id_curso=? WHERE id=?");
        mysqli_stmt_bind_param($stmt,"sii",$nombre,$curso,$id);
    } else {
        // INSERT
        $stmt = mysqli_prepare($conexion, "INSERT INTO alumnos(nombre,id_curso) VALUES (?,?)");
        mysqli_stmt_bind_param($stmt,"si",$nombre,$curso);
    }

    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("Location: formulario.php");
    exit;
}
?>