<?php

namespace App\Models;

use CodeIgniter\Model;

class VentasClaroModel extends Model
{
    protected $table      = 'ventas_claro';
    protected $primaryKey = 'id_venta';
    protected $allowedFields = [
        'fecha_venta',
        'id_agente',
        'tipo_venta',
        'tipo_cliente',
        'cliente_nombre',
        'tipo_documento',
        'fecha_nacimiento',
        'documento_numero',
        'sexo',
        'telefono_grabacion',
        'telefono_1',
        'telefono_2',
        'correo',
        'id_departamento',
        'municipio',
        'direccion',
        'barrio',
        'estrato',
        'tipo_paquete',
        'total_producto',
        'fecha_agenda',
        'franja',
        'cuenta',
        'ot',
        'regional',
        'tipo_contrato',
        'referido',
        'validacion_identidad',
        'estado_venta',
        'observaciones',
        'fecha_instalacion',
        'estado_orden',
        'subestado_orden',
        'motivo_cancelacion',
        'observacion_orden',
        'archivo_soporte',
        'archivo_validacion',
        'archivo_venta_digital',
        'id_campana',
        'usuario_actualiza',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'fecha_creacion';
    protected $updatedField  = 'fecha_actualizacion';

    public function reporteVentaClaro($fechaInicio, $fechaFin, $campanaId)
    {
        return $this->db->table('ventas_claro vc')
            ->select([
                'vc.id_venta',
                'DATE_FORMAT(vc.fecha_venta, "%Y-%m-%d") as dia_venta',
                'u.nombre as agente',
                'vc.tipo_venta',
                'vc.tipo_cliente',
                'vc.cliente_nombre',
                'vc.tipo_documento',
                'vc.documento_numero',
                'DATE_FORMAT(vc.fecha_nacimiento, "%Y-%m-%d") as fecha_nacimiento',
                'vc.sexo',
                'vc.telefono_grabacion',
                'vc.telefono_1',
                'vc.telefono_2',
                'vc.correo',
                'd.departamento',
                'vc.municipio',
                'vc.direccion',
                'vc.barrio',
                'vc.estrato',
                'vc.tipo_paquete',
                'vc.total_producto',
                'DATE_FORMAT(vc.fecha_agenda, "%Y-%m-%d") as fecha_agenda',
                'vc.franja',
                'vc.cuenta',
                'vc.ot',
                'vc.regional',
                'vc.tipo_contrato',
                'vc.referido',
                'vc.validacion_identidad',
                'vc.estado_venta',
                'vc.observaciones',
                'DATE_FORMAT(vc.fecha_instalacion, "%Y-%m-%d") as fecha_instalacion',
                'vc.estado_orden',
                'vc.subestado_orden',
                'vc.motivo_cancelacion',
                'vc.observacion_orden',
                'vc.fecha_creacion',
                'vc.fecha_actualizacion',
                'ua.nombre as nombre_actualiza',
            ])
            ->select('(SELECT GROUP_CONCAT(vcp.producto ORDER BY vcp.id SEPARATOR " - ") FROM ventas_claro_productos vcp WHERE vcp.id_venta = vc.id_venta) as producto', false)
            ->select('(SELECT GROUP_CONCAT(vcp.plan ORDER BY vcp.id SEPARATOR " - ") FROM ventas_claro_productos vcp WHERE vcp.id_venta = vc.id_venta) as plan', false)
            ->join('usuarios u', 'u.id_usuario = vc.id_agente', 'left')
            ->join('departamento d', 'd.id_departamento = vc.id_departamento', 'left')
            ->join('usuarios ua', 'ua.id_usuario = vc.usuario_actualiza', 'left')
            ->where('vc.fecha_venta >=', $fechaInicio)
            ->where('vc.fecha_venta <=', $fechaFin)
            ->orderBy('vc.fecha_venta', 'DESC')
            ->orderBy('vc.id_venta', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function reporteVentaClaroProducto($fechaInicio, $fechaFin, $campanaId)
    {
        return $this->db->table('ventas_claro vc')
            ->select([
                'vc.id_venta',
                'DATE_FORMAT(vc.fecha_venta, "%Y-%m-%d") as dia_venta',
                'u.nombre as agente',
                'vc.tipo_venta',
                'vc.tipo_cliente',
                'vc.cliente_nombre',
                'vc.tipo_documento',
                'vc.documento_numero',
                'DATE_FORMAT(vc.fecha_nacimiento, "%Y-%m-%d") as fecha_nacimiento',
                'vc.sexo',
                'vc.telefono_grabacion',
                'vc.telefono_1',
                'vc.telefono_2',
                'vc.correo',
                'd.departamento',
                'vc.municipio',
                'vc.direccion',
                'vc.barrio',
                'vc.estrato',
                'vc.tipo_paquete',
                'vcp.producto',
                'vcp.plan',
                'vcp.movimiento',
                'vcp.cantidad',
                'vcp.precio',
                'vc.total_producto',
                'DATE_FORMAT(vc.fecha_agenda, "%Y-%m-%d") as fecha_agenda',
                'vc.franja',
                'vc.cuenta',
                'vc.ot',
                'vc.regional',
                'vc.tipo_contrato',
                'vc.referido',
                'vc.validacion_identidad',
                'vc.estado_venta',
                'vc.observaciones',
                'DATE_FORMAT(vc.fecha_instalacion, "%Y-%m-%d") as fecha_instalacion',
                'vc.estado_orden',
                'vc.subestado_orden',
                'vc.motivo_cancelacion',
                'vc.observacion_orden',
                'vc.fecha_creacion',
                'vc.fecha_actualizacion',
                'ua.nombre as nombre_actualiza',
            ])
            ->join('usuarios u', 'u.id_usuario = vc.id_agente', 'left')
            ->join('departamento d', 'd.id_departamento = vc.id_departamento', 'left')
            ->join('ventas_claro_productos vcp', 'vcp.id_venta = vc.id_venta', 'left')
            ->join('usuarios ua', 'ua.id_usuario = vc.usuario_actualiza', 'left')
            ->where('vc.fecha_venta >=', $fechaInicio)
            ->where('vc.fecha_venta <=', $fechaFin)
            ->orderBy('vc.fecha_venta', 'DESC')
            ->orderBy('vc.id_venta', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function reporteHoraHora($corteHora)
    {
        $hoy = date('Y-m-d');
        $hace8 = date('Y-m-d', strtotime('-8 days'));

        $contarServicios = function ($fecha, $horaLimite = null) {
            $builder = $this->db->table('ventas_claro')
                ->where('estado_venta', 'Digitada')
                ->where('DATE(fecha_creacion)', $fecha);

            if ($horaLimite) {
                $builder->where('TIME(fecha_creacion) <=', $horaLimite);
            }

            return (int) $builder->countAllResults();
        };

        $contarInternetDigitados = function ($fecha, $horaLimite = null) {
            $builder = $this->db->table('ventas_claro vc')
                ->join('ventas_claro_productos vcp', 'vcp.id_venta = vc.id_venta', 'inner')
                ->join('categorias_producto cp', 'cp.id_categoria = vcp.id_categoria', 'inner')
                ->where('vc.estado_venta', 'Digitada')
                ->where('cp.nombre', 'Internet Hogar')
                ->where('DATE(vc.fecha_creacion)', $fecha);

            if ($horaLimite) {
                $builder->where('TIME(vc.fecha_creacion) <=', $horaLimite);
            }

            return (int) $builder->select('COUNT(DISTINCT vc.id_venta) as total', false)
                ->get()
                ->getRow()
                ->total;
        };

        $contarServiciosInstalados = function ($fecha) {
            return (int) $this->db->table('ventas_claro')
                ->where('estado_orden', 'Instalado')
                ->where('fecha_instalacion', $fecha)
                ->countAllResults();
        };

        $contarInternetInstalados = function ($fecha) {
            return (int) $this->db->table('ventas_claro vc')
                ->join('ventas_claro_productos vcp', 'vcp.id_venta = vc.id_venta', 'inner')
                ->join('categorias_producto cp', 'cp.id_categoria = vcp.id_categoria', 'inner')
                ->where('vc.estado_orden', 'Instalado')
                ->where('cp.nombre', 'Internet Hogar')
                ->where('vc.fecha_instalacion', $fecha)
                ->select('COUNT(DISTINCT vc.id_venta) as total', false)
                ->get()
                ->getRow()
                ->total;
        };

        return [
            'servicios_digitados' => [
                'hoy'   => $contarServicios($hoy, $corteHora),
                'antes' => $contarServicios($hace8, $corteHora),
            ],
            'internet_digitados' => [
                'hoy'   => $contarInternetDigitados($hoy, $corteHora),
                'antes' => $contarInternetDigitados($hace8, $corteHora),
            ],
            'servicios_instalados' => [
                'hoy'   => $contarServiciosInstalados($hoy),
                'antes' => $contarServiciosInstalados($hace8),
            ],
            'internet_instalados' => [
                'hoy'   => $contarInternetInstalados($hoy),
                'antes' => $contarInternetInstalados($hace8),
            ],
        ];
    }

    public function reporteMapaCalor($fechaInicio, $fechaFin)
    {
        return $this->db->table('ventas_claro vc')
            ->select('u.nombre as agente, DATE(vc.fecha_venta) as fecha, COUNT(*) as total')
            ->join('usuarios u', 'u.id_usuario = vc.id_agente', 'inner')
            ->where('vc.estado_venta', 'Digitada')
            ->where('DATE(vc.fecha_venta) >=', $fechaInicio)
            ->where('DATE(vc.fecha_venta) <=', $fechaFin)
            ->groupBy('u.nombre, DATE(vc.fecha_venta)')
            ->orderBy('u.nombre', 'ASC')
            ->orderBy('fecha', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function getVentaAgente($id_agente, $id_rol, $idCampana, $fechaIni = null, $fechaFin = null)
    {
        $builder = $this->db->table('ventas_claro vc')
            ->select('vc.*, DATE_FORMAT(vc.fecha_venta, "%Y-%m-%d") as dia_venta, u.nombre as agente')
            ->join('usuarios u', 'u.id_usuario = vc.id_agente', 'left')
            ->where('vc.id_campana', $idCampana);

        if ($id_rol == 5) {
            $builder->where('vc.id_agente', $id_agente);
        }

        if (!empty($fechaIni) && !empty($fechaFin)) {
            $builder->where('DATE(vc.fecha_venta) >=', $fechaIni)
                ->where('DATE(vc.fecha_venta) <=', $fechaFin);
        }

        return $builder
            ->orderBy('vc.fecha_venta', 'DESC')
            ->orderBy('vc.id_venta', 'DESC')
            ->get()
            ->getResultArray();
    }
}
