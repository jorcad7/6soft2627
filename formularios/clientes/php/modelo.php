<?php
require_once("../../../conexion/conexion.php");
class clase_clientes
{   private $db;
    public $vl_id;
    public $vl_cedula;
    public $vl_nombres;
    public $vl_apellidos;
    public function __construct()
    {
        $this->vl_id="";
        $this->vl_cedula="";
        $this->vl_nombres="";
        $this->vl_apellidos="";
        $this->db = (new Conexion())->getConexion();
    }
   
    public function _consultartodo($valor){
        if($valor=='')
        {
            $dmlsentencia="select * from sga_clientes";
        }
        else
        {
            $dmlsentencia="select * from sga_clientes where cli_nombres like '%".$valor."%'";
        }
        $registros = $this->db->query($dmlsentencia);
        return $registros;
    }
   
    public function _consultarcodigo($valor){
    
        $dmlsentencia="SELECT * FROM sga_clientes WHERE cli_id = " .$valor;
        $registros = $this->db->query($dmlsentencia);
        return $registros;
    }
    public function _insertar($vl_nombre, $vl_apellidos, $vl_cedula)
    {
        $dmlsentencia = "INSERT INTO sga_clientes (cli_nombres, cli_apellidos, cli_cedula)
                        VALUES ('" . $vl_nombre . "', '" . $vl_apellidos . "', '" . $vl_cedula . "')";
        $registros = $this->db->query($dmlsentencia);
        return $registros;
    }

    public function _eliminar($valor)
    {
        $dmlsentencia = "DELETE FROM sga_clientes WHERE cli_id = " . $valor;
        $registros = $this->db->query($dmlsentencia);
        return $registros;
    }

    public function _actualizar($nom, $ape, $ced, $id)
    {
        $dmlsentencia = "UPDATE sga_clientes
                        SET cli_nombres = '" . $nom . "',
                            cli_apellidos = '" . $ape . "',
                            cli_cedula = '" . $ced . "'
                        WHERE cli_id = " . $id;
        $registros = $this->db->query($dmlsentencia);
        return $registros;
    }

}
?>