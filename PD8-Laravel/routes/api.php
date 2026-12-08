<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FileyController as C;
Route::get('pagos/mes/{mes}',[C::class,'mes']);
Route::get('editoriales/{e}/reservaciones/{r}/pagos',[C::class,'editorial'])->whereNumber(['e','r']);
Route::get('reservaciones/{id}/saldo',[C::class,'saldo'])->whereNumber('id');
Route::get('reportes/pendientes/{id}',[C::class,'pendientesEditorial'])->whereNumber('id');
Route::get('reportes/{tipo}',[C::class,'reporte'])->whereIn('tipo',['liquidadas','pendientes','vencidas']);
Route::where(['tipo'=>'stands|editoriales|reservaciones|pagos'])->group(function(){
    Route::get('{tipo}',[C::class,'index']); Route::post('{tipo}',[C::class,'store']);
    Route::get('{tipo}/{id}',[C::class,'show'])->whereNumber('id');
    Route::put('{tipo}/{id}',[C::class,'update'])->whereNumber('id');
    Route::delete('{tipo}/{id}',[C::class,'destroy'])->whereNumber('id');
});
