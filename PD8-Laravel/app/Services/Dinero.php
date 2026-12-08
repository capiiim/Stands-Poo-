<?php
namespace App\Services;
use Illuminate\Validation\ValidationException;
final class Dinero {
    // Guarda unidades monetarias en centavos enteros; nunca suma floats.
    public static function centavos(mixed $valor, string $campo): int {
        if (!is_string($valor) && !is_int($valor) && !is_float($valor)) throw ValidationException::withMessages([$campo=>'Cantidad invalida.']);
        $texto=(string)$valor;
        if (!preg_match('/^\\d{1,10}(?:\\.\\d{1,2})?$/D',$texto)) throw ValidationException::withMessages([$campo=>'Cantidad positiva con hasta dos decimales y 10 enteros.']);
        $partes=explode('.',$texto,2);
        $n=(int)$partes[0]*100+(int)str_pad($partes[1]??'',2,'0');
        if ($n<=0) throw ValidationException::withMessages([$campo=>'Debe ser mayor que cero.']);
        return $n;
    }
    public static function texto(int $n): string {
        return ($n<0?'-':'').intdiv(abs($n),100).'.'.str_pad((string)(abs($n)%100),2,'0',STR_PAD_LEFT);
    }
}
