# Cambio de pasaje en un terminal terrestre

Gianfranco Padilla · Actividad 05 · Caso 03

## 1. Instalación en el disco D

1. Extrae el ZIP en `D:\laragon\www`. Abre Laragon, pulsa **Start All** y abre **Terminal** (CMD/Cmder). Ejecuta línea por línea:

   ```cmd
   cd /d "D:\laragon\www\Padilla_Gianfranco_Actividad05_Caso03"
   composer install
   mysql --default-character-set=utf8mb4 -h 127.0.0.1 -u root
   ```

   Se requiere PHP 8.1+, PDO MySQL, MySQLi, Composer y MySQL o MariaDB con InnoDB. Si MySQL usa contraseña, añade `-p`. Si usa otro puerto, añade `-P PUERTO`. Para que PHP use tus datos de conexión, copia `config/ejemplo.php` a `config/local.php` y ajusta los valores. Git ignora la configuración local.

2. En `mysql>` o `MariaDB>`, ejecuta:

   ```sql
   SOURCE sql/01_esquema.sql;
   SOURCE sql/02_restaurar.sql;
   SOURCE sql/03_verificar.sql;
   EXIT;
   ```

   La base se llama `pasajes_gianfranco_pruebas`. El script de restauración elimina y reconstruye los **datos ficticios de esta práctica**. Úsalo únicamente en esa base. La fecha y hora están fijadas en la base para reproducir los resultados.

3. De vuelta en CMD, crea un commit del código **antes de tomar las evidencias**:

   ```cmd
   git init -b main
   git add .
   git commit -m "Implementa cambio de pasaje"
   git rev-parse --short HEAD
   ```

   Guarda el código que salga. Si Git te pide identidad, configura `git config user.name "Gianfranco Padilla"` y `git config user.email "TU_CORREO"` en esta carpeta y repite el commit.

4. Inicia el portal y deja abierta esa terminal:

   ```cmd
   php -S 127.0.0.1:8058 -t public
   ```

5. Abre <http://127.0.0.1:8058/>. La clave ficticia es **`Terminal03!`** para estas cuentas:

   | Usuario | Función |
   |---|---|
   | `agente_ilo` | Consulta B-28 y crea solicitudes pendientes de Ilo. |
   | `supervisor_ilo` | Confirma o cancela solicitudes de Ilo. |
   | `supervisor_moquegua` | Mismo rol, ámbito Moquegua. Úsalo en P06. |
   | `auditoria_ilo` | Consulta y exporta el resumen de Ilo. |

6. Abre otra terminal en la carpeta del proyecto. Repite el `cd /d` y el comando `mysql` del paso 1. Esa terminal es para los comandos `SOURCE`. Puedes mantener una tercera terminal CMD para PHP MySQLi y Git.

## 2. Dónde y cuándo guardar evidencia

La consigna exige registrar cada prueba con requisito, cuenta, estado inicial, pasos, resultado esperado y real, estado de MySQL y commit. No fija un número de capturas. Puedes usar capturas o copiar la salida de terminal como texto. Guarda tus archivos en `pruebas/evidencias/` y ajusta los enlaces en `evidencias.md` a sus nombres y extensiones reales.

**Entre casos independientes**, guarda primero la evidencia que acabas de obtener y luego ejecuta `SOURCE sql/02_restaurar.sql;`. En la web, vuelve al inicio o cambia de cuenta con **Salir**. La solicitud inicial tiene **ID 1**. B-28 está en V1 asiento 12, C-90 está pagado y disponible, y V2 asiento 08 está libre. Las cifras de MySQL se guardan en céntimos.

### P01 · Último minuto permitido

1. Entra como `supervisor_ilo`, comprueba que el reloj muestre **14:00** y que la solicitud **1** esté Pendiente.
2. Escribe **1** en ID de solicitud y pulsa **Confirmar cambio**.
3. **Captura P01_web** al ver B-28 en **V2 asiento 8, versión 2**, solicitud Confirmada y **S/ 8**.
4. En MySQL ejecuta `SOURCE sql/03_verificar.sql;`. **Guarda P01_mysql** con V1-12 libre, V2-08 ocupado por B-28, versiones 1 y 2 y C-90 utilizado.
5. **Sin restaurar**, pulsa Confirmar otra vez con el ID 1. Debe salir **409**. Guarda el aviso y comprueba que siga un solo cambio confirmado.

### Resumen y CSV · Hazlo inmediatamente después de P01

1. Sal del supervisor y entra como `auditoria_ilo`. Abre **Resumen**, elige **Ilo** y **16/12/2026**, pulsa **Consultar**.
2. **Captura la tabla con los filtros aplicados**. Debe mostrar Ilo, 2026-12-16, **1** cambio y **8.00** soles.
3. Pulsa **Exportar CSV** y abre el archivo descargado. Guarda una captura de las filas o copia el CSV a `pruebas/evidencias/`. Compara ambas salidas. Deben tener la misma fila y monto.
4. En una terminal CMD operativa, desde el proyecto, ejecuta `php pruebas/consulta_mysqli.php B-28`. **Guarda la salida antes de restaurar**. También puedes usar `php pruebas/consulta_mysqli.php B-28 > pruebas\evidencias\consulta_mysqli.txt`. La consulta de solo lectura usa el esquema de la aplicación y muestra boleto, versiones, solicitud, cobro y movimientos.

### P02 a P06 · Una restauración por caso

En cada fila, primero ejecuta `SOURCE sql/02_restaurar.sql;` y luego el ajuste indicado. Usa **ID 1** y **Confirmar cambio**. Captura la respuesta web y consulta `SOURCE sql/03_verificar.sql;` **antes de restaurar para el siguiente caso**.

| Caso | Ajuste y cuenta | Qué debe verse en la evidencia |
|---|---|---|
| P02 · Un minuto tarde | `SOURCE sql/04_p02.sql;` · supervisor_ilo. | **409** por plazo vencido a las 14:01. B-28 conserva V1-12, C-90 disponible y solicitud Pendiente. |
| P03 · Venta paralela | `SOURCE sql/05_p03.sql;` · supervisor_ilo. El script simula la venta de V2-08 desde la otra agencia, mientras la solicitud está pendiente. | **409** por asiento ocupado. V2-08 pertenece a B-30. B-28 conserva V1-12, C-90 disponible. |
| P04 · Comprobante ajeno | `SOURCE sql/06_p04.sql;` · supervisor_ilo. | **409** por comprobante inválido. C-90 sigue pagado por 800 céntimos, pero está vinculado a B-29. No se aplicó ni se cambió el boleto. |
| P05 · Misma tarifa | `SOURCE sql/06b_p05.sql;` · supervisor_ilo. | B-28 versión 2 en V2-08, solicitud Confirmada, **S/ 0** cobrado y C-90 sin utilizar. |
| P06 · Mismo rol fuera de ámbito | Sin ajuste. Ejecuta primero `SOURCE sql/03_verificar.sql;` y guarda **P06_mysql_antes**. Entra como **supervisor_moquegua** y confirma el ID 1 de Ilo. | **403**. Ejecuta la misma consulta sin restaurar y guarda **P06_mysql_despues**. Compara boleto, versiones, cobros, solicitud e historial. Contrasta con P01, donde supervisor_ilo sí pudo confirmar. |

### P07 · Reversión después de una escritura

1. Restaura y guarda el estado inicial con `SOURCE sql/03_verificar.sql;`.
2. En MySQL ejecuta `SOURCE sql/07_fallo.sql;`. El disparador de prueba hace fallar el INSERT del movimiento **después** de actualizar el boleto, el cobro, la versión y la solicitud.
3. Como `supervisor_ilo`, confirma la solicitud 1. **Captura el 500 esperado**.
4. Sin restaurar, ejecuta `SOURCE sql/03_verificar.sql;`. **Guarda el resultado de la reversión**. Debe coincidir con el inicial. B-28 conserva V1-12, V2-08 sigue libre, C-90 sigue disponible y no hay nueva versión ni movimiento de confirmación.
5. Ejecuta `SOURCE sql/08_quitar_fallo.sql;` **sin restaurar**. Vuelve al portal y confirma otra vez. **Guarda la pantalla y el SQL final**, con B-28 en V2-08 y C-90 utilizado.

### Variación individual · 90 minutos

1. Antes de ejecutar, explica que 15:00 menos 90 min da **13:30**. Justo a las 13:30 se permite confirmar. A las 13:31 se rechaza.
2. Restaura, ejecuta `SOURCE sql/09_variacion_1330.sql;` y confirma como supervisor de Ilo. Guarda el éxito web y la verificación de MySQL.
3. Restaura de nuevo, ejecuta `SOURCE sql/10_variacion_1331.sql;` y confirma el mismo ID 1. Guarda el 409 y la verificación con B-28 en el asiento original y cobro sin utilizar.

### RF01, RF02 y RF04 · Solicitar y cancelar desde la web

1. Restaura. Entra como `agente_ilo`. En B-28 abre **Salidas posteriores y asientos libres**. Captura el boleto vigente y el listado si quieres respaldar RF01.
2. Elige **V3 asiento 8, S/ 45**, deja la referencia vacía y pulsa **Solicitar cambio**. Captura la nueva solicitud Pendiente y anota el ID que muestra la tabla. El ID puede variar. B-28 conserva V1-12.
3. Entra como `supervisor_ilo`. Escribe el ID de la nueva solicitud y el motivo «Pasajera desiste» y pulsa **Cancelar solicitud**. Captura el estado Cancelada y el motivo. Verifica en SQL que el boleto, sus asientos y cobros no cambiaron y que se añadió el movimiento de cancelación.

## 3. Justificación y entrega

- **Permiso.** `ServicioCaso::autorizar` toma la agencia emisora del boleto consultado y la compara con la cuenta de sesión y su rol. La agencia que se ve en pantalla o el ID que llega por POST no otorgan permiso.
- **Reversión.** `RepositorioPDO::transaccion` usa una conexión y hace `rollBack()` ante una excepción. El movimiento se escribe antes del commit. P07 prueba el resultado.
- **Reenvío.** Se bloquean el boleto y la solicitud, se requiere Pendiente y versión vigente, y se impide el segundo cambio mediante la versión del boleto. El resumen solo contabiliza filas Confirmadas y suma el monto aplicado en ellas. HTML y CSV reciben el mismo procedimiento con idénticos filtros.
- **Ocupación.** `UNIQUE (salida_id, asiento)` en boletos garantiza como máximo un titular vigente. El bloqueo y la restricción protegen frente a otra ventanilla. Versiones conserva la ocupación histórica sin reservar el asiento anterior.

Completa `evidencias.md` con **tus resultados**, enlaces y el commit del código probado. Crea un repositorio vacío en GitHub. Desde la terminal de tu proyecto:

```cmd
git add evidencias.md pruebas/evidencias
git status --short
git commit -m "Documenta pruebas de cambio de pasaje"
git remote add origin https://github.com/gianpad7-glitch/Padilla_Gianfranco_Actividad05_Caso03.git
git push -u origin main
git archive --format=zip --prefix=Padilla_Gianfranco_Actividad05_Caso03/ -o "%USERPROFILE%\Downloads\Padilla_Gianfranco_Actividad05_Caso03.zip" HEAD
```

La URL de ejemplo supone que sigues usando `gianpad7-glitch`. Usa la URL real de tu nuevo repositorio si difiere. Si ya tienes un ZIP con el mismo nombre en Descargas, renómbralo antes de generar el final. Entrega **el ZIP con las evidencias y el enlace Git**.
