<?php
class ClaseConexionCRUD
{
    private $host = "localhost";
    private $usuario = "root";
    private $password = "Vamer_1027";
    private $bd = "escuela_biblica2";
    private $puerto = 3306;
    private $conexion;

    public function __construct()
    {
        $this->conexion = new mysqli(
            $this->host,
            $this->usuario,
            $this->password,
            $this->bd,
            $this->puerto
        );

        if ($this->conexion->connect_error)
        {
            die("Error de conexión: " . $this->conexion->connect_error);
        }
    }

    public function listar($tabla)
    {
        
        return $this->conexion->query("SELECT * FROM $tabla");
    }

    public function insertar($tabla, $datos) {
    $campos = implode(",", array_keys($datos));
    $placeholders = implode(",", array_fill(0, count($datos), "?"));
    $sql = "INSERT INTO $tabla ($campos) VALUES ($placeholders)";
    $stmt = $this->conexion->prepare($sql);
    $stmt->bind_param(str_repeat("s", count($datos)), ...array_values($datos));
    return $stmt->execute();
    }

    public function actualizar($tabla, $idCampo, $id, $datos)
    {
        $set = "";

        foreach($datos as $campo => $valor)
        {
            $set .= "$campo='$valor',";
        }

        $set = rtrim($set,",");

        $sql = "UPDATE $tabla SET $set WHERE $idCampo=$id";

        return $this->conexion->query($sql);
    }

    public function eliminar($tabla, $idCampo, $id)
    {
        $sql = "DELETE FROM $tabla WHERE $idCampo=$id";

        return $this->conexion->query($sql);
    }

    public function obtenerUno($tabla, $idCampo, $id)
    {
        $sql = "SELECT * FROM $tabla WHERE $idCampo=$id";

        return $this->conexion->query($sql);
    }

    public function obtenerConexion()
    {
        return $this->conexion;
    }

    /* LOGIN */

    public function login($usuario,$password)
    {
        $sql="SELECT * FROM usuario 
              WHERE nombre_usuario='$usuario' 
              AND contraseña='$password'";

        return $this->conexion->query($sql);
    } 


    public function ejecutarSQL($sql) {
    return $this->conexion->query($sql);

    } 
  }
?>