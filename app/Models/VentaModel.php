<?php

namespace App\Models;

use CodeIgniter\Model;

class VentaModel extends Model
{
    protected $table = 'ventas';
    protected $primaryKey = 'id_venta';
    protected $allowedFields = [
        'fecha_venta',
        'id_llamada',
        'id_producto',
        'id_agente',
        'id_cliente',
        'cliente',
        'tipo_documento',
        'identificacion',
        'fecha_expedicion',
        'sexo',
        'correo',
        'celular_llamada',
        'celular_migrado',
        'celular_adicional',
        'id_departamento',
        'municipio',
        'direccion_envio_sim',
        'barrio',
        'tipo_venta',
        'nip',
        'fecha_vencimiento',
        'numero_orden',
        'tipo_plan',
        'operador_anterior',
        'modalidad',
        'numero_caso',
        'ofrecio_equipo',
        'resumen_plan',
        'modelo_celular',
        'estado_venta',
        'observacion',
        'referido',
        'tipo_entrega_ekia',
        'fecha_gestion',
        'observacion_ekia',
        'observacion_backoffice',
        'estado_orden',
        'resultado_wa',
        'motivo_wa',
        'id_campana',
        'estado_orden_ekia',
        'usuario_actualiza',
        'fecha_creacion',
        'fecha_actualizacion'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'fecha_creacion';
    protected $updatedField  = 'fecha_actualizacion';

    public function getVentaAgente($id_agente, $id_rol, $idCampana, $fechaIni = null, $fechaFin = null)
    {
        $builder = $this->db->table('ventas u')
            ->select('u.*, DATE_FORMAT(u.fecha_venta, "%Y-%m-%d") as dia_venta, DATE_FORMAT(u.fecha_expedicion, "%d/%m/%Y") as dia_expedicion,c.nombre as agente, p.nombre as producto')
            ->join('usuarios c', 'c.id_usuario = u.id_agente', 'inner')
            ->join('productos p', 'p.id_producto = u.tipo_plan', 'inner');

        if ($id_rol == 5) {
            $builder->where('id_agente', $id_agente);
        }

        if (!empty($fechaIni) && !empty($fechaFin)) {
            $builder->where('DATE(u.fecha_venta) >=', $fechaIni)
                ->where('DATE(u.fecha_venta) <=', $fechaFin);
        }

        return $builder
            ->orderBy('fecha_venta', 'DESC')
            ->orderBy('u.id_venta', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function buscarVenta($termino)
    {
        return $this->db->table('ventas u')
            ->select('u.cliente, u.identificacion, u.celular_migrado, u.numero_orden, a.nombre as agente')
            ->join('usuarios a', 'a.id_usuario = u.id_agente', 'left')
            ->groupStart()
                ->like('u.identificacion', $termino)
                ->orLike('u.celular_llamada', $termino)
                ->orLike('u.celular_migrado', $termino)
                ->orLike('u.celular_adicional', $termino)
            ->groupEnd()
            ->orderBy('u.fecha_venta', 'DESC')
            ->orderBy('u.id_venta', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function reporteVentaAgente($f1, $f2, $campana)
    {
        $builder = $this->db->table('ventas u');
        $builder->select('u.*,d.departamento, DATE_FORMAT(u.fecha_venta, "%d/%m/%Y") as dia_venta, DATE_FORMAT(u.fecha_expedicion, "%d/%m/%Y") as dia_expedicion, DATE_FORMAT(u.fecha_vencimiento, "%d/%m/%Y") as dia_vencimiento,c.nombre as agente,p.nombre as producto, p.precio, DATE_FORMAT(u.fecha_creacion, "%d/%m/%Y") as fecha_creacion,DATE_FORMAT(u.fecha_creacion, "%H:%i") AS hora, ua.nombre as nombre_actualiza ');
        $builder->join('usuarios c', 'c.id_usuario = u.id_agente', 'inner');
        $builder->join('departamento d', 'd.id_departamento = u.id_departamento', 'inner');
        $builder->join('productos p', 'p.id_producto = u.tipo_plan', 'inner');
        $builder->join('usuarios ua', 'ua.id_usuario = u.usuario_actualiza', 'left');
        $builder->where('u.fecha_venta >=', $f1);
        $builder->where('u.fecha_venta <=', $f2);

        $builder->orderBy('u.fecha_venta', 'DESC');
        return $builder->get()->getResult();
    }

    public function reporteVentaClaro($f1, $f2, $campana)
    {

    }

    public function reporteVentaEquipos($f1, $f2, $campana)
    {
        $builder = $this->db->table('venta_equipos u');
        $builder->select('u.*,d.departamento,  DATE_FORMAT(u.fecha_venta, "%d/%m/%Y") as dia_venta,c.nombre as agente');
        $builder->join('usuarios c', 'c.id_usuario = u.id_agente', 'inner');
        $builder->join('departamento d', 'd.id_departamento = u.id_departamento', 'inner');
        $builder->where('u.fecha_venta >=', $f1);
        $builder->where('u.fecha_venta <=', $f2);

        $builder->orderBy('u.fecha_venta', 'DESC');
        return $builder->get()->getResult();
    }

    public function getVentaAgentesDia($campanaId, $id_agente, $id_rol)
    {
        return  $this->db->table('vw_kpi_ventasDia')
            ->where('id_campana', $campanaId)
            ->get()
            ->getResult();
    }

    public function getVentasAgentes($campanaId, $id_rol, $fechaIni, $fechaFin)
    {
        $query = $this->db->query("CALL sp_ventas_agentes(?,?,?,?)", [
            $campanaId,
            $id_rol,
            $fechaIni,
            $fechaFin
        ]);

        return $query->getResult();
    }

    public function getVentasPlanes($campanaId, $id_agente, $id_rol, $fechaIni, $fechaFin)
    {
        $query = $this->db->query("CALL sp_kpi_tipo_plan(?, ?, ?,?,?)", [
            $campanaId,
            $id_rol,
            $id_agente,
            $fechaIni,
            $fechaFin
        ]);

        return $query->getResult();
    }

    public function getVentasDetalle($campanaId, $id_agente, $id_rol, $fechaIni, $fechaFin)
    {
        $query = $this->db->query("CALL sp_kpi_tipo_ventas(?, ?, ?,?,?)", [
            $campanaId,
            $id_rol,
            $id_agente,
            $fechaIni,
            $fechaFin
        ]);

        return $query->getResult();
    }

    public function getVentasDevice($campanaId, $id_agente, $id_rol)
    {
        $query = $this->db->query("CALL sp_kpi_numero_ventas_device(?, ?, ?)", [
            $campanaId,
            $id_rol,
            $id_agente
        ]);

        return $query->getResult();
    }

    public function getVentasGross($campanaId, $id_agente, $id_rol)
    {
        $query = $this->db->query("CALL sp_kpi_numero_ventas_gross(?, ?, ?)", [
            $campanaId,
            $id_rol,
            $id_agente
        ]);

        return $query->getResult();
    }

    public function getVentasOrigen($campanaId, $id_agente, $id_rol, $fechaIni, $fechaFin)
    {
        $query = $this->db->query("CALL sp_kpi_numero_ventas_origen(?, ?, ?,?,?)", [
            $campanaId,
            $id_rol,
            $id_agente,
            $fechaIni,
            $fechaFin
        ]);

        return $query->getResult();
    }

    public function getVentasMonto($campanaId, $id_agente, $id_rol)
    {
        $query = $this->db->query("CALL sp_kpi_monto_ventas_plan(?, ?, ?)", [
            $campanaId,
            $id_rol,
            $id_agente
        ]);

        return $query->getResult();
    }

    public function getDatosGrafica($campanaId, $tipo, $fechaIni, $fechaFin)
    {
        $query = $this->db->query("CALL sp_kpi_monto_agentes(?, ?, ?,?)", [
            $campanaId,
            $tipo,
            $fechaIni,
            $fechaFin
        ]);

        return $query->getResult();
    }

    public function getEntrega($campanaId, $id_agente, $id_rol, $fechaIni, $fechaFin)
    {
        $query = $this->db->query("CALL sp_kpi_tipo_entrega(?, ?, ?,?,?)", [
            $campanaId,
            $id_agente,
            $id_rol,
            $fechaIni,
            $fechaFin
        ]);

        return $query->getResult();
    }

    public function getEstado($campanaId, $id_agente, $fechaIni, $fechaFin)
    {
        $query = $this->db->query("CALL sp_kpi_estado_orden(?, ?, ?, ?)", [
            $campanaId,
            $id_agente,
            $fechaIni,
            $fechaFin
        ]);

        return $query->getResult();
    }

    public function getMotivo($campanaId, $id_agente, $fechaIni, $fechaFin)
    {
        $query = $this->db->query("CALL sp_kpi_motivo_rechazo(?, ?, ?, ?)", [
            $campanaId,
            $id_agente,
            $fechaIni,
            $fechaFin
        ]);

        return $query->getResult();
    }

    public function getGenero($campanaId, $id_agente, $fechaIni, $fechaFin)
    {
        $query = $this->db->query("CALL sp_kpi_genero_ventas(?, ?, ?, ?)", [
            $campanaId,
            $id_agente,
            $fechaIni,
            $fechaFin
        ]);

        return $query->getResult();
    }

    public function getProducto($campanaId, $id_agente, $categoria, $fechaIni, $fechaFin)
    {
        $query = $this->db->query("CALL sp_kpi_producto_ventas(?, ?, ?, ?, ?)", [
            $campanaId,
            $id_agente,
            $categoria,
            $fechaIni,
            $fechaFin
        ]);

        return $query->getResult();
    }

    public function getGeografia($campanaId, $id_agente, $tipo, $fechaIni, $fechaFin)
    {
        $query = $this->db->query("CALL sp_kpi_geografia_ventas(?, ?, ?, ?, ?)", [
            $campanaId,
            $id_agente,
            $tipo,
            $fechaIni,
            $fechaFin
        ]);

        return $query->getResult();
    }

    public function getPorcentajeVenta($fechaFin,$id_campana)
    {
        $query = $this->db->query("CALL sp_kpi_porcentaje_venta(?, ?)", [$fechaFin,$id_campana]);

        return $query->getResult();
    }

    public function getVentasPorDia($campanaId, $id_agente, $fechaIni, $fechaFin)
    {
        $query = $this->db->query("CALL sp_ventas_por_dia(?,?,?,?)", [
            $id_agente,
            $campanaId,
            $fechaIni,
            $fechaFin
        ]);

        return $query->getResult();
    }   

}
