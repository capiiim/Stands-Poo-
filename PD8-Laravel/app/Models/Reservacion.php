<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Reservacion extends Model {
    protected $table = 'reservaciones';
    public $timestamps = false;
    protected $fillable = ['stand_id','editorial_id','fecha_reserva','fecha_limite','estado','costo_centavos'];
    public function stand() { return $this->belongsTo(Stand::class); }
    public function editorial() { return $this->belongsTo(Editorial::class); }
    public function pagos() { return $this->hasMany(Pago::class,'reservacion_id'); }
}
