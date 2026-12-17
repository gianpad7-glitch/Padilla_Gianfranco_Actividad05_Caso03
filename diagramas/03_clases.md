# Clases y relaciones

```mermaid
classDiagram
    Controlador --> ServicioCaso
    ServicioCaso --> RepositorioCaso
    RepositorioCaso <|.. RepositorioPDO
    Controlador --> ReporteCaso
    ReporteCaso <|-- ReporteVista
    ReporteCaso <|-- ReporteCsv
    class RepositorioCaso {
        <<interface>>
        +filas()
        +guardar()
        +transaccion()
    }
    class ReporteCaso {
        <<abstract>>
        +render(filas)
    }
    Agencia "1" --> "0..*" Cuenta
    Agencia "1" --> "0..*" Boleto
    Boleto "1" --> "1..*" Version
    Boleto "1" --> "0..*" Solicitud
    Solicitud "0..1" --> "0..1" Cobro : aplicado
    Boleto "1" --> "0..*" Cobro : titular
    Cuenta "1" --> "0..*" Movimiento
    Solicitud "1" --> "0..*" Movimiento
    Salida "1" --> "0..*" Asiento
    Asiento "1" --> "0..1" Boleto : titular vigente
```

Las entidades se implementan como tablas y arreglos de filas. Asiento se identifica por salida y número. En PHP se consulta y bloquea la ocupación y en MySQL la clave UNIQUE asegura la multiplicidad de cero o un boleto vigente. Boleto conserva la versión actual y Version guarda las anteriores. El mismo procedimiento filtrado alimenta ambas subclases del reporte.
