<?php

require("Entidades/Usuarios.php");
require_once("Datos/Conexion.php");


class UsuarioDao extends Conexion{

    protected static $con;


    private static function getConnection()
    {
        self::$con=Conexion::conectar();
    }

    private static function desconectar()
    {
        self::$con=null;
    }

    public static function registrar($usuario, $token = null)
    {
        
        $query="insert into usuarios(usuario,password,nombre,correo,last_session,id_estado,id_tipo,token)
        values(:usuario,:password,:nombre,:correo,null,:id_estado,:id_tipo,:token)";

        self::getConnection();
        $resultado=self::$con->prepare($query);

        $resultado->bindValue(":usuario",$usuario->getUsuario());
        $resultado->bindValue(":password",$usuario->getPassword());
        $resultado->bindValue(":nombre",$usuario->getNombre());
        $resultado->bindValue(":correo",$usuario->getCorreo());
        $resultado->bindValue(":id_estado",$usuario->getId_estado());
        $resultado->bindValue(":id_tipo",$usuario->getId_tipo());
        $resultado->bindValue(":token",$token);

        $resultado->execute();
        
    return  $resultado = self::$con->lastInsertId();

          
            
       
       

    }

    public static function Login($usuario)
    {
        $query="select id_usuario,password from usuarios where usuario=:usuario";

        self::getConnection();

        $resultado=self::$con->prepare($query);
        $resultado->bindValue(":usuario",$usuario->getUsuario());
        $resultado->execute();

        $filas=$resultado->fetch();
        if(!$filas)
        {
            return false;
        }

        $guardada=$filas['password'];
        $ingresada=$usuario->getPassword();

        // Contraseñas guardadas con password_hash (bcrypt)
        if(password_verify($ingresada,$guardada))
        {
            return true;
        }

        // Compatibilidad con contraseñas viejas en sha1: si coincide, se actualiza a password_hash
        if(strlen($guardada)==40 && hash_equals($guardada, sha1($ingresada)))
        {
            $actualiza=self::$con->prepare("update usuarios set password=:password where id_usuario=:id");
            $actualiza->bindValue(":password",password_hash($ingresada,PASSWORD_DEFAULT));
            $actualiza->bindValue(":id",$filas['id_usuario']);
            $actualiza->execute();
            return true;
        }

        return false;
    }



    public static function get_Usuario($usuario)
    {
        $query="select * from usuarios where usuario=:usuario";

        self::getConnection();

        $resultado=self::$con->prepare($query);

        $resultado->bindValue(":usuario",$usuario->getUsuario());

        $resultado->execute();

    

            $filas=$resultado->fetch();

            $usuario=new Usuarios();

            $usuario->setId_usuario($filas["id_usuario"]);
            $usuario->setUsuario($filas["usuario"]);
            $usuario->setPassword($filas["password"]);
            $usuario->setNombre($filas["nombre"]);
            $usuario->setCorreo($filas["correo"]);
            $usuario->setId_estado($filas["id_estado"]);
            $usuario->setId_tipo($filas["id_tipo"]);


        return $usuario;

    }


    
    public static function emailExiste($email)
    {
        $query="select * from usuarios where correo=:correo";

        self::getConnection();

        $resultado=self::$con->prepare($query);

        $resultado->bindValue(":correo",$email->getCorreo());
      

        $resultado->execute();

        
        if($resultado->rowCount()>0 )
        {
            return true;
        }
        return false;
    }


    public static function Last_session($id_usuario)
    {
        $query="Update usuarios set last_session=NOW() where id_usuario=:id_usuario";

        self::getConnection();

        $resultado=self::$con->prepare($query);

        $resultado->bindValue(":id_usuario",$id_usuario->getId_usuario());
      

        $resultado->execute();

        
      
    }

   

    /**
     * Activa la cuenta solo si el token del mail coincide con el guardado.
     * Después borra el token para que el link no sirva dos veces.
     */
    public static function Activar($id_usuario, $token)
    {
        $query="select token from usuarios where id_usuario=:id_usuario and id_estado=2";

        self::getConnection();

        $resultado=self::$con->prepare($query);
        $resultado->bindValue(":id_usuario",$id_usuario->getId_usuario());
        $resultado->execute();
        $guardado=$resultado->fetchColumn();

        if (!$guardado || !hash_equals($guardado, (string) $token))
        {
            return false;
        }

        $actualiza=self::$con->prepare("update usuarios set id_estado=1, token=null where id_usuario=:id_usuario");
        $actualiza->bindValue(":id_usuario",$id_usuario->getId_usuario());
        return $actualiza->execute();
    }

    public static function usuarioExiste($nombreUsuario)
    {
        self::getConnection();
        $resultado=self::$con->prepare("select 1 from usuarios where usuario=:usuario");
        $resultado->bindValue(":usuario",$nombreUsuario);
        $resultado->execute();
        return (bool) $resultado->fetchColumn();
    }

    public static function cambiar_pass($usu)
    {
        $query="Update usuarios set password=:password where correo=:correo";

        self::getConnection();

        $resultado=self::$con->prepare($query);

        $resultado->bindValue(":correo",$usu->getCorreo());
        $resultado->bindValue(":password",$usu->getPassword());
      

        if ($resultado->execute())
        {
            return $msg="Cuenta Activada";
        }else{
            return $msg="Cuenta bloqueada";
        }

       

      
    }


    public static function habilitado($usu)
    {
        $query="select e.estado from usuarios u inner join estados e on e.id_estado=u.id_estado where u.id_usuario=:id_usuario;";

        self::getConnection();

        $resultado=self::$con->prepare($query);

        $resultado->bindValue(":id_usuario",$usu->getId_usuario());


       $filas= $resultado->fetch();

        $filas["estado"];

        return $filas;




    }



    










}











?>