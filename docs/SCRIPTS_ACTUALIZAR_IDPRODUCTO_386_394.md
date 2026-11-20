# Scripts pendientes: IDs viejos de producto 386/394 → 9/10

Revisión de **funciones, procedimientos almacenados, triggers, vistas y eventos** en las bases presentes en `lamimaya-db-1`, más un escaneo de los scripts y código del repo.

Fecha de revisión: 2026-11-18.

---

## 1. Resumen ejecutivo

- La app usa `mayamaria2` (`include/lib/Conexion/Conexion.inc.php:9`).
- **`mayamaria2` está limpio**: no hay funciones, procedimientos, triggers, vistas ni eventos con `386` o `394`.
- **`mayamaria` sí conserva los IDs viejos**:
  - **5 objetos**
  - **9 cláusulas**
  - **11 apariciones literales** de `386`/`394`
- No hay **procedimientos almacenados** con `386`/`394` directamente.
- No hay **triggers** que llamen a las funciones afectadas.
- Hay **1 función wrapper** que llama a una función afectada: `pedidoBloqueadoXPrecios` → `pedidoHaCambiadoDePrecio`.
- El repo ya tiene el script corrector: **`cambiar_386_394_a_9_10.sql`**. Ese script ya fue aplicado a `mayamaria2`, pero **no a `mayamaria`**.
- El código PHP/Javascript ya usa `9`/`10`; no necesita cambio por este tema.
- Los archivos SQL base ya usan `9`/`10`; no necesitan cambio.
- Los únicos `386`/`394` en `ScriptsNuevosProductos/04_insertar_productos.sql` son decimales de precios/costos, no IDs de producto.

---

## 2. Estado por base de datos

Consultas ejecutadas sobre `information_schema` en `lamimaya-db-1`.

| Base | Funciones | Procedimientos | Triggers | Objetos con `386`/`394` | Estado |
|---|---:|---:|---:|---:|---|
| `mayamaria2` | 111 | 6 | 71 | 0 | OK, no requiere script. |
| `mayamaria` | 123 | 19 | 71 | 5 | Pendiente de actualizar. |

No se encontraron coincidencias en:

- `information_schema.VIEWS`.
- `information_schema.EVENTS`.
- `information_schema.ROUTINES` con `ROUTINE_TYPE='PROCEDURE'`.

---

## 3. Objetos de `mayamaria` que sí necesitan actualizarse

Equivalencia:

- `386` → `9` (MOLDURA).
- `394` → `10` (MAQUILA).

| # | Tipo | Objeto | Tabla | Referencia actual en BD | Reemplazo | Fuente corregida en repo |
|---:|---|---|---|---|---|---|
| 1 | TRIGGER | `invzmov_AFTER_INSERT` | `invzmov` | `IF NEW.idProducto <> 386 THEN` | `<> 9` | `cambiar_386_394_a_9_10.sql:74` |
| 2 | TRIGGER | `pedidodetalle_BEFORE_INSERT` | `pedidodetalle` | `IF NEW.idProducto = 394 THEN` | `= 10` | `cambiar_386_394_a_9_10.sql:171` |
| 3 | TRIGGER | `pedidodetalle_BEFORE_INSERT` | `pedidodetalle` | `IF NEW.idProducto <> 386 THEN` | `<> 9` | `cambiar_386_394_a_9_10.sql:252` |
| 4 | TRIGGER | `pedidodetalle_BEFORE_INSERT` | `pedidodetalle` | `IF NEW.idProducto = 386 THEN` | `= 9` | `cambiar_386_394_a_9_10.sql:259` |
| 5 | FUNCTION | `cotizacionHaCambiadoDePrecio` | — | `WHERE cd.idproducto NOT IN (386, 394)` | `NOT IN (9, 10)` | `cambiar_386_394_a_9_10.sql:286` |
| 6 | FUNCTION | `cotizacionHaCambiadoDePrecio` | — | `WHERE cd.idproducto = 386` | `= 9` | `cambiar_386_394_a_9_10.sql:293` |
| 7 | FUNCTION | `getRolloApartado` | — | `IF(pd.idProducto = 386, ...)` | `= 9` | `cambiar_386_394_a_9_10.sql:319` |
| 8 | FUNCTION | `pedidoHaCambiadoDePrecio` | — | `WHERE pd.idproducto NOT IN (386, 394)` | `NOT IN (9, 10)` | `cambiar_386_394_a_9_10.sql:371` |
| 9 | FUNCTION | `pedidoHaCambiadoDePrecio` | — | `WHERE pd.idproducto = 386` | `= 9` | `cambiar_386_394_a_9_10.sql:378` |

Conteo por objeto:

| Objeto | Apariciones `386` | Apariciones `394` | Total literals |
|---|---:|---:|---:|
| `cotizacionHaCambiadoDePrecio` | 2 | 1 | 3 |
| `getRolloApartado` | 1 | 0 | 1 |
| `pedidoHaCambiadoDePrecio` | 2 | 1 | 3 |
| `invzmov_AFTER_INSERT` | 1 | 0 | 1 |
| `pedidodetalle_BEFORE_INSERT` | 2 | 1 | 3 |
| **Total** | **8** | **3** | **11** |

---

## 4. Impacto indirecto

### 4.1. Procedimientos almacenados

No hay procedimientos con `386`/`394` en su definición.

No hay procedimientos que llamen directamente a las tres funciones afectadas.

### 4.2. Funciones wrapper

| Base | Función | Llama a | Estado |
|---|---|---|---|
| `mayamaria` | `pedidoBloqueadoXPrecios` | `pedidoHaCambiadoDePrecio` | Queda corregida automáticamente al actualizar la función llamada. No requiere recreate propio. |
| `mayamaria2` | `pedidoBloqueadoXPrecios` | `pedidoHaCambiadoDePrecio` | Ya usa la versión migrada. No requiere cambio. |

### 4.3. Triggers

No hay triggers que llamen a:

- `getRolloApartado`.
- `cotizacionHaCambiadoDePrecio`.
- `pedidoHaCambiadoDePrecio`.

### 4.4. Consumidores desde la aplicación

Estos lugares llaman a las funciones afectadas; **no requieren cambio**, pero se benefician de aplicar el script en `mayamaria`:

| Función SQL | Consumidor |
|---|---|
| `getRolloApartado` | `include/cron/apartadosfix.cron.php:193` |
| `getRolloApartado` | `html/views/reservedfixed.view.php:113` |
| `getRolloApartado` | `html/views/runcronapartadosfix.view.php:153` |
| `cotizacionHaCambiadoDePrecio` | `include/controler/pedidonuevo.inc.php:3007` |
| `cotizacionHaCambiadoDePrecio` | `include/controler/pedidonuevo2.inc.php:2926` |
| `cotizacionHaCambiadoDePrecio` | `include/controler/pedidonuevo3.inc.php:2950` |
| `cotizacionHaCambiadoDePrecio` | `include/controler/pedidonuevo7.inc.php:2349` |
| `cotizacionHaCambiadoDePrecio` | `include/controler/pedidonuevo8.inc.php:2929` |
| `cotizacionHaCambiadoDePrecio` | `include/controler/pedidoactualizaprecios.inc.php:3488` |
| `pedidoHaCambiadoDePrecio` | `include/cron/autorizaautomatico.cron.php:205` |
| `pedidoBloqueadoXPrecios` | `include/controler/pedido.inc.php:116` |
| `pedidoBloqueadoXPrecios` | `include/controler/pedidoactualizaprecios.inc.php:168` |
| `pedidoBloqueadoXPrecios` | `include/model/extend/model.pedido.inc.php:363` |

Nota aparte: `include/cron/autorizaautomatico.cron.php:205` llama a `pedidoHaCambiadoDePrecio` con tres argumentos, pero la función en BD tiene una sola firma (`pIdPedido`). Ese problema es independiente del cambio de IDs.

---

## 5. Scripts/artifacts del repo: qué hacer

| Archivo |Estado| Acción |
|---|---|---|
| `cambiar_386_394_a_9_10.sql` | Contiene las 5 definiciones corregidas con `9`/`10`. | **Pendiente ejecutar en `mayamaria`**. No ejecutar en `mayamaria2`. |
| `objetos_bd_idproducto_9_10.md` | Describe el escenario histórico y dice que ambas BD estaban pendientes. | Actualizar: `mayamaria2` ya está migrado; `mayamaria` sigue pendiente. También corregir “9 referencias” por “9 cláusulas / 11 apariciones”. |
| `www/lamimaya/docs/PEDIDO_TIPOS_PRODUCTO_EXPLOSION_SURTIDO.md` | Menciona hardcodeos `386` en código/triggers como riesgo actual. | Actualizar: el código PHP ya usa `9`; el riesgo real quedó en los objetos de `mayamaria`. |
| `www/lamimaya/SQL/lamimaya_first.sql` | Ya usa `9`/`10` en trigger y funciones. | Sin cambio. |
| `www/lamimaya/SQL/Funciones_Init.sql` | Ya usa `9` en `getRolloApartado`. | Sin cambio. |
| `www/lamimaya/include/controler/despacharpedidosucursal.inc.php` | Ya usa `$idProductoMoldura = 9` en `:91`, `:399`, `:1906`, `:2100`, `:2718`; consulta con `idProducto = 9` en `:2609`. | Sin cambio. |
| `www/lamimaya/include/controler/despacharpedido.inc.php` | Ya usa `9`. | Sin cambio. |
| `www/lamimaya/include/controler/pedidonuevo*.inc.php` | Ya usan `9`/`10`. | Sin cambio. |
| `www/lamimaya/html/js/system/*.js` | Los `386`/`394` encontrados son colores `#1ab394`. | Sin cambio. |
| `www/lamimaya/ScriptsNuevosProductos/04_insertar_productos.sql` | `386.90`, `394.38`, etc. son precios/costos. | Sin cambio. |

---

## 6. Orden recomendado de ejecución

1. Respaldar metadata de `mayamaria`:

   ```sh
   docker exec lamimaya-db-1 mysql -uroot -pmayaroot123 -B -e \
     "SHOW CREATE FUNCTION mayamaria.getRolloApartado\G \
      SHOW CREATE FUNCTION mayamaria.cotizacionHaCambiadoDePrecio\G \
      SHOW CREATE FUNCTION mayamaria.pedidoHaCambiadoDePrecio\G \
      SHOW CREATE TRIGGER mayamaria.invzmov_AFTER_INSERT\G \
      SHOW CREATE TRIGGER mayamaria.pedidodetalle_BEFORE_INSERT\G" \
     > db_objects_mayamaria_before_386_394.sql
   ```

2. Ejecutar el script corrector **solo en `mayamaria`**:

   ```sh
   docker exec -i lamimaya-db-1 mysql -uroot -pmayaroot123 mayamaria \
     < cambiar_386_394_a_9_10.sql
   ```

3. Volver a correr las consultas de verificación de la sección 7. El resultado esperado es 0 filas para `mayamaria`.

4. No ejecutar el script en `mayamaria2`: ya tiene `9`/`10` y, además, el script conserva exclusiones/ajustes propios de `mayamaria` en `getRolloApartado` (`pIdRollo = 60`, `pIdRollo = 86`, lista ampliada de `idPedidoDetalle`). Aplicarlo a `mayamaria2` introduciría drift.

---

## 7. Verificación posterior

Deben devolver **0 filas** después de aplicar el script a `mayamaria`:

```sh
docker exec lamimaya-db-1 mysql -uroot -pmayaroot123 -B -e "
SELECT ROUTINE_SCHEMA, ROUTINE_NAME, ROUTINE_DEFINITION
FROM information_schema.ROUTINES
WHERE ROUTINE_SCHEMA = 'mayamaria'
  AND (ROUTINE_DEFINITION LIKE '%386%' OR ROUTINE_DEFINITION LIKE '%394%');

SELECT TRIGGER_SCHEMA, TRIGGER_NAME, ACTION_STATEMENT
FROM information_schema.TRIGGERS
WHERE TRIGGER_SCHEMA = 'mayamaria'
  AND (ACTION_STATEMENT LIKE '%386%' OR ACTION_STATEMENT LIKE '%394%');
"
```

Confirmar que los objetos quedaron con `9`/`10`:

```sh
docker exec lamimaya-db-1 mysql -uroot -pmayaroot123 -B -e "
SELECT ROUTINE_NAME, ROUTINE_DEFINITION LIKE '%NOT IN (9, 10)%' AS ok_not_in
FROM information_schema.ROUTINES
WHERE ROUTINE_SCHEMA = 'mayamaria'
  AND ROUTINE_NAME IN ('cotizacionHaCambiadoDePrecio','pedidoHaCambiadoDePrecio');
"
```

---

## 8. Conclusión

El único trabajo pendiente por IDs viejos está en la base `mayamaria`:

- 2 triggers.
- 3 funciones.
- 9 cláusulas / 11 apariciones literales.

El script para corregirlos ya existe en `cambiar_386_394_a_9_10.sql`. `mayamaria2`, el código PHP/JS y los scripts SQL base ya están migrados a `9`/`10`.
