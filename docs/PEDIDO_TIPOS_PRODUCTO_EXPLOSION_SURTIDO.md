# Pedido, explosión y surtido por tipo de producto

Documento de referencia del ciclo completo: **cómo se guarda un pedido**, **cómo se calcula la explosión de material** y **cómo se surte/despacha cada renglón**, con foco en los tipos de producto usados por el sistema:

- `1` Lámina metálica.
- `4` Accesorio.
- `5` Rollo vendido por kilo dado de alta como producto.
- `9` Moldura.
- `10` Maquila de moldura.

También se documentan los campos que se actualizan en `pedidodetalle`, los movimientos de inventario, los triggers que intervienen y los riesgos detectados.

---

## 1. Fuentes y convenciones

### 1.1. Base de datos usada por la aplicación

La aplicación apunta a `mayamaria2`:

```php
// include/lib/Conexion/Conexion.inc.php:9
define("_BD_NAME", "mayamaria2");
```

El dump histórico (`SQL/lamimaya_first.sql`) es la fuente de DDL, pero **la base viva puede diferir**, especialmente en triggers. Para verificaciones:

```sh
docker exec lamimaya-db-1 mysql -uroot -pmayaroot123 mayamaria2 -e "SHOW TRIGGERS\G"
docker exec lamimaya-db-1 mysql -uroot -pmayaroot123 mayamaria2 -e "SHOW CREATE TABLE pedidodetalle\G"
```

Las vistas `viewproductos` y `viewrollos` ya fueron corregidas para `mayamaria2`, quitando el prefijo hardcodeado a `mayamaria`; ver `SQL/SQL_202611091200_fix_views_schema_prefix.sql`. Sin esa corrección, `despacharpedidosucursal` veía `vp.*` en `NULL` aunque el producto existiera.

### 1.2. Regla importante de ramificación

Aunque el catálogo tiene `idTipoProducto`, **la mayoría de la lógica no lo lee**. Las decisiones se toman con:

- `proShortUnidad`: `PZA`, `KG`, `ML`, `M2`.
- `idRollo`: si es `1`, normalmente significa “producto de stock / sin rollo real”.
- `idProducto`: `9`, `10`, `439` (ISOCINDU) y el legacy `386`.
- `cantidadReal`, `partida`, `totalExplotar`, `explotadoReal`, `partidaDespachada`.

### 1.3. IDs y unidades

Catálogo base en `SQL/lamimaya_first.sql:5419-5428`:

| `idTipoProducto` | Nombre | Uso principal |
|---:|---|---|
| 1 | LÁMINA | Lámina metálica, normalmente `idRollo > 1`, unidad `M2`/`ML`. |
| 2 | CANALÓN | Tipo histórico. |
| 3 | MOLDURA | Tipo histórico; el producto operativo actual es `idProducto=9`. |
| 4 | ACCESORIO | Normalmente `PZA`; también hay accesorios en `KG`. |
| 5 | ROLLO | Rollo vendido por kilo dado de alta como producto. |

Unidades en `SQL/lamimaya_first.sql:5425-5428`:

| `idUnidad` | Unidad |
|---:|---|
| 1 | `ML` |
| 2 | `M2` |
| 3 | `KG` |
| 4 | `PZA` |

IDs especiales:

| ID | Significado |
|---:|---|
| `9` | Moldura operativa actual. |
| `10` | Maquila de moldura. |
| `439` | ISOCINDU; explosión le da tratamiento especial similar a moldura. |
| `386` / `394` | IDs legacy de moldura/maquila; aún quedan hardcodeos en código y triggers. |
| `idRollo=1` | Marca de producto de stock / sin rollo físico real. |

---

## 2. Tablas y campos relevantes

### 2.1. `pedido`

DDL: `SQL/lamimaya_first.sql:1713`.

| Columna | Tipo / default | Papel |
|---|---|---|
| `idPedido` | `int AI PK` | Identificador. |
| `estado` | `enum('CAPTURADO','AUTORIZADO','PRODUCCION','TERMINADO','ENRUTA','ENTREGADO','CANCELADO') default 'CAPTURADO'` | Flujo general. |
| `explotado` | `enum('NO','SI') default 'NO'` | Marcador general de explosión. |
| `explotadook` | `enum('NO','SI') default 'NO'` | `SI` solo cuando la explosión terminó correctamente. |
| `despachado` | `enum('SI','NO') default 'NO'` | Marcador general de despacho. |
| `listo_para_producir` | `enum('NO','SI') default 'NO'` | Se activa al terminar explosión o surte stock. |
| `colocado` | `enum('SI','NO') default 'NO'` | Asignación a sucursales. |
| `apartarMercancia` | `enum('SI','NO') default 'SI'` | Control de apartado. |
| `porDecuento` / `porDescuento` | `decimal(9,2)` | Existen ambos; `porDecuento` es typo histórico. |

Ciclo real de `explotadook`:

- Default `NO`: `include/model/base/model.base.pedido.inc.php:30`, `SQL/lamimaya_first.sql:1733`.
- Se pone `SI` al completar explosión: `include/lib/explosion.inc.php:264`.
- Se pone `NO` al cancelar: `include/controler/cancelarpedido.inc.php:658`.
- El cron de explosión busca `explotadook='NO'` y estados `AUTORIZADO` o `PRODUCCION`: `include/cron/explosion.cron.php:89-93`.

`levantarPedido` **no escribe** `explotadook`.

### 2.2. `pedidodetalle`

DDL: `SQL/lamimaya_first.sql:2035`.

| Columna | Tipo / default | Uso |
|---|---|---|
| `IdPedido` | `int default 0` | El nombre exacto tiene `I` mayúscula; MySQL no distingue case. |
| `idProducto` | `int default 0` | Producto del renglón. |
| `idRolloBase` | `int default 1` | Rollo base; `1` = stock/sin rollo real. |
| `tipoPrecio`, `tipoPrecioOriginal` | `enum(...)` | Tipo de precio/rango. |
| `partida` | `decimal(9,2) default 0` | Cantidad pedida. En moldura puede representar piezas; en otros casos kilos/unidades. |
| `cantidad` | `decimal(9,2) default 0` | Cantidad por unidad de venta. |
| `cantidadReal` | `decimal(9,2) default 0` | Factor real usado en cálculos de lámina y conversiones. |
| `explotarUnidad` | `decimal(9,2) default 0` | Kilos por unidad en lámina; `1` en ramas PZA/KG/ML stock. |
| `totalExplotar` | `decimal(9,2) default 0` | Total a apartar/explotar. |
| `totalExplotado` | `decimal(9,2) default 0` | Total ya calculado como cubierto por explosión. |
| `explotadoReal` | `decimal(9,2) default 0` | Real descontado por movimientos de inventario. |
| `partidaDespachada` | `double default 0` | Piezas/unidades despachadas. En maquila se usa con kilos. |
| `mlDespachado` | `decimal(9,2) default 0` | ML despachados, usado por moldura/RP. |
| `partidaenvale` | `decimal(9,2) default 0` | Minúsculas; no existe `partidaEnVale`. |
| `listo_para_producir` | `enum('NO','SI') default 'NO'` | Estado por renglón. |
| `despachado` | `enum('SI','NO') default 'NO'` | Estado de surtido por renglón. |
| `fecha_despachado` | `datetime default '0000-00-00 00:00:00'` | Sello. |
| `id_usuario_despachado` | `int default 0` | Sello. |
| `idSucursalDespachado` | `int default 0` | Sello. |
| `comision`, `comisionOriginal` | `decimal` | Comisión; ver migración MOSTRADOR abajo. |
| `precioUnitarioOriginal`, `costoProducto`, `pesoKiloML` | numéricos | Precio/costo/peso por ML. |

Defaults del modelo PHP que no coinciden con la BD:

- `idRolloBase=0` en `include/model/base/model.base.pedidodetalle.inc.php:15`, BD `1`.
- `comisionOriginal='0'`, `precioUnitarioOriginal='0'`, `costoProducto='0'`, BD `NULL`.

### 2.3. `pedidodetallecolocacion`

DDL: `SQL/lamimaya_first.sql:2340`, índice único en `:4539-4541`.

| Columna | Tipo / default | Uso |
|---|---|---|
| `idPedidoDetalleColocacion` | `int AI PK` | Identificador. |
| `idPedidoDetalle` | `int default 0` | Renglón. |
| `idInventarioSucursal` | `int default 0` | Inventario por sucursal. |
| `idSucursal` | `int default 0` | Sucursal. |
| `cantidad` | `decimal(9,2) default 0` | Cantidad colocada. |
| `cantidadSurtida` | `decimal(9,2) default 0` | Cantidad surtida. |
| `cantidadEnVale` | `decimal(9,2) default 0` | camelCase, distinto de `pedidodetalle.partidaenvale`. |

Existe `UNIQUE KEY pdc_ipd_suc (idPedidoDetalle,idSucursal)`.

### 2.4. Movimientos y producción

| Tabla | DDL | Campos clave |
|---|---|---|
| `invzmov` | `SQL/lamimaya_first.sql:1124` | `documento`, `movimiento`, `salidaDespacho`, `isML`, `cantidad`, `idPedidoDetalle`, `idSucursal`. |
| `invzmovrollo` | `SQL/lamimaya_first.sql:1297` | `cantidad`, `piezas`, `isRPParaMoldura`, `descontarDePiezas`, `idRegistroProduccion`, `idPedidoDetalle`. |
| `registroproduccion` | `SQL/lamimaya_first.sql:2980` | `kilos`, `kilosMaquilados`, `totalml`, `factor`, `rendimiento`, `terminado`. |
| `registroproducciondetalle` | `SQL/lamimaya_first.sql:3070` | `tipo`, `partida`, `longitud`, `kgml`, `totalKg`, `totalReal`, `idSucursal`. |
| `producto` | `SQL/lamimaya_first.sql:2684` | `existencia`, `apartado`, `apartadoReal`. |
| `rollo` | `SQL/lamimaya_first.sql:3294` | `calibre`, `pies`, `existencia`, `apartado`. |

`invzmov.documento` incluye `PEDIDO`, `OC`, `NINGUNO`, `REGISTROPRODUCCION`, `TRANSFERENCIA`.

`invzmovrollo.documento` incluye `PEDIDO`, `OC`, `REMISION`, `NINGUNO`; **no** incluye `REGISTROPRODUCCION`.

### 2.5. Nombres que confunden

- `pedidodetalle.partidaenvale`: minúsculas. No existe `partidaEnVale`.
- `pedidodetallecolocacion.cantidadEnVale`: camelCase. En SQL aparece como alias `cantidadenvale` en `include/model/model.pedido.inc.php:1496,1502,1518`.
- `pedidodetalle.IdPedido`: mayúscula inicial; las consultas usan `idPedido` sin problema.
- `include/model/base/model.base.inventariosucursal.inc.php:16-25,157-168,188-194,234-243` declara/usa `compraAnual` y `compraPorcentaje`, columnas que **no existen** en BD/DDL. La ruta custom evita esos campos en `include/model/extend/model.inventariosucursal.inc.php:62-70`, usada por surtido en `despacharpedidosucursal.inc.php:568-582`.

---

## 3. Alta de pedido: `levantarPedido`

### 3.1. Punto de entrada

No hay `guardarPedido` ni `guardarCotizacion`. La función real es:

```php
include/controler/pedidonuevo.inc.php:2081 levantarPedido()
```

Registro xajax: `include/controler/pedidonuevo.inc.php:3132`.

Los stubs `levantarPedidoV2` y `lp` existen en `:2062-2072` y `:2075-2084`, pero no son el flujo real.

Frontend:

- `levantarPedido` en `html/js/system/pedidonuevo.js:2110`.
- Construcción de `listadoPedidoShort` en `:2363`.
- `push` de renglones en `:2379-2412`.
- `desarrolloI` no se envía; solo `desarrolloT` en `:2394`.
- Llamada xajax en `:2422-2461`.
- Protección anti doble clic comentada en `:2462-2466`.

Payload relevante enviado desde JS:

- `listadoPedidoShort`.
- Totales del pedido.
- Datos de entrega/sucursal.
- `selSucursalPreferencia`.
- Otros cargos.
- `this.getRangosString` se pasa **sin invocar** en `:2455`.
- `this.RDCubreCotizacion` se pasa en `:2459`; PHP lo recibe como `$RDAmparaCotizacion`.

### 3.2. Totales por renglón

En `html/js/system/pedidonuevo.js:4024-4035`:

| Caso | Fórmula |
|---|---|
| Moldura/maquila | `totalRenglon = cantidad * precioRenglon` |
| Otros renglones | `totalRenglon = cantidad * cantUnidadReal * precioRenglon` |

`subtotalPedido` se acumula con la misma fórmula y se redondea a 2 decimales por renglón.

### 3.3. Commit y respuesta

`levantarPedido`:

- Genera el `pedido` con estado inicial `CAPTURADO`, salvo casos especiales como cliente MDM `idcliente=137` que puede nacer `AUTORIZADO`.
- Inserta `pedidodetalle`.
- Puede insertar `pedidodetallecolocacion`.
- Responde en dos bloques:
  - Actualización/conversión: `include/controler/pedidonuevo.inc.php:3040-3052`.
  - Alta normal: `:3054-3075`.
- Commit / rollback / error final: `:3088-3131`.

### 3.4. Lo que NO hace `levantarPedido`

| Campo | Estado al guardar | Quién lo cambia después |
|---|---|---|
| `pedido.explotadook` | Default `NO` | Explosión (`SI`) o cancelación (`NO`). |
| `pedido.listo_para_producir` | Default `NO` | Explosión, surte stock o cancelación. |
| `pedidodetalle.listo_para_producir` | Default `NO` | Explosión, `surtestock.cron.php:385` o cancelación. |
| `producto.apartado` / `rollo.apartado` | No se modifica | Explosión mediante `addApartar()`. |

Validación de stock al capturar:

```php
// include/controler/pedidonuevo.inc.php:2317-2318
$existencia = $producto->getExistencia() - $producto->getApartadoReal();
```

El reintento sin stock (`levantarPedidoSinChecarStock`) confirma, cambia `app.selTipoPedido='D'` y llama a `levantarPedido()` 200 ms después:

```js
// html/js/system/pedidonuevo.js:4696-4697
app.selTipoPedido = "D";
setTimeout(function() { app.levantarPedido(); }, 200);
```

Eso significa que las banderas originales de la primera llamada se pierden.

---

## 4. Explosión de material

### 4.1. Entry points

| Archivo | Función / uso |
|---|---|
| `include/lib/explosion.inc.php:40` | `ExplosionHelper::procesarExplosionPedido(...)`. |
| `include/cron/explosion.cron.php:54,76,101` | Cron CLI; filtra `explotadook='NO'`, estados `AUTORIZADO`/`PRODUCCION`. |
| `html/api/colocarpedido.api.php:9-56` | `reintentarExplosion()`, reintento manual por API. |
| `html/views/runcronexplosion.view.php` | Código legacy duplicado. |

Firma:

```php
procesarExplosionPedido(
  $idPedidoProcesando,
  &$ctx,
  &$productosNegados = null,
  $debug = false,
  &$logLineas = null
)
```

Retorno documentado: `array('success' => bool, 'commit' => bool, 'msg' => string)`.

### 4.2. Contexto de pesos

`ExplosionHelper::crearContextoPesos()` en `include/lib/explosion.inc.php:9-34`:

- Carga todos los registros de `pesomt`.
- Construye `$pesosCalibresPies` por `calibre`:

```php
array(
  "calibre" => $item["calibre"],
  "2"   => $item["pies2"],
  "3"   => $item["pies3"],
  "348" => $item["pies348"],
  "376" => $item["pies376"],
  "4"   => $item["pies4"],
)
```

- IDs fijos del contexto:

```php
'idProductoMoldura'       => 9,
'idProductoMaquilaMoldura'=> 10,
'idProductoISOCOP'        => 439,
```

`crearContextoPesos()` crea el contexto; `procesarExplosionPedido()` lo recibe por referencia pero no lo modifica.

### 4.3. Renglones que procesa

`include/lib/explosion.inc.php:74-78`:

```sql
WHERE idPedido = <id> AND listo_para_producir = 'NO'
```

No hay `ORDER BY`, por lo que el orden de asignación de stock escaso depende de la BD.

Lee:

- `idPedidoDetalle`
- `renglon`
- `idProducto`
- `tipoPrecio`
- `partida`
- `cantidad`
- `cantidadReal`
- `totalExplotar`
- `totalExplotado`
- `listo_para_producir`

### 4.4. Fase 1: cálculo de lo que se debe explotar

Ubicación: `include/lib/explosion.inc.php:85-145`.

Variables comunes:

```php
$partida       = $det["partida"];       // :94
$cantidad      = $det["cantidad"];      // :95
$cantidadReal  = $det["cantidadReal"];  // :96
$calibre       = $rollo->getRolloCalibre(); // :98
$pies          = $rollo->getRolloPies();    // :99
$piesKey       = str_replace(".", "", $pies); // :100
```

| Caso | Condición | `totalExplotar` | `explotarUnidad` | `totalExplotado` | Ref |
|---|---|---:|---:|---:|---|
| PZA / ML con `idRollo=1` | `PZA || KG || (ML && idRollo==1)`, rama interna PZA/ML1 | `partida * cantidad` | `1` | — | `:106-113` |
| KG / rollo por kilo | Misma condición externa, pero no PZA/ML1 | `partida` | `1` | — | `:114-117` |
| Lámina metálica / general | No PZA, no KG y no `(ML && idRollo==1)` | `peso * cantidadReal * partida` si `peso>0` | `peso * cantidadReal` | — | `:120-136` |
| Moldura/maquila/439 | `idProducto` en `9`, `10`, `439` | `partida` | `1` | `partida` | `:139-143` |

Peso de lámina:

```php
// :124-126
if (isset($pesosCalibresPies[$calibreProducto]) &&
    isset($pesosCalibresPies[$calibreProducto][$piesProductosinpunto])) {
  $pesoAConsiderar = $pesosCalibresPies[$calibreProducto][$piesProductosinpunto];
}
```

Luego:

```php
// :128-135
$kilosRolloApartar   = $pesoAConsiderar * $cantidadReal * $partida;
$kilosRollosXUnidad  = $pesoAConsiderar * $cantidadReal;
setTotalExplotar($kilosRolloApartar);  // solo si > 0
setExplotarUnidad($kilosRollosXUnidad);
```

Alta vs explosión:

- En alta, `pedidonuevo6.inc.php:1878-1880` guarda `partida`, `cantidad`, `cantidadReal`.
- En alta, `pedidonuevo6.inc.php:1920-1924` puede guardar `explotarUnidad=kl/cantidad` y `totalExplotar=kl`.
- La fase 1 de explosión sobrescribe esos valores en las ramas que calcula.

### 4.5. Fase 2: apartados y `listo_para_producir`

Ubicación: `include/lib/explosion.inc.php:147-259`.

Antes del ciclo:

```php
$productosApartados["pieza" . $idProducto] = existencia - apartado;
$productosApartados["rollo" . $idRollo]    = rolloExistencia - rolloApartado;
```

`transaccionIniciar()` se llama en `:149`.

| Caso | Disponibilidad | Si alcanza | Si no alcanza | Ref |
|---|---|---|---|---|
| PZA / ML `idRollo=1` | `producto.existencia - producto.apartado` | `producto.apartado += total`; `listo='SI'`; `totalExplotado=total` | `doCommitPedido=false`; negado; `listo='NO'` | `:180-201` |
| KG / rollo por kilo | `rollo.existencia - rollo.apartado` | `rollo.apartado += total`; `listo='SI'`; `totalExplotado=total` | `doCommitPedido=false`; negado; `listo='NO'` | `:202-224` |
| Lámina / general | `rollo.existencia - rollo.apartado` | `rollo.apartado += total`; `listo='SI'`; `totalExplotado=total` | `doCommitPedido=false`; negado; `listo='NO'` | `:225-251` |
| Moldura/maquila/439 | No consulta stock | `listo='SI'`; `totalExplotado=total`; sin `addApartar()` | No aplica | `:252-256` |

`addApartar()` solo incrementa:

- Producto: `include/model/extend/model.producto.inc.php:123-126`.
- Rollo: `include/model/extend/model.rollo.inc.php:91-94`.

### 4.6. Cierre de explosión

Éxito (`include/lib/explosion.inc.php:261-271`):

```php
setExplotado("SI");
setListo_para_producir("SI");
setExplotadook("SI");
Guardar();
// Guardar de detalles diferidos
transaccionCommit();
return array("success"=>true, "commit"=>true, "msg"=>"Explosión completa");
```

Parcial (`:272-281`):

```php
// Guarda detalles diferidos
setExplotado("SI");
Guardar();
transaccionCommit();
return array("success"=>true, "commit"=>false, "msg"=>"Explosión parcial - falta material");
```

No hay `transaccionRollback()`. Los apartados ya incrementados se confirman incluso cuando falta material; `desApartar()` existe pero no se usa en este helper.

### 4.7. Riesgos de explosión

1. **Conversión de pies rota.** `str_replace(".", "", $piesProducto)` convierte `2.00` en `"200"`, pero las llaves del mapa son `"2"`, `"3"`, `"348"`, `"376"`, `"4"`. Solo funcionan `3.48` y `3.76`. El código legacy hacía primero `str_replace(".00","",...)`. Con el `isset()` actual, el error es silencioso y deja `totalExplotar` viejo o en `0`.
2. **Commit parcial.** No hay rollback; las reservas parciales quedan apartadas.
3. **Escrituras de fase 1 fuera de la transacción.** Los `Guardar()` de `:113`, `:117`, `:136`, `:143` ocurren antes de `transaccionIniciar()` en `:149`.
4. **`productosNegados` compartido entre pedidos.** El cron usa `$productosNegadosGlobal` (`explosion.cron.php:95,101`). Cuando un producto se marca negado, pedidos posteriores omiten la validación, no guardan el detalle y quedan en `listo='NO'`, por lo que el cron los reintenta indefinidamente.
5. **Clave de negado por producto, no por rollo.** Dos productos que comparten rollo se evalúan por separado; el segundo puede ser negado aunque el rollo ya esté apartado por el primero.
6. **Sin `ORDER BY`.** La asignación de stock escaso no es determinista.
7. **`439` recibe tratamiento de moldura** (`explosion.inc.php:32,64,102-104,172-174`) aunque no esté en la lista 9/10.
8. **Ramificación por unidad, no por tipo.** `ML` con `idRollo>1` y `M2` con `idRollo=1` caen en la rama general de kilos.
9. **Errores de `Guardar()` ignorados.** El helper devuelve `success=true` aunque fallan escrituras.
10. **Código duplicado legacy.** `runcronexplosion.view.php` y `autorizaautomatico*.cron.php` tienen variantes propias; cambiar `explosion.inc.php` no las afecta.

---

## 5. Surtido y despacho por sucursal

### 5.1. Carga de pedido y detalle

| Acción | JS | Controlador | Modelo |
|---|---|---|---|
| Cargar pedido | `despacharpedidosucursal.js:269-291` | `despacharpedidosucursal.inc.php:77-387` | `ModeloPedido::getPedidoParaSurtir()` en `model.pedido.inc.php:410-488`. |
| Cargar renglón | `despacharpedidosucursal.js:420-438` | `despacharpedidosucursal.inc.php:391-870` | `getPedidoDetalleSucursal()` en `model.pedido.inc.php:247-302`. |

`cargarPedido` obtiene el detalle con el valor defensivo:

```php
// include/controler/despacharpedidosucursal.inc.php:341
idrollo: ".((int)($row["proIdRollo"] ?? 0)).",
```

Esto evita que un `NULL` en `viewproductos` rompa el `eval` del JS.

### 5.2. Decisión INVENTARIO vs ROLLO

En `html/js/system/despacharpedidosucursal.js:167-198`:

```js
queSeSaca =
  proShortUnidad == "PZA" || detIdProducto == 9 ? "PIEZAS" : "KILOS";

deDondeSeSaca =
  proShortUnidad == "PZA" ||
  (proShortUnidad == "ML" && proIdRollo == 1) ||
  detIdProducto == 9 ||
  detIdProducto == 10
    ? "INVENTARIO"
    : "ROLLO";
```

Matriz resultante:

| Producto / caso | `deDondeSeSaca` | `queSeSaca` | Función principal |
|---|---|---|---|
| `9` Moldura | INVENTARIO | PIEZAS | Stock no rollo / scrap / lámina+scrap / RP moldura. |
| `10` Maquila | INVENTARIO | KILOS | `marcarMaquilaRealizada()`. |
| `4` Accesorio `PZA` | INVENTARIO | PIEZAS | `darSalidaAInventario()` o `...FromStockNoRollo()`. |
| `ML` con `idRollo=1` | INVENTARIO | KILOS | `darSalidaAInventarioFromStockNoRollo()`. |
| `5` Rollo por kilo / `KG` | ROLLO | KILOS | `darSalidaARollo()`. |
| Lámina fabricada en RP | ROLLO + RP | KILOS/ML | `registrarRPPedido()`. |

`totalPorDespachar` en `despacharpedidosucursal.js:199-210`:

```js
totalPorDespachar = Math.max(0, Math.round(parseFloat(colocaCantidad) * 100) / 100);
```

No resta `colocaCantidadSurtida`; por eso puede permitir sobre-surtido si la validación del servidor falla.

### 5.3. Funciones xajax de surtido

Todas en `include/controler/despacharpedidosucursal.inc.php`:

| Función | Definición | Registro |
|---|---:|---:|
| `cargarPedido` | 77 | 387 |
| `cargarPedidoDetalle` | 391 | 870 |
| `darSalidaAInventario` | 874 | 1060 |
| `cargarNoRollos` | 1064 | 1130 |
| `cargarStockNoRollos` | 1134 | 1200 |
| `cargarDatosRemisionRollo` | 1204 | 1254 |
| `cargarDatosStockRemisionRollo` | 1258 | 1334 |
| `darSalidaARollo` | 1338 | 1522 |
| `marcarComoDespachado` | 1526 | 1602 |
| `marcarMaquilaRealizada` | 1606 | 1684 |
| `darSalidaAInventarioFromStockNoRollo` | 1688 | 1894 |
| `darSalidaAInventarioFromStockNoRolloScrap` | 1900 | 2090 |
| `darSalidaAInventarioFromStockNoRolloLaminaYScrap` | 2094 | 2330 |
| `cargarRegistrosProduccion` | 2333 | 2419 |
| `cargarDetalleRegistroProduccion` | 2421 | 2534 |
| `registrarRPPedido` | 2536 | 2801 |

### 5.4. Movimientos y actualizaciones

#### `darSalidaAInventario`

`despacharpedidosucursal.inc.php:874-1060`.

Inserta `invzmov`:

```php
documento       = "PEDIDO"
referencia      = $idPedido
movimiento      = "SALIDA"
salidaDespacho  = "SI"
cantidad        = $cantidad
idPedidoDetalle = $idPedidoDetalle
idSucursal      = $idSucursal
```

Explicitamente:

```php
if ($totalExplotar - $explotadoReal <= 0) {
  setDespachadoSI();
  setDateAndUser("despachado");
}
```

No setea `idSucursalDespachado` directamente; depende del trigger.

Riesgo: hay `ob_get_clean()` en `:1050` sin `ob_start()` previo.

#### `darSalidaARollo`

`despacharpedidosucursal.inc.php:1338-1522`.

Inserta `invzmovrollo`:

```php
documento       = "PEDIDO"
movimiento      = "SALIDA"
salidaDespacho  = "SI"
cantidad        = $cantidad
idPedidoDetalle = $idPedidoDetalle
idSucursal      = $idSucursal
```

El bloque explícito que marcaba despachado está comentado en `:1424-1472`.

El trigger `invzmovrollo_AFTER_INSERT` actualiza `explotadoReal` y `pedidodetallecolocacion.cantidadSurtida += piezas`, pero este controlador no llama `setPiezas()`, por lo que `piezas` queda en `0`.

#### `darSalidaAInventarioFromStockNoRollo`

`despacharpedidosucursal.inc.php:1688-1894`.

Regla especial de cantidad en `:1750-1766`:

```php
if ($proIdTipoProducto == 1 && $proIdRollo == 1 && $proIdUnidad == 1) {
  $cantidad = $cantidad * $detCantidadReal;
}
```

Es el caso “lámina lisa en stock, medida en ML”: convierte ML a kilos usando `cantidadReal`.

Al completar (`totalExplotar - explotadoReal <= 0`) setea:

- `idSucursalDespachado`.
- `despachadoSI`.
- `dateAndUser("despachado")`.

#### `darSalidaAInventarioFromStockNoRolloScrap`

`despacharpedidosucursal.inc.php:1900-2090`.

Hardcode:

```php
$idProductoMoldura = 386; // :1906
```

Inserta `invzmov` SALIDA con `idProducto=386`, `observaciones="Surtido de Pedido Molduras (Scrap)"`.

La validación de existencia está comentada en `:1910-1938`.

Riesgo: la UI y el código operativo usan producto `9`; el trigger solo actualiza `pedidodetalle` cuando `pd.idProducto = NEW.idProducto`. Si el renglón es `9` y el movimiento es `386`, no se actualiza por trigger.

#### `darSalidaAInventarioFromStockNoRolloLaminaYScrap`

`despacharpedidosucursal.inc.php:2094-2330`.

Hardcode el mismo `386` en `:2100`. Crea dos movimientos:

1. Lámina lisa: `idProducto = molIdProductoLisa`, `cantidad = $cantidad`, observación `Láminas tomadas para desarrollar N Molduras`.
2. Moldura: `idProducto = 386`, `cantidad = $noMolduras`, observación `Surtido de Pedido Molduras (de Lámina)`.

Mismo riesgo de inconsistencia `9` vs `386`.

#### `marcarComoDespachado`

`despacharpedidosucursal.inc.php:1526-1602`.

Sin movimiento. Setea:

- `despachadoSI`.
- `idSucursalDespachado`.
- `dateAndUser("despachado")`.

Bug: recarga con `xajax_cargarPedidoDetalle($idPedidoDetalle, false)` en `:1580`; el segundo parámetro real es `idSucursal`, por lo que `false` se convierte en `0`.

#### `marcarMaquilaRealizada`

`despacharpedidosucursal.inc.php:1606-1684`.

Sin movimiento. Setea:

```php
setIdSucursalDespachado($idSucursal);              // :1634
setDespachadoSI();                                 // :1636
setExplotadoReal($pedidoDetalle->getTotalExplotado()); // :1638
setPartidaDespachada($pedidoDetalle->getTotalExplotado()); // :1640
setDateAndUser("despachado");                      // :1642
```

Mezcla kilos en `partidaDespachada`, una columna que en otros flujos representa piezas.

Mismo bug de recarga en `:1662`.

### 5.5. Registro de producción desde surtido

JS: `html/js/system/despacharpedidosucursal.js:730` y sig.

Cálculos:

| Caso | Fórmula |
|---|---|
| Moldura | `totalML = laminasFabricar * detCantidadReal`, `ml = detCantidad`. |
| No moldura | `totalML = laminasFabricar * proLongitud`, `ml = proLongitud`. |
| Kilos | `totalKG = totalML * pesoXMl`. |

Validación:

```js
if ((kilosMaquilados + totalKG) < kilos * 1.1) { ... }
```

Llamada en el branch moldura (`JS:797-809`) con 13 argumentos:

```js
xajax_registrarRPPedido(
  idRollo,
  rpIdRemisionRollo,
  rpIdRegistroProduccion,
  idPedidoDetalle,
  detIdProducto,
  laminasFabricar,
  ml,
  pesoXMl,
  totalKG,
  0,
  idSucursal,
  moldurasSurtir,
  app.isMoldura
);
```

Branch no moldura (`JS:847-858`) envía 12 argumentos: `app.isMoldura` cae en `$noMolduras` y `$isMoldura` queda con default `false`.

PHP: `despacharpedidosucursal.inc.php:2536`.

```php
registrarRPPedido(
  $idRollo,
  $idRemisionRollo,
  $idRegistroProduccion,
  $idPedidoDetalle,
  $idProducto,
  $piezas,
  $ml,
  $kgml,
  $totalkg,
  $idPedidoDetalleColocacion,
  $idSucursal,
  $noMolduras,
  $isMoldura = false
)
```

Hace:

- `totalkg <= 0` → error.
- Lock MySQL `GET_LOCK` vía `obtenerLockSurtidoRP()`.
- `SELECT ... FOR UPDATE` del renglón en `:2568`.
- Validación de duplicado reciente con `hayCapturaRPDuplicadaReciente()` en `:2587`.
- Validación de sobre-surtido:
  - Moldura: suma `invzmov.cantidad` para `idProducto=386` más `$noMolduras` contra `partida`.
  - No moldura: `partidaDespachada + piezas` contra `partida`.
- Inserta `registroproducciondetalle`.
- No moldura: `partidaDespachada += piezas` en `:2657`.
- Moldura: `mlDespachado += ml * piezas` en `:2659`.
- Siempre: `idSucursalDespachado = idSucursal` en `:2661`.
- Inserta `invzmovrollo`:
  - `cantidad = totalkg`.
  - `piezas = piezas`.
  - `movimiento = SALIDA`.
  - `salidaDespacho = SI`.
  - `isRPParaMoldura = SI` si moldura; si no, `descontarDePiezas = SI`.
- Moldura además inserta `invzmov` con `idProducto=9`, `cantidad=noMolduras`, observación `Surtido de Pedido Molduras (de Lámina)` en `:2716-2732`.
- Recarga el renglón y, si `partidaDespachada >= partida`, setea `despachadoSI` y sello en `:2749-2753`.

Helper anti duplicados: `include/lib/surtido_rp_duplicado.inc.php`.

- Lock: `rp_surtido_{idPedidoDetalle}`.
- `GET_LOCK(..., 10)`.
- Dedupe: últimos 20 segundos, mismo `idPedidoDetalle`, mismo `idRegistroProduccion`, usuario opcional, `partida` igual y `ABS(totalKg - totalkg) < 0.05`.
- Responde al front con `app.liberarSurtidoRP()`.

### 5.6. Otras firmas de `registrarRPPedido`

| Archivo | Parámetros | Comportamiento |
|---|---:|---|
| `despacharpedidosucursal.inc.php:2536` | 13 | Flujo completo de despacho. |
| `registroproduccionsucursal.inc.php:687` | 10 | Pantalla RP sucursal; coincide con `registroproduccionsucursal.js:481`. |
| `pedidoobra.inc.php:722` | 11 | Setea `mlDespachado`; `partidaDespachada` y despacho comentados. |
| `registroproduccion.inc.php:614` | 8 | Setea `partidaDespachada` y despacho al completar. |

Son funciones globales con el mismo nombre, registradas en xajax de pantallas distintas; no hay colisión detectada en runtime.

### 5.7. Validaciones visibles

Mensajes y controles frecuentes:

- `No se pudo obtener información del Producto.`
- `No se puede descontar de Inventario, no hay Existencia suficiente para realizarlo.`
- `No se pudo obtener el detalle del pedido.`
- `El total de kg del registro debe ser mayor a cero.`
- `Otro surtido está en proceso en este renglón. Intente de nuevo.`
- `Este surtido ya se registró hace un momento. No se guardó un duplicado.`
- `La cantidad a surtir supera lo pedido en este renglón. Pedido: ... Ya surtido: ... Intento: ...`
- `La Cantidad que desea Ingresar superará la Cantidad total del Rollo(+10%).`

---

## 6. Triggers que afectan el flujo

### 6.1. `invzmov_AFTER_INSERT`

DDL base: `SQL/lamimaya_first.sql:1147-1233`.

Con `movimiento='SALIDA'` e `idPedidoDetalle>0`:

- `pedidodetalle.explotadoReal += cantidad`.
- `pedidodetalle.partidaDespachada += cantidad`.
- Setea `fecha_despachado`, `id_usuario_despachado`, `idSucursalDespachado`.
- `pedidodetallecolocacion.cantidadSurtida += cantidad`.
- Descuenta `producto.existencia`, `inventariosucursal.existencia` y `invzstocknorollo.existencia`.
- Con `salidaDespacho='SI'` y `idProducto <> 9`, descuenta también `apartado` y `apartadoReal`.

Drift:

- DDL original divide `cantidad / cantidadReal` cuando `isML='SI'` (`lamimaya_first.sql:1191-1192`).
- BD viva usa `explotadoReal += NEW.cantidad` y `partidadespachada += NEW.cantidad` también para `isML='SI'`.
- Ese comportamiento coincide con `cambiar_386_394_a_9_10.sql:41-61`.

### 6.2. `invzmovrollo_AFTER_INSERT`

DDL: `SQL/lamimaya_first.sql:1324-1378`.

- ENTRADA: incrementa `rollo.existencia`; si `idRegistroProduccion>0`, incrementa `remisionrollo.existencia`.
- SALIDA: descuenta `remisionrollo.existencia`.
- Con `idPedidoDetalle>0` e `isRPParaMoldura='NO'`:
  - `descontarDePiezas='NO'`: `explotadoReal += cantidad`.
  - `descontarDePiezas='SI'`: `explotadoReal += piezas`.
  - Setea fecha/usuario/sucursal de despacho.
  - `pedidodetallecolocacion.cantidadSurtida += piezas`.
- `BEFORE_INSERT` normaliza `idSucursal=0` a `1` (`lamimaya_first.sql:1383-1385`).

### 6.3. `pedidodetalle_AFTER_UPDATE`

Fuentes:

- `SQL/lamimaya_first.sql:2093-2132`.
- `SqlObjects/pedidodetalle_AFTER_UPDATE.sql:1-74`.

Cuando cambia `partidaDespachada` **y `idPedido < 5867`**:

- Inserta en `valesalidadetalle`.
- Inserta `movsapartado`:
  - Aumentó → `DESAPARTADO`.
  - Disminuyó → `APARTADO`.

Cuando cambia `totalExplotado`:

- Aumentó → `APARTADO` con `cantidad = NEW.partida` y `kg = diferencia`.
- Disminuyó → `DESAPARTADO`.

Bugs:

- `SqlObjects/pedidodetalle_AFTER_UPDATE.sql:46` usa `kg` directamente en `VALUES(...)` en vez de `vKilosDespachados`.
- La diferencia calculada en `:43` es `NEW.totalExplotado - OLD.totalExplotado`, negativa en la rama de desapartado.
- El bloque que marcaría el pedido como terminado/notificado está comentado en `:49-73`.
- El bloque de `valesalidadetalle` está activo en el dump pero comentado en la BD viva.
- Pedidos `>= 5867` no generan esos vales/movimientos por trigger.

### 6.4. `pedidodetalle_BEFORE_INSERT`

DDL: `SQL/lamimaya_first.sql:2170`.

- Calcula comisión desde `rangocomisiones` con `comision1R1..3R4`.
- Setea `comision=2` para `idProducto=10`.
- Tiene lógica `idProducto <> 9` para moldura.
- **No** contempla `MOSTRADOR` ni `comision4R1..4`.

La migración `SQL/SQL_202611082219_comision_mostrador_tipo_comision.sql:5-18` agregó columnas y el valor `MOSTRADOR` a `usuario.rangoComisiones`, pero el trigger NO se actualizó. La lógica MOSTRADOR quedó solo en PHP: `include/controler/pedidonuevo.inc.php:1007-1013`.

### 6.5. `pedido_AFTER_UPDATE`

DDL: `SQL/lamimaya_first.sql:1853`.

- Si `colocado` pasa de `SI` a `NO`, borra:
  - `pedidodetallecolocacion`.
  - `valesalidadetalle`, `valesalida`.
  - `valesalidapromotordetalle`, `valesalidapromotor`.
- Actualiza `cliente.usado` y `usuario.usado` cuando cambian `saldo`/`saldopromotor`.
- Notificaciones de autorización están comentadas.
- No escribe `explotadook`, `listo_para_producir` ni `apartado`.

### 6.6. Otros triggers

| Trigger | Efecto |
|---|---|
| `pedidodetallecolocacion_AFTER_INSERT` | Suma `cantidad` a `inventariosucursal.apartado`. |
| `pedidodetallecolocacion_AFTER_DELETE` | Resta `cantidad` de `inventariosucursal.apartado`. |
| `registroproduccion_AFTER_UPDATE` | Recalcula `registroproducciondetalle.totalReal`, marca `remisionrollo.estado='TERMINADO'`, inserta `invzmovrollo` por faltantes. |
| `valesalidapromotordetalle_AFTER_INSERT/DELETE` | Único lugar que modifica `pedidodetalle.partidaenvale`. |
| `rollo_BEFORE_UPDATE` | En BD viva regenera `descauto` y reacciona a `preciokg1..4`; esa definición no está completa en el repo. |

### 6.7. Motores y atomicidad

InnoDB:

- `pedido`, `pedidodetalle`, `producto`, `invzmov`, `invzmovrollo`, `remisionrollo`, `rollo`.

MyISAM:

- `pedidodetallecolocacion`, `pesomt`, `inventariosucursal`, `registroproduccion`, `registroproducciondetalle`.

Por lo tanto, las transacciones no cubren todas las tablas tocadas por el flujo.

---

## 7. Flujo resumido por tipo de producto

### 7.1. Lámina metálica (`idTipoProducto=1`, `idRollo>1`)

1. Alta guarda `partida`, `cantidad`, `cantidadReal`; puede traer `kl`.
2. Explosión busca peso en `pesomt` por calibre y pies.
3. `totalExplotar = peso * cantidadReal * partida`.
4. `explotarUnidad = peso * cantidadReal`.
5. Apartado se descuenta de `rollo.apartado`.
6. Surtido:
   - Desde rollo real: `darSalidaARollo()`.
   - Desde stock (`idRollo=1`): `darSalidaAInventarioFromStockNoRollo()`, con conversión `cantidad * cantidadReal` cuando aplica.
   - Si se fabrica: `registrarRPPedido()` desde RP.
7. Triggers actualizan `explotadoReal`, `cantidadSurtida` y existencias.

### 7.2. Accesorio (`idTipoProducto=4`, `PZA`)

1. Explosión: `totalExplotar = partida * cantidad`, `explotarUnidad=1`.
2. Apartado se descuenta de `producto.apartado`.
3. Surtido: `INVENTARIO` + `PIEZAS`.
4. `invzmov` SALIDA con `cantidad`.
5. Trigger suma `explotadoReal`, `partidaDespachada` y `cantidadSurtida`.

### 7.3. Rollo por kilo (`idTipoProducto=5`, `KG`)

1. Explosión: `totalExplotar = partida`, `explotarUnidad=1`.
2. Apartado se descuenta de `rollo.apartado`.
3. Surtido: `ROLLO` + `KILOS`.
4. `invzmovrollo` SALIDA con `cantidad`.
5. Trigger descuenta `rollo.existencia`/`remisionrollo.existencia` y suma `explotadoReal`.

### 7.4. Moldura (`idProducto=9`)

1. Explosión: `totalExplotar=partida`, `totalExplotado=partida`, `explotarUnidad=1`; sin apartado de inventario.
2. Surtido: `INVENTARIO` + `PIEZAS`.
3. Puede venir de:
   - Stock de moldura terminada.
   - Scrap.
   - Lámina desarrollada a moldura.
   - Registro de producción.
4. RP moldura suma `mlDespachado += ml * piezas` e inserta `invzmov` con `idProducto=9`.
5. Las rutas legacy de scrap usan `idProducto=386`, lo cual puede romper el trigger por diferencia de ID.

### 7.5. Maquila (`idProducto=10`)

1. Explosión mismo tratamiento que moldura.
2. UI: `INVENTARIO` + `KILOS`.
3. `marcarMaquilaRealizada()` no genera movimiento.
4. Setea `explotadoReal` y `partidaDespachada` con `totalExplotado`, y marca despachado.

---

## 8. Riesgos y recomendaciones

### Prioridad alta

1. Corregir la conversión de pies en `explosion.inc.php:100`: usar `str_replace('.00','', ...)` y luego `str_replace('.','', ...)`, o normalizar decimal con `rtrim(rtrim($pies,'0'),'.')`.
2. Reemplazar los hardcodeos `386` en `darSalidaAInventarioFromStockNoRolloScrap` y `...LaminaYScrap` por `9` o por el ID configurado/contexto.
3. Corregir la firma del branch no moldura en `despacharpedidosucursal.js:847-858`: enviar un placeholder para `$noMolduras` y pasar `app.isMoldura` como último argumento.
4. Corregir `xajax_cargarPedidoDetalle($idPedidoDetalle, false)` en `despacharpedidosucursal.inc.php:1580,1662` para pasar el `idSucursal` real.
5. Revisar la semántica del commit parcial de explosión: si se conserva, documentar que los apartados quedan; si no, llamar `desApartar()` o rollback real.
6. Evitar el estado `productosNegados` compartido entre pedidos (`explosion.cron.php:95,101`) o incluir el `idPedido` en la clave.

### Prioridad media

7. Agregar `ORDER BY renglon, idPedidoDetalle` a la consulta de renglones de explosión para hacer determinista la asignación de stock.
8. Hacer `darSalidaARollo()` setear `piezas`, o ajustar el trigger para usar `cantidad` cuando `piezas=0`; hoy `cantidadSurtida` queda en `0`.
9. Revisar `marcarMaquilaRealizada()`: separar kilos de piezas en vez de guardar kilos en `partidaDespachada`.
10. Revisar `totalPorDespachar` para usar el remanente real (`colocaCantidad - colocaCantidadSurtida`) o reforzar la validación servidor.
11. Actualizar `pedidodetalle_BEFORE_INSERT` en BD para soportar `MOSTRADOR` y `comision4R1..4`, o documentar que la comisión siempre se calcula en PHP.
12. Corregir el bug de `kg` en `SqlObjects/pedidodetalle_AFTER_UPDATE.sql:46` y la inversión de signo en `:43`.
13. Quitar o implementar los campos fantasma `compraAnual`/`compraPorcentaje` en `model.base.inventariosucursal.inc.php`.

### Prioridad baja / deuda

14. Unificar las cuatro versiones de `registrarRPPedido` o documentarlas como pantallas independientes.
15. Eliminar o marcar como legacy los duplicados `runcronexplosion.view.php`, `autorizaautomatico*.cron.php`, `zdespacharpedido.inc.php`, `pedidonuevo2/3/4...`.
16. Añadir el DDL faltante de `producto.descauto`, `rollo.descauto` y el trigger `rollo_BEFORE_UPDATE` completo al repositorio.
17. Documentar que `partidaenvale` no se actualiza en surtido; solo lo tocan los triggers de `valesalidapromotordetalle`.
18. Verificar en producción que `viewproductos`/`viewrollos` no tengan prefijo `mayamaria`, ya que el bug del pedido 204 era exactamente ese.

---

## 9. Verificación rápida

### 9.1. IDs de producto y vistas

```sh
docker exec lamimaya-db-1 mysql -uroot -pmayaroot123 mayamaria2 -e \
  "SELECT idProducto, proNombre FROM producto WHERE idProducto IN (9,10,386,394,439);"

docker exec lamimaya-db-1 mysql -uroot -pmayaroot123 mayamaria2 -e \
  "SELECT TABLE_NAME, VIEW_DEFINITION FROM information_schema.VIEWS \
   WHERE TABLE_SCHEMA='mayamaria2' AND TABLE_NAME IN ('viewproductos','viewrollos')\G"
```

### 9.2. Detalle de un pedido

```sh
docker exec lamimaya-db-1 mysql -uroot -pmayaroot123 mayamaria2 -e \
  "SELECT idPedidoDetalle, idProducto, partida, cantidad, cantidadReal, \
          totalExplotar, totalExplotado, explotadoReal, partidaDespachada, \
          mlDespachado, listo_para_producir, despachado \
   FROM pedidodetalle WHERE idPedido = 204;"
```

### 9.3. Triggers

```sh
docker exec lamimaya-db-1 mysql -uroot -pmayaroot123 mayamaria2 -e \
  "SELECT TRIGGER_NAME FROM information_schema.TRIGGERS WHERE TRIGGER_SCHEMA='mayamaria2';"

docker exec lamimaya-db-1 mysql -uroot -pmayaroot123 mayamaria2 -e \
  "SHOW CREATE TRIGGER pedidodetalle_AFTER_UPDATE\G"
```

---

## 10. Referencias rápidas

| Tema | Archivo |
|---|---|
| Alta de pedido | `include/controler/pedidonuevo.inc.php`, `html/js/system/pedidonuevo.js`. |
| Explosión | `include/lib/explosion.inc.php`, `include/cron/explosion.cron.php`, `html/api/colocarpedido.api.php`. |
| Surtido | `include/controler/despacharpedidosucursal.inc.php`, `html/js/system/despacharpedidosucursal.js`, `html/views/despacharpedidosucursal.view.php`. |
| RP sucursal | `include/controler/registroproduccionsucursal.inc.php`, `html/js/system/registroproduccionsucursal.js`. |
| Anti duplicados RP | `include/lib/surtido_rp_duplicado.inc.php`. |
| Modelos | `include/model/extend/model.pedido.inc.php`, `include/model/base/model.base.pedidodetalle.inc.php`, `include/model/base/model.base.invzmov.inc.php`, `include/model/base/model.base.invzmovrollo.inc.php`. |
| DDL | `SQL/lamimaya_first.sql`. |
| Migraciones | `SQL/SQL_202611082219_comision_mostrador_tipo_comision.sql`, `SQL/SQL_202611091200_fix_views_schema_prefix.sql`, `cambiar_386_394_a_9_10.sql`. |
| Triggers fuera de dump | `SqlObjects/pedidodetalle_AFTER_UPDATE.sql`. |
| Flujo de estados | `docs/PEDIDO_FLUJO_ESTADOS.md`. |
