# Secuencia de CU03

```mermaid
sequenceDiagram
    actor N as Navegador
    participant C as Controlador
    participant S as ServicioCaso
    participant R as RepositorioPDO
    participant D as MySQL
    N->>C: POST confirmar, ID, token
    C->>S: resolver con cuenta de sesión
    S->>R: Buscar solicitud y agencia emisora
    R->>D: SELECT parametrizado
    alt Rol o ámbito ajeno
        C-->>N: 403
    else Autorizado
        S->>R: Abrir transacción y releer con bloqueo
        R->>D: BEGIN y SELECT FOR UPDATE
        alt Conflicto de negocio
            R->>D: ROLLBACK
            C-->>N: 409
        else Cambio admitido
            S->>R: Mover boleto, guardar versión y solicitud
            opt Diferencia positiva
                S->>R: Marcar cobro validado como utilizado
            end
            S->>R: Registrar actor, fecha y acción
            alt Escritura falla
                R->>D: ROLLBACK
                C-->>N: 500 controlado
            else Operación completa
                R->>D: COMMIT
                C-->>N: 303 al detalle GET
            end
        end
    end
```

La decisión sobre la diferencia se toma antes de escribir. Con la rama de cobro positivo se valida y bloquea la referencia. La actualización de la ocupación es la primera escritura y el historial es la última.
