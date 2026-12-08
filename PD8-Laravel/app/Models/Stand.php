<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Stand extends Model {
    protected $table = 'stands';
    public $timestamps = false;
    protected $fillable = ['metros_centesimos','precio_centavos','estado'];
    public function reservaciones() { return $this->hasMany(Reservacion::class,'stand_id'); }
}
