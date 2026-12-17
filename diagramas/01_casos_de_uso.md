# Casos de uso

```mermaid
flowchart LR
    A[Agente] --> C1[CU01 Consultar salidas]
    A --> C2[CU02 Solicitar cambio]
    S[Supervisor] --> C3[CU03 Cambiar pasaje]
    S --> C4[CU04 Cancelar solicitud]
    U[Auditoría] --> C5[CU05 Consultar resumen]
    U --> C7[CU07 Exportar CSV]
    C2 & C3 & C4 -. incluye .-> C6[CU06 Validar permiso y alcance]
    C7 -. extiende .-> C5
```

CU03 decide el ámbito con la agencia emisora del boleto asociado a la solicitud. P01 autoriza a Supervisor Ilo y P06 deniega al Supervisor Moquegua sobre el mismo ID.
