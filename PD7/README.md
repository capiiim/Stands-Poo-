# PD7 — Listas de pagos de reservaciones

Tomé la pd6 y agregué dos listas para ver como van los pagos de las reservaciones, estas son la lista de reservaciones saldadas y las de pago pendiente para cubrir la reservación. Los resultados se presentan por reservación, porque una editorial puede tener más de una.

## Implementación

Para obtener estas listas se recuperan los pagos asociados a cada reservación, se suman los abonos realizados y se resta el resultado al costo total de la reservación. Si el saldo es igual a cero, la reservación aparece en la lista de liquidadas. Si el saldo es mayor a cero, aparece en la lista de pendientes, mostrando cuánto falta por pagar.

## Decisiones de diseño

Las consultas se hacen PagoDAO, porque esta clase se hace operaciones relacionadas con los pagos. El controlador solicita los resultados y la vista se encarga de mostrarlos en consola. Se utilizó LEFT JOIN para considerar también las reservaciones que todavía no tienen ningún abono. No tuve que cambiar la estructura de la base de datos ni agregar nuevas tablas, porque el saldo pendiente se puede calcular con la información que ya se tiene registrada. Así también me ahorro el problema de llegar a tener datos duplicados.

## Comprobación

En el main se muestra una reservación con pagos parciales y posteriormente se completa el pago total para comprobar que deja de aparecer en la lista de pendientes y pasa a la lista de reservaciones liquidadas.
