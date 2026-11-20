-- 2026-11-08 22:19 — Comisiones: tipo MOSTRADOR + tipo de comisión (compartida/no promotor)
-- Aplicar en dev/prod según corresponda (dev: mayamaria, prod: oubdllnt_appmaya).

-- 1) Configuración: rangos de comisión MOSTRADOR (comision4R1..comision4R4)
ALTER TABLE configuracion
  ADD COLUMN comision4R1 double DEFAULT 0,
  ADD COLUMN comision4R2 double DEFAULT 0,
  ADD COLUMN comision4R3 double DEFAULT 0,
  ADD COLUMN comision4R4 double DEFAULT 0;

-- 2) Usuario: permitir rangoComisiones = MOSTRADOR
ALTER TABLE usuario
  MODIFY COLUMN rangoComisiones enum('ALTO','MEDIO','BAJO','MOSTRADOR') DEFAULT 'BAJO';

-- 3) Configuración: tipo de comisión (compartida / % para no promotor)
ALTER TABLE configuracion
  ADD COLUMN compartirComision enum('SI','NO') NOT NULL DEFAULT 'NO',
  ADD COLUMN comisionParaNoPromotor decimal(9,2) NOT NULL DEFAULT 0.00;
