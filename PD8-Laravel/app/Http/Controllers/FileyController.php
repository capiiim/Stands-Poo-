<?php
namespace App\Http\Controllers;
use App\Services\FileyService;
use Illuminate\Http\Request;
class FileyController {
    public function __construct(private FileyService $servicio) {}
    public function index(string $tipo) { return response()->json($this->servicio->listar($tipo)); }
    public function show(string $tipo,int $id) { return response()->json($this->servicio->salida($this->servicio->buscar($tipo,$id))); }
    public function store(Request $r,string $tipo) { return response()->json($this->servicio->guardar($tipo,null,$r->all()),201); }
    public function update(Request $r,string $tipo,int $id) { return response()->json($this->servicio->guardar($tipo,$id,$r->all())); }
    public function destroy(string $tipo,int $id) { $this->servicio->eliminar($tipo,$id); return response()->noContent(); }
    public function mes(string $mes) { return response()->json($this->servicio->porMes($mes)); }
    public function editorial(int $e,int $r) { return response()->json($this->servicio->porEditorial($e,$r)); }
    public function saldo(int $id) { return response()->json($this->servicio->saldo($id)); }
    public function reporte(Request $r,string $tipo) { return response()->json($this->servicio->reportes($tipo,null,$r->query('fecha'))); }
    public function pendientesEditorial(int $id) { return response()->json($this->servicio->reportes('pendientes',$id)); }
}
