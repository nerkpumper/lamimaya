-- Agrega el 4o tipo de comisión "MOSTRADOR" (4 rangos) a configuración
-- y habilita el valor MOSTRADOR en el rango de comisiones de usuario.
-- Aplicar en dev/prod según corresponda (dev: mayamaria, prod: oubdllnt_appmaya).

-- Configuración: rangos de comisión MOSTRADOR (comision4R1..comision4R4)
ALTER TABLE configuracion
  ADD COLUMN comision4R1 double DEFAULT 0,
  ADD COLUMN comision4R2 double DEFAULT 0,
  ADD COLUMN comision4R3 double DEFAULT 0,
  ADD COLUMN comision4R4 double DEFAULT 0;

-- Usuario: permitir rangoComisiones = MOSTRADOR
ALTER TABLE usuario
  MODIFY COLUMN rangoComisiones enum('ALTO','MEDIO','BAJO','MOSTRADOR') DEFAULT 'BAJO';
