<?php
namespace App\Services;
use App\Models\{Stand,Editorial,Reservacion,Pago};
use App\Exceptions\PagoInvalidoException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\Eloquent\Model;
use Carbon\CarbonImmutable;
class FileyService {
    private const MODELOS=['stands'=>Stand::class,'editoriales'=>Editorial::class,'reservaciones'=>Reservacion::class,'pagos'=>Pago::class];
    private function modelo(string $tipo): string { return self::MODELOS[$tipo]??abort(404); }
    public function buscar(string $tipo,int $id): Model { return ($this->modelo($tipo))::findOrFail($id); }
    public function listar(string $tipo): array { return ($this->modelo($tipo))::orderBy('id')->get()->map(fn($m)=>$this->salida($m))->all(); }
    public function salida(Model $m): array {
        $a=$m->getAttributes();
        foreach (['metros_centesimos'=>'metros_cuadrados','precio_centavos'=>'precio_por_metro','costo_centavos'=>'costo_total','monto_centavos'=>'monto'] as $db=>$api) {
            if(array_key_exists($db,$a)){ $a[$api]=Dinero::texto((int)$a[$db]); unset($a[$db]); }
        }
        return $a;
    }
    public function guardar(string $tipo,?int $id,array $datos): array {
        return DB::transaction(function() use($tipo,$id,$datos) {
            $clase=$this->modelo($tipo); $m=$id===null?new $clase():$this->buscar($tipo,$id);
            $reglas=match($tipo){
                'stands'=>['metros_cuadrados'=>'required','precio_por_metro'=>'required','estado'=>'required|in:DISPONIBLE,RESERVADO,OCUPADO,BLOQUEADO'],
                'editoriales'=>['nombre'=>'required|string|max:255','correo'=>'required|email|max:255'],
                'reservaciones'=>['stand_id'=>'required|integer|min:1|exists:stands,id','editorial_id'=>'required|integer|min:1|exists:editoriales,id','fecha_reserva'=>'required|date_format:Y-m-d','fecha_limite'=>'required|date_format:Y-m-d|after_or_equal:fecha_reserva','estado'=>'required|in:ACTIVA,CANCELADA,VENCIDA','costo_total'=>'required'],
                'pagos'=>['reservacion_id'=>'required|integer|min:1|exists:reservaciones,id','fecha_pago'=>'required|date_format:Y-m-d','monto'=>'required'],
            };
            $d=Validator::make($datos,$reglas)->validate();
            if($tipo==='stands') {
                $d['metros_centesimos']=Dinero::centavos($d['metros_cuadrados'],'metros_cuadrados');
                $d['precio_centavos']=Dinero::centavos($d['precio_por_metro'],'precio_por_metro'); unset($d['metros_cuadrados'],$d['precio_por_metro']);
            }
            if($tipo==='reservaciones') {
                $d['costo_centavos']=Dinero::centavos($d['costo_total'],'costo_total'); unset($d['costo_total']);
                if($id!==null && $m->pagos()->exists()) foreach(['stand_id','editorial_id','fecha_reserva','fecha_limite','costo_centavos'] as $c) {
                    if((string)$m->$c!==(string)$d[$c]) throw ValidationException::withMessages([$c=>'No se puede modificar una reservacion con pagos en este campo.']);
                }
            }
            if($tipo==='pagos') {
                $r=Reservacion::findOrFail($d['reservacion_id']); $rid=(int)$r->id;
                $d['monto_centavos']=Dinero::centavos($d['monto'],'monto'); unset($d['monto']);
                if($id!==null && (int)$m->reservacion_id!==$rid) throw new PagoInvalidoException($rid,'No cambiar la reservacion de un pago.');
                if($r->estado!=='ACTIVA') throw new PagoInvalidoException($rid,'Reservacion no activa.');
                if($d['fecha_pago']<$r->fecha_reserva || $d['fecha_pago']>$r->fecha_limite) throw new PagoInvalidoException($rid,'Fecha fuera del plazo.');
                $q=$r->pagos(); if($id!==null) $q->where('id','<>',$id);
                if((int)$q->sum('monto_centavos')+$d['monto_centavos']>(int)$r->costo_centavos) throw new PagoInvalidoException($rid,'Monto superior al saldo pendiente.');
            }
            $m->fill($d); $m->save(); return $this->salida($m->refresh());
        });
    }
    public function eliminar(string $tipo,int $id): void { DB::transaction(fn()=>$this->buscar($tipo,$id)->delete()); }
    public function porMes(string $mes): array {
        Validator::make(['mes'=>$mes],['mes'=>'required|date_format:Y-m'])->validate();
        $inicio=CarbonImmutable::createFromFormat('!Y-m',$mes);
        return Pago::where('fecha_pago','>=',$inicio->toDateString())->where('fecha_pago','<',$inicio->addMonth()->toDateString())->orderBy('fecha_pago')->orderBy('id')->get()->map(fn($p)=>$this->salida($p))->all();
    }
    public function porEditorial(int $e,int $r): array {
        $res=Reservacion::where('editorial_id',$e)->findOrFail($r);
        return $res->pagos()->orderBy('fecha_pago')->orderBy('id')->get()->map(fn($p)=>$this->salida($p))->all();
    }
    private function resumen(Reservacion $r): array {
        $total=(int)$r->costo_centavos; $pagado=(int)$r->total_pagado;
        return ['editorial_id'=>$r->editorial_id,'editorial'=>$r->editorial->nombre,'reservacion_id'=>$r->id,'fecha_limite'=>$r->fecha_limite,
            'costo_total'=>Dinero::texto($total),'total_pagado'=>Dinero::texto($pagado),'saldo_pendiente'=>Dinero::texto($total-$pagado),'saldo_centavos'=>$total-$pagado];
    }
    private function consulta() { return Reservacion::with('editorial')->withSum('pagos as total_pagado','monto_centavos'); }
    public function saldo(int $id): array { return $this->resumen($this->consulta()->findOrFail($id)); }
    public function reportes(string $tipo,?int $editorial=null,?string $fecha=null): array {
        $q=$this->consulta()->where('estado','<>','CANCELADA')->orderBy('id');
        if($editorial!==null){ Editorial::findOrFail($editorial); $q->where('editorial_id',$editorial); }
        $fecha=$fecha??now()->toDateString(); Validator::make(['fecha'=>$fecha],['fecha'=>'required|date_format:Y-m-d'])->validate();
        return $q->get()->map(fn($r)=>$this->resumen($r))->filter(fn($r)=>match($tipo){
            'liquidadas'=>$r['saldo_centavos']<=0,
            'pendientes'=>$r['saldo_centavos']>0,
            'vencidas'=>$r['saldo_centavos']>0 && $r['fecha_limite']<$fecha,
            default=>abort(404),
        })->values()->all();
    }
}
