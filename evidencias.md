# Evidencias · Actividad 05 · Caso 03

**Estudiante** Gianfranco Padilla

**Entorno y commit del código probado** Laragon en Windows, PHP y MySQL en el esquema `pasajes_gianfranco_pruebas`. Commit probado `05365d5`.

[Commit del código probado](pruebas/evidencias/00_commit.webp) · [Servidor local](pruebas/evidencias/00_servidor.webp)

## P01

- **Requisito** RF03, R01 y R02
- **Cuenta** supervisor_ilo
- **Datos iniciales** B-28 en V1-12, versión 1, tarifa S/ 45.00. Salida original a las 15:00, reloj a las 14:00 y plazo de 60 min. Solicitud 1 pendiente, V2-08 libre y C-90 disponible.
- **Pasos** Confirmé la solicitud 1 justo a las 14:00 y ejecuté `SOURCE sql/03_verificar.sql;`.
- **Resultado esperado** V2-08 y versión 2. V1-12 libre, 800 céntimos aplicados.
- **Resultado real** El portal confirmó la solicitud 1. B-28 pasó a V2-08, versión 2, tarifa S/ 53.00 y cargo de S/ 8.00.
- **Estado de MySQL** V1-12 quedó libre y V2-08 asignado a B-28. Se conservaron ambas versiones. La solicitud quedó Confirmada con `cobrado=800` y `cobro_id=90`. C-90 quedó con `utilizado=1` y se registró «Cambio confirmado».
- **Commit** `05365d5`
- **Evidencia** [Estado inicial](pruebas/evidencias/P01_antes.webp) · [Confirmación web](pruebas/evidencias/P01_web.webp) · [MySQL 1 de 2](pruebas/evidencias/P01_mysql_01.webp) · [MySQL 2 de 2](pruebas/evidencias/P01_mysql_02.webp)

## P02

- **Requisito** RF03, R01
- **Cuenta** supervisor_ilo
- **Datos iniciales** Datos restaurados y reloj a las 14:01, con plazo de 60 min.
- **Pasos** Apliqué `sql/04_p02.sql`, intenté confirmar el ID 1 y verifiqué con `sql/03_verificar.sql`.
- **Resultado esperado** 409, plazo vencido. Sin cambios.
- **Resultado real** El portal devolvió 409 por plazo vencido e indicó las 14:00 como última hora permitida.
- **Estado de MySQL** B-28 conservó V1-12 y versión 1. V2-08 siguió libre, la solicitud 1 siguió Pendiente y C-90 quedó con `utilizado=0`. El historial solo mostró la creación.
- **Commit** `05365d5`
- **Evidencia** [Rechazo web](pruebas/evidencias/P02_plazo_vencido.webp) · [MySQL 1 de 2](pruebas/evidencias/P02_mysql_01.webp) · [MySQL 2 de 2](pruebas/evidencias/P02_mysql_02.webp)

## P03

- **Requisito** RF03, R01
- **Cuenta** supervisor_ilo
- **Datos iniciales** Tras restaurar, el script de venta simulada asignó V2-08 a B-30 mientras la solicitud 1 seguía pendiente.
- **Pasos** Apliqué `sql/05_p03.sql`, intenté confirmar el ID 1 y revisé los titulares y el cobro en MySQL.
- **Resultado esperado** 409, asiento ocupado. Se conserva la venta y B-28 sigue en V1-12.
- **Resultado real** El portal devolvió 409 e indicó que el asiento de destino estaba ocupado.
- **Estado de MySQL** V2-08 siguió asignado a B-30 y V1-12 a B-28. B-28 conservó la versión 1. La solicitud quedó Pendiente y C-90 con `utilizado=0`. El historial solo mostró la creación.
- **Commit** `05365d5`
- **Evidencia** [Rechazo web](pruebas/evidencias/P03_asiento_ocupado.webp) · [MySQL 1 de 2](pruebas/evidencias/P03_mysql_01.webp) · [MySQL 2 de 2](pruebas/evidencias/P03_mysql_02.webp)

## P04

- **Requisito** RF03, R02
- **Cuenta** supervisor_ilo
- **Datos iniciales** Datos restaurados y C-90 pagado por 800 céntimos, vinculado a B-29.
- **Pasos** Apliqué `sql/06_p04.sql`, intenté confirmar el ID 1 de B-28 y revisé los datos en MySQL.
- **Resultado esperado** 409, comprobante ajeno. Sin cambios del cambio de pasaje.
- **Resultado real** El portal devolvió 409 por comprobante inválido para el boleto o importe.
- **Estado de MySQL** C-90 permaneció vinculado a B-29 con `pagado=1` y `utilizado=0`. B-28 conservó V1-12, versión 1. V2-08 siguió libre y la solicitud quedó Pendiente con `cobrado=0`. El historial solo mostró la creación.
- **Commit** `05365d5`
- **Evidencia** [Rechazo web](pruebas/evidencias/P04_comprobante_ajeno.webp) · [MySQL 1 de 2](pruebas/evidencias/P04_mysql_01.webp) · [MySQL 2 de 2](pruebas/evidencias/P04_mysql_02.webp)

## P05

- **Requisito** RF03, R02
- **Cuenta** supervisor_ilo
- **Datos iniciales** Datos restaurados, tarifa de V2 igual a la de V1 (4500 céntimos) y solicitud 1 sin referencia.
- **Pasos** Apliqué `sql/06b_p05.sql`, confirmé el ID 1 y verifiqué el resultado en MySQL.
- **Resultado esperado** V2-08 y versión 2, cargo cero.
- **Resultado real** El portal confirmó el cambio a V2-08, versión 2, con tarifa S/ 45.00 y cargo S/ 0.00.
- **Estado de MySQL** Se liberó V1-12. La solicitud quedó Confirmada con referencia y `cobro_id` en NULL, y `cobrado=0`. C-90 quedó con `utilizado=0`. El historial registró la confirmación con cargo cero.
- **Commit** `05365d5`
- **Evidencia** [Confirmación web](pruebas/evidencias/P05_sin_cargo.webp) · [MySQL 1 de 2](pruebas/evidencias/P05_mysql_01.webp) · [MySQL 2 de 2](pruebas/evidencias/P05_mysql_02.webp)

## P06

- **Requisito** RF03, CU06
- **Cuenta** supervisor_moquegua
- **Datos iniciales** Datos restaurados. La solicitud 1 correspondía a un boleto emitido por Ilo.
- **Pasos** Intenté confirmar el ID 1 como `supervisor_moquegua` y ejecuté `sql/03_verificar.sql` después del rechazo. P01 documenta la confirmación con la cuenta supervisora de Ilo.
- **Resultado esperado** 403, versiones, cobro, solicitud e historial intactos.
- **Resultado real** El portal devolvió 403 e indicó que la cuenta carecía de permiso en la agencia emisora del boleto.
- **Estado de MySQL** La salida posterior muestra B-28 en V1-12, versión 1, V2-08 libre, la solicitud Pendiente, C-90 con `utilizado=0` y el movimiento de creación como único registro.
- **Commit** `05365d5`
- **Evidencia** [Rechazo web](pruebas/evidencias/P06_fuera_de_ambito.webp) · [MySQL posterior 1 de 2](pruebas/evidencias/P06_mysql_despues_01.webp) · [MySQL posterior 2 de 2](pruebas/evidencias/P06_mysql_despues_02.webp)

El paquete incluye la verificación posterior. La captura inicial de este caso no se adjuntó.

## P07

- **Requisito** RF03, R01 y R02
- **Cuenta** supervisor_ilo
- **Datos iniciales** Datos restaurados. El disparador de `sql/07_fallo.sql` provoca un error al insertar el movimiento de confirmación, después de las otras escrituras.
- **Pasos** Intenté confirmar el ID 1, verifiqué en MySQL, ejecuté `sql/08_quitar_fallo.sql` sin restaurar y volví a confirmar el ID 1.
- **Resultado esperado** 500 y reversión completa. Segundo intento confirmado.
- **Resultado real** El primer intento devolvió 500. Después de retirar el disparador, el portal confirmó el cambio y mostró el cargo de S/ 8.00.
- **Estado de MySQL** Tras el 500, B-28 seguía en V1-12, versión 1, con V2-08 libre, solicitud Pendiente, C-90 con `utilizado=0` y solo el movimiento de creación. Tras el reintento aparecieron V2-08, versión 2, solicitud Confirmada, C-90 con `utilizado=1` y un movimiento de confirmación.
- **Commit** `05365d5`
- **Evidencia** [Error 500 en el portal](pruebas/evidencias/P07_error_500.webp) · [Reversión MySQL 1 de 2](pruebas/evidencias/P07_mysql_reversion_01.webp) · [Reversión MySQL 2 de 2](pruebas/evidencias/P07_mysql_reversion_02.webp) · [Reintento confirmado](pruebas/evidencias/P07_reintento_exitoso.webp) · [Estado final MySQL 1 de 2](pruebas/evidencias/P07_mysql_final_01.webp) · [Estado final MySQL 2 de 2](pruebas/evidencias/P07_mysql_final_02.webp)

El paquete incluye la verificación posterior. La captura inicial de este caso no se adjuntó.

## Variación 90 min

- **Requisito** RF03, R01
- **Cuenta** supervisor_ilo
- **Datos iniciales** V1 salía a las 15:00. Al restar 90 minutos, la última hora válida era 13:30. Se restauraron los datos antes de probar cada hora.
- **Pasos** Apliqué `sql/09_variacion_1330.sql` y confirmé el ID 1. Después de restaurar, apliqué `sql/10_variacion_1331.sql` e intenté confirmar el mismo ID.
- **Resultado esperado** 13:30 aceptado. 13:31 rechazado.
- **Resultado real** A las 13:30 el portal confirmó con un cargo de S/ 8.00. A las 13:31 devolvió 409 e indicó las 13:30 como última hora permitida.
- **Estado de MySQL** A las 13:30 la solicitud quedó Confirmada, B-28 pasó a V2-08, versión 2, y C-90 quedó utilizado. A las 13:31 la solicitud siguió Pendiente, B-28 conservó V1-12, versión 1, y C-90 quedó con `utilizado=0`.
- **Commit** `05365d5`
- **Evidencia** [Reloj y solicitud antes de confirmar](pruebas/evidencias/Variacion_1330_antes.webp) · [Confirmación a las 13:30](pruebas/evidencias/Variacion_1330_web.webp) · [MySQL 13:30 1 de 2](pruebas/evidencias/Variacion_1330_mysql_01.webp) · [MySQL 13:30 2 de 2](pruebas/evidencias/Variacion_1330_mysql_02.webp) · [Rechazo a las 13:31](pruebas/evidencias/Variacion_1331_web.webp) · [MySQL 13:31 1 de 2](pruebas/evidencias/Variacion_1331_mysql_01.webp) · [MySQL 13:31 2 de 2](pruebas/evidencias/Variacion_1331_mysql_02.webp)

## Reporte y reenvío

- **Requisito** RF05
- **Cuenta** supervisor_ilo y auditoria_ilo
- **Datos iniciales** Solicitud 1 confirmada en P01, agencia Ilo, fecha 16/12/2026.
- **Pasos** Reenvié la confirmación del ID 1 como `supervisor_ilo`. Como `auditoria_ilo`, filtré por Ilo y el 16/12/2026, exporté el CSV y comparé los datos con el resumen web.
- **Resultado esperado** 409 en el reenvío. Ambos formatos muestran un cambio y S/ 8.
- **Resultado real** El reenvío devolvió 409 e indicó «La solicitud ya fue resuelta». El resumen web y el CSV coincidieron en un cambio confirmado y S/ 8.00 cobrados.
- **Estado de MySQL** Las evidencias de P01 muestran una única confirmación, la versión 2 vigente y un cargo de 800 céntimos aplicado a C-90.
- **Commit** `05365d5`
- **Evidencia** [Reenvío rechazado](pruebas/evidencias/P01_reenvio.webp) · [Resumen web](pruebas/evidencias/P01_resumen.webp) · [CSV abierto en Excel 1 de 2](pruebas/evidencias/P01_csv_excel_01.webp) · [CSV abierto en Excel 2 de 2](pruebas/evidencias/P01_csv_excel_02.webp)

## Solicitud y cancelación

- **Requisito** RF01, RF02 y RF04
- **Cuenta** agente_ilo y supervisor_ilo
- **Datos iniciales** Datos restaurados. B-28 en V1-12, versión 1, tarifa S/ 45.00. La solicitud 1 del juego de datos seguía Pendiente.
- **Pasos** Como `agente_ilo`, consulté B-28 y solicité V3, asiento 8, de igual tarifa, con la referencia vacía. Como `supervisor_ilo`, cancelé la solicitud 2 con el motivo «Pasajera desiste».
- **Resultado esperado** Solicitud pendiente y luego cancelada con motivo. Boleto y cobro sin cambios.
- **Resultado real** El portal mostró la solicitud 2 Pendiente y luego Cancelada, con el motivo registrado y S/ 0.00 cobrado. La solicitud 1 siguió Pendiente.
- **Estado de MySQL** La verificación de RF04 se documenta en las dos capturas de `SOURCE sql/03_verificar.sql;` enlazadas abajo. Comprueba que muestren B-28 en V1-12, versión 1, C-90 con `utilizado=0` y el movimiento «Solicitud cancelada» para el ID 2.
- **Commit** `05365d5`
- **Evidencia** [Boleto vigente y formulario](pruebas/evidencias/RF01_boleto_y_formulario.webp) · [Solicitud 2 Pendiente](pruebas/evidencias/RF02_solicitud_pendiente.webp) · [Solicitud 2 Cancelada y motivo](pruebas/evidencias/RF04_solicitud_cancelada.webp) · [Validación adicional para V2 con diferencia de tarifa](pruebas/evidencias/RF02_intento_sin_referencia.webp)

**Capturas finales de RF04**

- [RF04_mysql_01.jpg](pruebas/evidencias/RF04_mysql_01.jpg) debe mostrar el boleto vigente y las solicitudes, con el ID 2 Cancelada y el motivo «Pasajera desiste».
- [RF04_mysql_02.jpg](pruebas/evidencias/RF04_mysql_02.jpg) debe mostrar las versiones, el estado de C-90 y el movimiento de cancelación del ID 2.

## Comprobación desde el PHP entregado

- **Requisito** Verificación independiente de solo lectura mediante MySQLi.
- **Cuenta y datos iniciales** Terminal de Laragon con la configuración de conexión del proyecto, después de confirmar P01.
- **Pasos** Ejecuté `php pruebas/consulta_mysqli.php B-28`.
- **Resultado esperado** Mostrar el boleto vigente, las versiones, la solicitud, el cobro y los movimientos.
- **Resultado real y MySQL** El JSON mostró el esquema `pasajes_gianfranco_pruebas`, B-28 en V2-08 con versión 2, las dos versiones, la solicitud Confirmada, los 800 céntimos, C-90 con `utilizado=1` y los movimientos de creación y confirmación.
- **Commit** `05365d5`
- **Evidencia** [Salida MySQLi 1 de 2](pruebas/evidencias/P01_consulta_mysqli_01.webp) · [Salida MySQLi 2 de 2](pruebas/evidencias/P01_consulta_mysqli_02.webp)

## Diseño y uso de IA

- **Permiso por agencia.** `ServicioCaso::autorizar` comprueba el rol de la cuenta de sesión y la agencia emisora del boleto. P06 devuelve 403 al supervisor de Moquegua para el boleto de Ilo. En P01, el supervisor de Ilo confirma la solicitud.
- **Reversión.** `RepositorioPDO::transaccion` ejecuta `rollBack()` si ocurre una excepción. El movimiento forma parte de la misma transacción que el cambio de boleto, asiento, cobro, versión y solicitud. En P07 el disparador hizo fallar el movimiento y la verificación mostró la reversión de los cambios.
- **Reenvío y resumen.** La confirmación bloquea el boleto y la solicitud y verifica que la solicitud siga pendiente y que su versión de origen siga vigente. Tras P01, el reenvío se rechazó con 409. El resumen web y el CSV aplicaron los mismos filtros y mostraron un cambio con S/ 8.00.
- **Ocupación.** La restricción única sobre salida y asiento protege la ocupación vigente. Las versiones conservan los datos de los viajes anteriores. P03 demuestra el rechazo de un asiento ocupado por otro boleto.
- **Uso de IA.** Usé IA como apoyo para estructurar las pruebas y redactar estas evidencias. La comprobación sugerida para P07 consistió en provocar un fallo después de las escrituras y reintentar tras retirar el disparador, sin restaurar entre ambos intentos. Las capturas muestran el 500, el estado revertido en MySQL y la confirmación del reintento.
