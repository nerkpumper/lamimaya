SET @dbName := DATABASE();
SET @sqlAddPiezas := IF((
    SELECT COUNT(*)
      FROM information_schema.COLUMNS
     WHERE TABLE_SCHEMA = @dbName
       AND TABLE_NAME = 'invzmov'
       AND COLUMN_NAME = 'piezas'
) = 0,
'ALTER TABLE invzmov ADD COLUMN piezas decimal(9,2) NULL DEFAULT NULL AFTER isML',
'SELECT 1'
);
PREPARE stmtAddPiezas FROM @sqlAddPiezas;
EXECUTE stmtAddPiezas;
DEALLOCATE PREPARE stmtAddPiezas;

DELIMITER $$

DROP TRIGGER IF EXISTS invzmov_AFTER_INSERT$$

CREATE DEFINER=`root`@`%` TRIGGER invzmov_AFTER_INSERT AFTER INSERT ON invzmov
FOR EACH ROW
BEGIN
    DECLARE vidInvzStockNoRollo INTEGER;
    DECLARE vPiezasSurtido DECIMAL(9,2);

    SET vidInvzStockNoRollo = 0;

    SELECT IFNULL(idInvzStockNoRollo, 0) INTO vidInvzStockNoRollo
      FROM invzstocknorollo
     WHERE idProducto = NEW.idProducto
       AND idRemisionRollo = 0;

    IF NEW.isML = 'SI' AND NEW.piezas IS NOT NULL THEN
        SET vPiezasSurtido = NEW.piezas;
    ELSE
        SET vPiezasSurtido = NEW.cantidad;
    END IF;

    IF NEW.movimiento = 'ENTRADA' THEN
        UPDATE producto
           SET existencia = existencia + NEW.cantidad
         WHERE idProducto = NEW.idProducto;

        UPDATE inventariosucursal
           SET existencia = existencia + NEW.cantidad
         WHERE idproducto = NEW.idProducto
           AND idSucursal = NEW.idSucursal;

        IF vidInvzStockNoRollo > 0 THEN
            UPDATE invzstocknorollo
               SET existencia = existencia + NEW.cantidad
             WHERE idInvzStockNoRollo = vidInvzStockNoRollo;
        ELSE
            INSERT INTO invzstocknorollo (idRemisionRollo, idProducto, existencia)
            VALUES (NEW.idRemisionRollo, NEW.idProducto, NEW.cantidad);
        END IF;
    ELSE
        IF NEW.idPedidoDetalle > 0 THEN
            IF NEW.isML = 'NO' THEN
                UPDATE pedidodetalle
                   SET explotadoReal = explotadoReal + NEW.cantidad,
                       partidadespachada = partidadespachada + NEW.cantidad,
                       fecha_despachado = NEW.fecha_movimiento,
                       id_usuario_despachado = NEW.id_usuario_movimiento,
                       idSucursalDespachado = NEW.idSucursal
                 WHERE idPedidoDetalle = NEW.idPedidoDetalle
                   AND idProducto = NEW.idProducto;

                UPDATE pedidodetallecolocacion
                   SET cantidadSurtida = cantidadSurtida + vPiezasSurtido
                 WHERE idPedidoDetalle = NEW.idPedidoDetalle
                   AND idSucursal = NEW.idSucursal;
            ELSE
                UPDATE pedidodetalle
                   SET explotadoReal = explotadoReal + NEW.cantidad,
                       partidadespachada = partidadespachada + NEW.cantidad,
                       fecha_despachado = NEW.fecha_movimiento,
                       id_usuario_despachado = NEW.id_usuario_movimiento,
                       idSucursalDespachado = NEW.idSucursal
                 WHERE idPedidoDetalle = NEW.idPedidoDetalle
                   AND idProducto = NEW.idProducto;

                UPDATE pedidodetallecolocacion
                   SET cantidadSurtida = cantidadSurtida + vPiezasSurtido
                 WHERE idPedidoDetalle = NEW.idPedidoDetalle
                   AND idSucursal = NEW.idSucursal;
            END IF;
        END IF;

        IF NEW.salidaDespacho = 'NO' THEN
            UPDATE producto
               SET existencia = existencia - NEW.cantidad
             WHERE idProducto = NEW.idProducto;

            UPDATE inventariosucursal
               SET existencia = existencia - NEW.cantidad
             WHERE idproducto = NEW.idProducto
               AND idSucursal = NEW.idSucursal;
        ELSE
            IF NEW.idProducto <> 9 THEN
                UPDATE producto
                   SET existencia = existencia - NEW.cantidad,
                       apartado = apartado - NEW.cantidad,
                       apartadoReal = apartadoReal - NEW.cantidad
                 WHERE idProducto = NEW.idProducto;

                UPDATE inventariosucursal
                   SET existencia = existencia - NEW.cantidad,
                       apartado = apartado - NEW.cantidad
                 WHERE idproducto = NEW.idProducto
                   AND idSucursal = NEW.idSucursal;
            END IF;
        END IF;

        IF vidInvzStockNoRollo > 0 THEN
            UPDATE invzstocknorollo
               SET existencia = existencia - NEW.cantidad
             WHERE idInvzStockNoRollo = vidInvzStockNoRollo;
        ELSE
            INSERT INTO invzstocknorollo (idRemisionRollo, idProducto, existencia)
            VALUES (NEW.idRemisionRollo, NEW.idProducto, NEW.cantidad * -1);
        END IF;
    END IF;
END$$

DELIMITER ;

UPDATE invzmov
   SET piezas = 4.00
 WHERE idInvzmov = 252
   AND piezas IS NULL;

UPDATE pedidodetallecolocacion
   SET cantidadSurtida = 4.00
 WHERE idPedidoDetalle = 318
   AND idSucursal = 1
   AND cantidadSurtida = 24.40;

SELECT i.idInvzmov,
       i.idPedidoDetalle,
       i.idProducto,
       i.cantidad,
       i.piezas,
       i.isML,
       pdc.cantidad AS colocaCantidad,
       pdc.cantidadSurtida
  FROM invzmov i
  JOIN pedidodetallecolocacion pdc
    ON pdc.idPedidoDetalle = i.idPedidoDetalle
   AND pdc.idSucursal = i.idSucursal
 WHERE i.idPedidoDetalle = 318
 ORDER BY i.idInvzmov;
