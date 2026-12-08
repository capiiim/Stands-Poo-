<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('stands', function(Blueprint $t) {
            $t->id(); $t->unsignedBigInteger('metros_centesimos'); $t->unsignedBigInteger('precio_centavos'); $t->string('estado');
        });
        Schema::create('editoriales', function(Blueprint $t) { $t->id(); $t->string('nombre'); $t->string('correo'); });
        Schema::create('reservaciones', function(Blueprint $t) {
            $t->id(); $t->foreignId('stand_id')->constrained('stands')->restrictOnDelete();
            $t->foreignId('editorial_id')->constrained('editoriales')->restrictOnDelete();
            $t->date('fecha_reserva'); $t->date('fecha_limite'); $t->string('estado'); $t->unsignedBigInteger('costo_centavos');
        });
        Schema::create('pagos', function(Blueprint $t) {
            $t->id(); $t->foreignId('reservacion_id')->constrained('reservaciones')->restrictOnDelete(); $t->index('reservacion_id');
            $t->date('fecha_pago')->index(); $t->unsignedBigInteger('monto_centavos');
        });
    }
    public function down(): void { Schema::dropIfExists('pagos'); Schema::dropIfExists('reservaciones'); Schema::dropIfExists('editoriales'); Schema::dropIfExists('stands'); }
};
