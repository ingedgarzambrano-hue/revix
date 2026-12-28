<?php

namespace App\Models;

use CodeIgniter\Model;

class VentaEquipoModel extends Model
{
    protected $table = 'venta_equipos';
    protected $primaryKey = 'id_venta_equipo';
    protected $allowedFields = [
        'fecha_venta',
        'id_llamada',
        'id_producto',
        'id_agente',
        'id_cliente',
        'cliente',
        'identificacion',
        'cuenta_cedula',
        'correo',
        'celular_llamada',
        'celular_whatsapp',
        'id_departamento',
        'municipio',
        'direccion_envio_sim',
        'barrio',
        'equipo',
        'codigo',
        'financiado',
        'numero_orden',
        'id_campana',
        'cuota_inicial',
        'quincena',
        'reporte_riesgo',
        'internet',
        'resultado',
        'observacion',
        'usuario_actualiza',
        'fecha_creacion',
        'fecha_actualizacion'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'fecha_creacion';
    protected $updatedField  = 'fecha_actualizacion';

    public function getVentaEquipoAgente($id_agente, $id_rol, $idCampana)
    {

        if ($id_rol == 5) {

            return $this->db->table('venta_equipos u')
                ->select('u.*, DATE_FORMAT(u.fecha_venta, "%Y-%m-%d") as dia_venta, c.nombre as agente')
                ->join('usuarios c', 'c.id_usuario = u.id_agente', 'inner')
                ->orderBy('id_venta_equipo', 'DESC')
                ->where('id_agente', $id_agente)
                ->where('u.id_campana', $idCampana)
                ->get()
                ->getResultArray();
        } else {

            return $this->db->table('venta_equipos u')
                ->select('u.*, DATE_FORMAT(u.fecha_venta, "%Y-%m-%d") as dia_venta, c.nombre as agente')
                ->join('usuarios c', 'c.id_usuario = u.id_agente', 'inner')
                ->where('u.id_campana', $idCampana)
                ->orderBy('id_venta_equipo', 'DESC')
                ->get()
                ->getResultArray();
        }
    }


    /*   CREATE TABLE venta_equipos (
 id_venta_equipo INT AUTO_INCREMENT PRIMARY KEY,
    id_llamada INT,
    id_agente INT,
    id_producto INT,
    fecha_venta DATETIME DEFAULT CURRENT_TIMESTAMP,
    id_cliente INT NULL,
    cliente VARCHAR(200) NOT NULL,
    identificacion VARCHAR(100) NOT NULL,
    cuenta_cedula VARCHAR(4) NOT NULL,
    correo VARCHAR(100) NOT NULL,
    celular_llamada VARCHAR(100) NOT NULL,
    celular_whatsapp VARCHAR(100) NOT NULL,
    id_departamento INT NOT NULL,
    municipio  VARCHAR(200) NOT NULL,
    direccion_envio_sim  VARCHAR(255) NOT NULL,
    barrio  VARCHAR(255) NOT NULL,
    equipo VARCHAR(255) NOT NULL,
    codigo varchar(255) NOT NULL,
    financiado VARCHAR(100) NOT NULL,
    cuota_inicial VARCHAR(4) NOT NULL,
    quincena VARCHAR(4) NOT NULL,
    reporte_riesgo VARCHAR(10) NOT NULL,
    internet  VARCHAR(4) NOT NULL,
    resultado  VARCHAR(100) NULL,
    observacion  VARCHAR(255) NULL,
    numero_orden VARCHAR(100) NULL,
    usuario_creador INT NULL,
    fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

     FOREIGN KEY (id_agente) REFERENCES usuarios(id_usario)
    /*FOREIGN KEY (id_llamada) REFERENCES llamadas(id_llamada),
    //FOREIGN KEY (id_cliente) REFERENCES clientes(id_cliente),
    //FOREIGN KEY (id_producto) REFERENCES productos(id_producto)
);*/
}
