<?php

namespace App\Models;

use CodeIgniter\Model;

class VentasVodafoneModel extends Model
{
    protected $table = 'ventas_vodafone';
    protected $primaryKey = 'id_venta';
    protected $allowedFields = [
        'fecha_venta',
        'id_agente',
        'tipo_venta',
        'tipo_cliente',
        'razon_social',
        'cliente_nombre',
        'tipo_documento',
        'documento_numero',
        'fecha_nacimiento',
        'telefono_1',
        'telefono_2',
        'correo',
        'calle',
        'piso_puerta',
        'codigo_postal',
        'localidad',
        'provincia',
        'id_producto',
        'linea_fija',
        'iua',
        'tipo_alta_fijo',
        'numero_fijo_aportar',
        'operador_donante_Fijo',
        'television',
        'paquete_tv',
        'tipo_television',
        'television_adicional',
        'decodificador',
        'lineas_moviles',
        'num_lineas_moviles',
        'datos_lineas_moviles',
        'promocion',
        'precio_final',
        'observacion',
        'sexo',
        'iban',
        'cuota_mensual',
        'email_tt',
        'id_campana',
        'estado_orden',
        'subestado_orden',
        'observacion_orden',
        'fecha_instalacion',
        'motivo_cancelacion',
        'usuario_actualiza',
        'fecha_creacion',
        'fecha_actualizacion'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'fecha_creacion';
    protected $updatedField  = 'fecha_actualizacion';

    public function getVentaAgente($id_agente, $id_rol, $idCampana)
    {
        if ($id_rol == 5) {

            return $this->db->table('ventas_vodafone u')
                ->select('u.*, DATE_FORMAT(u.fecha_venta, "%Y-%m-%d") as dia_venta,c.nombre as agente, p.nombre as producto')
                ->join('usuarios c', 'c.id_usuario = u.id_agente', 'inner')
                ->join('productos p', 'p.id_producto = u.id_producto', 'inner')
                ->where('id_agente', $id_agente)
                ->where('u.id_campana', $idCampana)
                ->orderBy('fecha_venta', 'DESC')
                ->orderBy('u.id_venta', 'DESC')
                ->get()
                ->getResultArray();
        } else {

            return $this->db->table('ventas_vodafone u')
                ->select('u.*, DATE_FORMAT(u.fecha_venta, "%Y-%m-%d") as dia_venta,c.nombre as agente, p.nombre as producto')
                ->join('usuarios c', 'c.id_usuario = u.id_agente', 'inner')
                ->join('productos p', 'p.id_producto = u.id_producto', 'inner')
                ->where('u.id_campana', $idCampana)
                ->orderBy('fecha_venta', 'DESC')
                ->orderBy('u.id_venta', 'DESC')
                ->get()
                ->getResultArray();
        }
    }
}