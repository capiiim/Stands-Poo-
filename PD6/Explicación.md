# FILEY — PD7: Consultas de pagos de reservaciones

## 1. ¿Qué se implementó?

Tomando como base la PD6, se agregaron dos consultas para conocer el estado de los pagos de las reservaciones:

- Lista de editoriales que han saldado el pago de su reservación.
- Lista de pagos pendientes para cubrir cada reservación, indicando cuánto falta pagar.

Los resultados se presentan por reservación, ya que una editorial puede tener más de una.

## 2. ¿Cómo se implementó y por qué?

En `PagoDAO.java` se agregó el método `listarResumenes()`, que recupera el nombre de la editorial, el identificador de la reservación, su costo total, su fecha límite y los abonos registrados mediante JDBC.

Se utiliza `JOIN` para relacionar las reservaciones con las editoriales y `LEFT JOIN` para relacionarlas con los pagos. Se eligió `LEFT JOIN` porque permite incluir las reservaciones que todavía no tienen ningún abono. Las reservaciones canceladas se excluyen de la consulta.

Los abonos se acumulan en Java por identificador de reservación mediante un `LinkedHashMap`. Cada resultado se representa con la clase `ResumenPago`, que calcula el saldo pendiente:

```java
public BigDecimal saldoPendiente() {
    return costoTotal.subtract(totalPagado);
}
```

Se utiliza `BigDecimal` para mantener la precisión de las cantidades monetarias.

### Lista de editoriales que han saldado el pago

En `PagoDAO.java` se agregó el método:

```java
public List<ResumenPago> listarEditorialesLiquidadas() throws SQLException {
    return listarResumenes().stream()
            .filter(x -> x.saldoPendiente().signum() <= 0).toList();
}
```

Se filtran las reservaciones cuyo saldo es cero o menor. Las validaciones de pagos existentes impiden registrar abonos superiores al saldo, por lo que normalmente una reservación liquidada tiene saldo cero.

### Lista de pagos pendientes para cubrir la reservación

En `PagoDAO.java` se agregó el método:

```java
public List<ResumenPago> listarPagosPendientes() throws SQLException {
    return listarResumenes().stream()
            .filter(x -> x.saldoPendiente().signum() > 0).toList();
}
```

Se filtran las reservaciones con saldo mayor que cero. Se muestra el nombre de la editorial, identificador de la reservación, costo total, cantidad abonada, cantidad pendiente y fecha límite. La vista también distingue entre pagos vigentes y vencidos según la fecha de consulta.

## 3. Cambios en las capas del sistema

| Clase | Cambio realizado |
|---|---|
| `ResumenPago.java` | Representa el resultado de las consultas y calcula el saldo pendiente. |
| `PagoDAO.java` | Recupera los datos mediante JDBC, suma los abonos y filtra las reservaciones liquidadas o pendientes. |
| `CrudController.java` | Invoca las consultas y demuestra los resultados antes y después de liquidar una reservación. |
| `ConsolaVista.java` | Presenta ambas listas en consola. |

Se mantuvo el patrón MVC y la separación entre la conexión a la BD y las operaciones de consulta. Ambas funcionalidades corresponden a la operación **READ** del CRUD.

No se modificó la estructura de la base de datos ni se agregaron nuevas tablas. El saldo pendiente se calcula a partir de la información existente, evitando guardar un dato redundante que podría quedar desactualizado si se modifica o elimina un abono. No se necesitaron excepciones propias adicionales para estas dos consultas; se conserva el manejo de `SQLException`.

## 4. Ejemplo de funcionamiento

| Costo de reservación | Total abonado | Saldo pendiente | Resultado |
|---:|---:|---:|---|
| $20,000.00 | $0.00 | $20,000.00 | Pendiente |
| $20,000.00 | $15,000.00 | $5,000.00 | Pendiente |
| $20,000.00 | $20,000.00 | $0.00 | Liquidada |

En la demostración existente se registran dos abonos de $5,000 y $10,000, y posteriormente se corrige el segundo abono a $15,000 para liquidar la reservación.

## 5. Explicación para la presentación

Para la PD7 agregamos dos consultas que permiten saber qué editoriales ya liquidaron sus reservaciones y cuánto les falta pagar a las que todavía tienen saldo pendiente. Reutilizamos las tablas de editorial, reservación y pago de la PD6. En el DAO recuperamos los datos, sumamos los abonos de cada reservación y los restamos del costo total. Si el saldo es cero, la reservación está liquidada; si es mayor que cero, aparece en la lista de pendientes. Utilizamos `LEFT JOIN` para incluir las reservaciones sin abonos y `BigDecimal` para manejar los montos con precisión. No fue necesario modificar la base de datos, porque el saldo es un dato calculado. El controlador solicita las consultas al DAO y la vista muestra los resultados, manteniendo el patrón MVC.
