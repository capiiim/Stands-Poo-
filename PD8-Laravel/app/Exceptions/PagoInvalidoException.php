<?php
namespace App\Exceptions;
class PagoInvalidoException extends \RuntimeException {
    public function __construct(int $reservacionId, string $mensaje) { parent::__construct("Reservacion {$reservacionId}: {$mensaje}"); }
}
