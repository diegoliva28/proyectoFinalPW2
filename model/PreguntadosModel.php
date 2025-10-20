<?php

class PreguntadosModel{
    private $conexion;
    static  $pkUsuario=0;

    public function __construct($conexion){
        $this->conexion = $conexion;
    }

    public function registrarUsuario($nombreUsuario, $contra, $contraRepetida, $imagen){
        $registroExitoso = true;

        if($contra != $contraRepetida){
            $registroExitoso = false;
        }

        if($registroExitoso){
//            $this->guardarImg($imagen);
            $id= self::$pkUsuario++;;
            $sql = "INSERT INTO usuarios (id, usuario, password,img ) VALUES ('$id','$nombreUsuario','$contra','$imagen')";
            $this->conexion->query($sql);
        }

         return $registroExitoso;
    }

    public function nuevo($nombre, $tipo, $descripcion, $ruta, $numero){
        $sql = "INSERT INTO pokemon (numero, nombre, tipo, descripcion, imagen) VALUES ('$numero', '$nombre', '$tipo', '$descripcion', '$ruta')";
        $this->conexion->query($sql);
    }


    public function guardarImg($imagen){
        move_uploaded_file($imagen["img"]["tmp_name"], "img/" . $imagen["nombre"] . ".png");
        //cambiar de ruta
        return "img/" . $imagen["nombre"] . ".png";
    }
    public function getUserWith($user, $password)
    {
        $sql = "SELECT * FROM usuarios WHERE usuario = '$user' AND password = '$password'";
        $result = $this->conexion->query($sql);
        return $result ?? [];
    }
}