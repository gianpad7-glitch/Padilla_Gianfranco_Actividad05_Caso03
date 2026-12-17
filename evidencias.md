# Evidencias · Actividad 05 · Caso 03

**Estudiante** Gianfranco Padilla

**Entorno y commit del código probado** [Completar]

## P01

- **Requisito** RF03, R01 y R02
- **Cuenta** supervisor_ilo
- **Datos iniciales previstos** Original a las 15:00, reloj 14:00, asiento V2-08 libre, C-90 disponible
- **Pasos previstos** Confirmar ID 1
- **Resultado esperado** V2-08 y versión 2. V1-12 libre, 800 céntimos aplicados.
- **Resultado real** [Completar con mis resultados]
- **Estado de MySQL** [Completar con mi verificación]
- **Commit** [Completar]
- **Evidencia** [Enlazar mis capturas o mi salida]

## P02

- **Requisito** RF03, R01
- **Cuenta** supervisor_ilo
- **Datos iniciales previstos** Reloj 14:01
- **Pasos previstos** Confirmar ID 1
- **Resultado esperado** 409, plazo vencido. Sin cambios.
- **Resultado real** [Completar con mis resultados]
- **Estado de MySQL** [Completar con mi verificación]
- **Commit** [Completar]
- **Evidencia** [Enlazar mis capturas o mi salida]

## P03

- **Requisito** RF03, R01
- **Cuenta** supervisor_ilo
- **Datos iniciales previstos** Otra agencia vendió V2-08 a B-30
- **Pasos previstos** Confirmar ID 1
- **Resultado esperado** 409, asiento ocupado. Se conserva la venta y B-28 sigue en V1-12.
- **Resultado real** [Completar con mis resultados]
- **Estado de MySQL** [Completar con mi verificación]
- **Commit** [Completar]
- **Evidencia** [Enlazar mis capturas o mi salida]

## P04

- **Requisito** RF03, R02
- **Cuenta** supervisor_ilo
- **Datos iniciales previstos** C-90 pertenece a B-29 por 800 céntimos
- **Pasos previstos** Confirmar ID 1
- **Resultado esperado** 409, comprobante ajeno. Sin cambios del cambio de pasaje.
- **Resultado real** [Completar con mis resultados]
- **Estado de MySQL** [Completar con mi verificación]
- **Commit** [Completar]
- **Evidencia** [Enlazar mis capturas o mi salida]

## P05

- **Requisito** RF03, R02
- **Cuenta** supervisor_ilo
- **Datos iniciales previstos** V2 a 4500 céntimos y solicitud sin referencia
- **Pasos previstos** Confirmar ID 1
- **Resultado esperado** V2-08 y versión 2, cargo cero.
- **Resultado real** [Completar con mis resultados]
- **Estado de MySQL** [Completar con mi verificación]
- **Commit** [Completar]
- **Evidencia** [Enlazar mis capturas o mi salida]

## P06

- **Requisito** RF03, CU06
- **Cuenta** supervisor_moquegua
- **Datos iniciales previstos** Solicitud 1 de Ilo y estado inicial consultado
- **Pasos previstos** Confirmar ID 1 y comparar SQL antes y después
- **Resultado esperado** 403, versiones, cobro, solicitud e historial intactos.
- **Resultado real** [Completar con mis resultados]
- **Estado de MySQL** [Completar con mi verificación]
- **Commit** [Completar]
- **Evidencia** [Enlazar mis capturas o mi salida]

## P07

- **Requisito** RF03, R01 y R02
- **Cuenta** supervisor_ilo
- **Datos iniciales previstos** Estado inicial y disparador activado
- **Pasos previstos** Confirmar, comprobar, quitar disparador y reintentar
- **Resultado esperado** 500 y reversión completa. Segundo intento confirmado.
- **Resultado real** [Completar con mis resultados]
- **Estado de MySQL** [Completar con mi verificación]
- **Commit** [Completar]
- **Evidencia** [Enlazar mis capturas o mi salida]

## Variación 90 min

- **Requisito** RF03, R01
- **Cuenta** supervisor_ilo
- **Datos iniciales previstos** Restauración independiente antes de cada hora
- **Pasos previstos** Confirmar a 13:30 y a 13:31
- **Resultado esperado** 13:30 aceptado. 13:31 rechazado.
- **Resultado real** [Completar con mis resultados]
- **Estado de MySQL** [Completar con mi verificación]
- **Commit** [Completar]
- **Evidencia** [Enlazar mis capturas o mi salida]

## Reporte y reenvío

- **Requisito** RF05
- **Cuenta** supervisor_ilo y auditoria_ilo
- **Datos iniciales previstos** P01 confirmada
- **Pasos previstos** Repetir ID 1 y comparar resumen de Ilo del 16/12/2026 con CSV
- **Resultado esperado** 409 en el reenvío. Ambos formatos muestran un cambio y S/ 8.
- **Resultado real** [Completar con mis resultados]
- **Estado de MySQL** [Completar con mi verificación]
- **Commit** [Completar]
- **Evidencia** [Enlazar mis capturas o mi salida]

## Solicitud y cancelación

- **Requisito** RF01, RF02 y RF04
- **Cuenta** agente_ilo y supervisor_ilo
- **Datos iniciales previstos** Datos restaurados
- **Pasos previstos** Consultar, solicitar V3 asiento 8 y cancelar con motivo
- **Resultado esperado** Solicitud pendiente y luego cancelada con motivo. Boleto y cobro sin cambios.
- **Resultado real** [Completar con mis resultados]
- **Estado de MySQL** [Completar con mi verificación]
- **Commit** [Completar]
- **Evidencia** [Enlazar mis capturas o mi salida]

## Comprobación desde el PHP entregado

Ejecutar `php pruebas/consulta_mysqli.php B-28` y describir su salida de solo lectura. [Completar]

## Diseño y uso de IA

[Explicar con mis resultados dónde se decidió el permiso, cómo se revirtió el cambio y qué pasó al reenviar P01].
Si usé IA, describir la ayuda recibida, la sugerencia que comprobé, el ajuste y lo que observé en la prueba. [Completar]
