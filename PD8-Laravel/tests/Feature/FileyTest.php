<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
class FileyTest extends TestCase {
    use RefreshDatabase;
    public function test_reportes_y_validaciones(): void {
        $st=$this->postJson('/api/stands',['metros_cuadrados'=>'10','precio_por_metro'=>'2000','estado'=>'RESERVADO'])->assertCreated()->json('id');
        $e=$this->postJson('/api/editoriales',['nombre'=>'Test','correo'=>'test@example.test'])->assertCreated()->json('id');
        $r=$this->postJson('/api/reservaciones',['stand_id'=>$st,'editorial_id'=>$e,'fecha_reserva'=>'2026-11-12','fecha_limite'=>'2026-12-02','estado'=>'ACTIVA','costo_total'=>'20000'])->assertCreated()->json('id');
        $this->getJson('/api/reportes/pendientes')->assertOk()->assertJsonPath('0.saldo_pendiente','20000.00');
        $datos=['reservacion_id'=>$r,'fecha_pago'=>'2026-11-13','monto'=>'15000'];
        $p=$this->postJson('/api/pagos',$datos)->assertCreated()->json('id');
        $this->getJson('/api/reportes/pendientes')->assertJsonPath('0.saldo_pendiente','5000.00');
        $this->getJson('/api/pagos/mes/2026-11')->assertJsonCount(1);
        $this->getJson("/api/editoriales/$e/reservaciones/$r/pagos")->assertJsonCount(1);
        $this->postJson('/api/pagos',array_replace($datos,['monto'=>'5001']))->assertUnprocessable();
        $this->postJson('/api/pagos',array_replace($datos,['monto'=>'5000','fecha_pago'=>'2026-12-03']))->assertUnprocessable();
        $this->putJson("/api/pagos/$p",array_replace($datos,['monto'=>'20000']))->assertOk();
        $this->getJson('/api/reportes/liquidadas')->assertJsonPath('0.saldo_pendiente','0.00');
        $this->getJson('/api/reportes/pendientes')->assertJsonCount(0);
        $this->deleteJson("/api/pagos/$p")->assertNoContent();
        $this->getJson('/api/reportes/vencidas?fecha=2026-12-03')->assertJsonCount(1);
        $this->deleteJson("/api/reservaciones/$r")->assertNoContent();
        $this->deleteJson("/api/editoriales/$e")->assertNoContent();
        $this->deleteJson("/api/stands/$st")->assertNoContent();
    }
}
