<?php

namespace App\Support;

/**
 * Convierte un monto a letras para el comprobante: 118.00 => "CIENTO DIECIOCHO CON 00/100 SOLES"
 */
class NumeroALetras
{
    private const UNIDADES = [
        '', 'UNO', 'DOS', 'TRES', 'CUATRO', 'CINCO', 'SEIS', 'SIETE', 'OCHO', 'NUEVE', 'DIEZ',
        'ONCE', 'DOCE', 'TRECE', 'CATORCE', 'QUINCE', 'DIECISÉIS', 'DIECISIETE', 'DIECIOCHO', 'DIECINUEVE',
        'VEINTE', 'VEINTIUNO', 'VEINTIDÓS', 'VEINTITRÉS', 'VEINTICUATRO', 'VEINTICINCO',
        'VEINTISÉIS', 'VEINTISIETE', 'VEINTIOCHO', 'VEINTINUEVE',
    ];
    private const DECENAS = ['', '', '', 'TREINTA', 'CUARENTA', 'CINCUENTA', 'SESENTA', 'SETENTA', 'OCHENTA', 'NOVENTA'];
    private const CENTENAS = [
        '', 'CIENTO', 'DOSCIENTOS', 'TRESCIENTOS', 'CUATROCIENTOS', 'QUINIENTOS',
        'SEISCIENTOS', 'SETECIENTOS', 'OCHOCIENTOS', 'NOVECIENTOS',
    ];

    public static function convertir(float $monto, string $moneda = 'SOLES'): string
    {
        $monto = round($monto, 2);
        $entero = (int) floor($monto);
        $centavos = (int) round(($monto - $entero) * 100);

        return trim(self::enteroALetras($entero)) . ' CON ' . str_pad((string) $centavos, 2, '0', STR_PAD_LEFT) . '/100 ' . $moneda;
    }

    private static function enteroALetras(int $n): string
    {
        if ($n === 0) {
            return 'CERO';
        }
        if ($n >= 1000000) {
            $millones = intdiv($n, 1000000);
            $resto = $n % 1000000;
            $texto = $millones === 1 ? 'UN MILLÓN' : self::enteroALetras($millones) . ' MILLONES';

            return $texto . ($resto ? ' ' . self::enteroALetras($resto) : '');
        }
        if ($n >= 1000) {
            $miles = intdiv($n, 1000);
            $resto = $n % 1000;
            $texto = $miles === 1 ? 'MIL' : self::centenas($miles, true) . ' MIL';

            return $texto . ($resto ? ' ' . self::centenas($resto) : '');
        }

        return self::centenas($n);
    }

    /** Convierte de 1 a 999. Si $apocopar es true, "uno" pasa a "un" (veintiún mil). */
    private static function centenas(int $n, bool $apocopar = false): string
    {
        if ($n === 100) {
            return 'CIEN';
        }
        $c = intdiv($n, 100);
        $r = $n % 100;
        $texto = self::CENTENAS[$c];

        if ($r > 0) {
            $texto .= ($texto ? ' ' : '');
            if ($r < 30) {
                $texto .= self::UNIDADES[$r];
            } else {
                $d = intdiv($r, 10);
                $u = $r % 10;
                $texto .= self::DECENAS[$d] . ($u ? ' Y ' . self::UNIDADES[$u] : '');
            }
        }

        if ($apocopar) {
            $texto = preg_replace('/VEINTIUNO$/', 'VEINTIÚN', $texto);
            $texto = preg_replace('/\bUNO$/', 'UN', $texto);
        }

        return $texto;
    }
}
