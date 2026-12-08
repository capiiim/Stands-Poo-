<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Editorial extends Model {
    protected $table = 'editoriales';
    public $timestamps = false;
    protected $fillable = ['nombre','correo'];
    public function reservaciones() { return $this->hasMany(Reservacion::class,'editorial_id'); }
}
