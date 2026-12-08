package filey.pd6.modelo;

import java.math.BigDecimal;
import java.time.LocalDate;

// Resultado de consulta, no corresponde a una tabla nueva.
public record ResumenPago(int editorialId, String editorial, int reservacionId,
                          LocalDate fechaLimite, BigDecimal costoTotal, BigDecimal totalPagado) {
    public BigDecimal saldoPendiente() {
        return costoTotal.subtract(totalPagado);
    }
}
