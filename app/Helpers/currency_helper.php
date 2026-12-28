<?php

if (!function_exists('formatCOP_PHP')) {
    /**
     * Formatea un número a Peso Colombiano
     */
    function formatCOP_PHP($valor) {
        // Si el valor llega vacío o no es número, devolver 0
        if (!is_numeric($valor)) {
            $valor = 0;
        }
        return '$ ' . number_format($valor, 0, ',', '.');
    }
}