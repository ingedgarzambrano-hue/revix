<?php

namespace App\Libraries\Calidad;

use InvalidArgumentException;

final class ReglasCalidad
{
    public static function validarRespuestas(array $respuestas, array $version): array
    {
        $criterios = $version['criterios'];
        $opciones  = $version['opciones'];
        $ordenadas = [];

        foreach ($criterios as $codigo => $criterio) {
            if (!isset($respuestas[$codigo]) || !isset($opciones[$respuestas[$codigo]])) {
                throw new InvalidArgumentException("Falta o es inválida la calificación del criterio {$codigo}.");
            }
            $ordenadas[$codigo] = $respuestas[$codigo];
        }

        return $ordenadas;
    }

    public static function calcularPuntaje(array $respuestas, array $version): float
    {
        $validadas = self::validarRespuestas($respuestas, $version);
        $opciones  = $version['opciones'];
        $suma      = Fraccion::cero();

        foreach ($version['criterios'] as $codigo => $criterio) {
            $factor = $opciones[$validadas[$codigo]]['factor'];
            $suma   = $suma->sumar($criterio['peso']->multiplicar($factor));
        }

        return $suma->aDecimal(2);
    }

    public static function nivelDe(float $puntaje, array $version): string
    {
        foreach ($version['niveles'] as $nivel) {
            if ($puntaje >= $nivel['minimo']) {
                return $nivel['nombre'];
            }
        }
        return 'Crítico';
    }

    public static function cssNivel(string $nombreNivel): string
    {
        foreach (Catalogo::niveles() as $n) {
            if ($n['nombre'] === $nombreNivel) {
                return $n['css'];
            }
        }
        return 'cri';
    }

    public static function detalleRespuestas(array $respuestas, array $version): array
    {
        $validadas = self::validarRespuestas($respuestas, $version);
        $opciones  = $version['opciones'];
        $filas     = [];

        foreach ($version['criterios'] as $codigo => $criterio) {
            $resp   = $validadas[$codigo];
            $factor = $opciones[$resp]['factor'];
            $peso   = $criterio['peso'];

            $filas[] = [
                'criterio_codigo'  => $codigo,
                'respuesta'        => $resp,
                'factor'           => $factor->aDecimal(4),
                'peso'             => $peso->aDecimal(4),
                'puntaje_obtenido' => $peso->multiplicar($factor)->aDecimal(4),
            ];
        }

        return $filas;
    }

    public static function limpiarObservaciones(?array $obs, array $version): array
    {
        if (empty($obs)) {
            return [];
        }
        $etapasValidas = array_column($version['etapas'], 'codigo');
        $limpias       = [];

        foreach ($obs as $etapa => $texto) {
            if (!in_array($etapa, $etapasValidas, true)) {
                continue;
            }
            $t = trim((string)$texto);
            if ($t !== '') {
                $limpias[$etapa] = mb_substr($t, 0, Catalogo::MAX_TEXTO);
            }
        }

        return $limpias;
    }

    public static function porcentajesEtapa(array $respuestasDb, array $version): array
    {
        $acum = [];
        foreach ($respuestasDb as $r) {
            $codCriterio = $r['criterio_codigo'];
            $etapa       = $version['criterios'][$codCriterio]['etapa'] ?? null;
            if ($etapa === null) {
                continue;
            }
            if (!isset($acum[$etapa])) {
                $acum[$etapa] = ['obtenido' => 0.0, 'peso' => 0.0];
            }
            $acum[$etapa]['obtenido'] += (float)$r['peso'] * (float)$r['factor'];
            $acum[$etapa]['peso']     += (float)$r['peso'];
        }

        $salida = [];
        foreach ($version['etapas'] as $e) {
            $cod = $e['codigo'];
            if (isset($acum[$cod]) && $acum[$cod]['peso'] > 0) {
                $salida[$cod] = round(($acum[$cod]['obtenido'] / $acum[$cod]['peso']) * 100, 2);
            } else {
                $salida[$cod] = null;
            }
        }

        return $salida;
    }
}