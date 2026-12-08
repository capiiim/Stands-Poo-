<?php
use Illuminate\Support\Facades\Artisan;
use App\Services\FileyService;
Artisan::command('filey:demo', function(FileyService $s) {
    $hoy=now()->toDateString(); $limite=now()->addDays(20)->toDateString();
    $e=$s->guardar('editoriales',null,['nombre'=>'Editorial Demo','correo'=>'demo@example.test']);
    foreach([20000,15000] as $i=>$pagado){
        $st=$s->guardar('stands',null,['metros_cuadrados'=>'10','precio_por_metro'=>'2000','estado'=>'RESERVADO']);
        $r=$s->guardar('reservaciones',null,['stand_id'=>$st['id'],'editorial_id'=>$e['id'],'fecha_reserva'=>$hoy,'fecha_limite'=>$limite,'estado'=>'ACTIVA','costo_total'=>'20000']);
        $s->guardar('pagos',null,['reservacion_id'=>$r['id'],'fecha_pago'=>$hoy,'monto'=>(string)$pagado]);
    }
    $this->info('EDITORIALES LIQUIDADAS'); $this->line(json_encode($s->reportes('liquidadas'),JSON_PRETTY_PRINT));
    $this->info('PAGOS PENDIENTES'); $this->line(json_encode($s->reportes('pendientes'),JSON_PRETTY_PRINT));
})->purpose('Crea dos reservaciones de demostracion, una liquidada y una pendiente.');
