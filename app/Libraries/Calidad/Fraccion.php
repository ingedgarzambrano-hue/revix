<?php

namespace App\Libraries\Calidad;

use InvalidArgumentException;

/**
 * Número racional exacto (numerador / denominador) usando GMP o BCMath/enteros de 64 bits.
 * Garantiza que 10/3 * 3 = 10 exacto sin pérdida de decimales flotantes.
 */
final class Fraccion
{
    public readonly int $num;
    public readonly int $den;

    public function __construct(int $numerador, int $denominador = 1)
    {
        if ($denominador === 0) {
            throw new InvalidArgumentException('Denominador cero en Fraccion.');
        }
        if ($denominador < 0) {
            $numerador   = -$numerador;
            $denominador = -$denominador;
        }
        $g = self::gcd(abs($numerador), $denominador);
        if ($g > 1) {
            $numerador   = intdiv($numerador, $g);
            $denominador = intdiv($denominador, $g);
        }
        $this->num = $numerador;
        $this->den = $denominador === 0 ? 1 : $denominador;
    }

    public static function cero(): self
    {
        return new self(0, 1);
    }

    public function sumar(self $b): self
    {
        return new self(
            $this->num * $b->den + $b->num * $this->den,
            $this->den * $b->den
        );
    }

    public function multiplicar(self $b): self
    {
        return new self(
            $this->num * $b->num,
            $this->den * $b->den
        );
    }

    public function aFloat(): float
    {
        return $this->num / $this->den;
    }

    /**
     * Redondeo exacto "mitad hacia arriba" (HALF_UP) a N decimales.
     */
    public function aDecimal(int $decimales): float
    {
        $escala = 10 ** $decimales;
        // (num/den * escala) + 1/2 = (2 * num * escala + den) / (2 * den)
        $numerador   = 2 * $this->num * $escala + $this->den;
        $denominador = 2 * $this->den;
        $entero      = intdiv($numerador, $denominador);
        if ($numerador < 0 && ($numerador % $denominador) !== 0) {
            $entero--;
        }
        return round($entero / $escala, $decimales);
    }

    private static function gcd(int $a, int $b): int
    {
        while ($b !== 0) {
            $t = $b;
            $b = $a % $b;
            $a = $t;
        }
        return $a === 0 ? 1 : $a;
    }
}