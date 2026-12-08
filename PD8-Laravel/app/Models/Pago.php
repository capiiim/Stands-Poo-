<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Pago extends Model {
    protected $table = 'pagos';
    public $timestamps = false;
    protected $fillable = ['reservacion_id','fecha_pago','monto_centavos'];
    public function reservacion() { return $this->belongsTo(Reservacion::class); }
}
