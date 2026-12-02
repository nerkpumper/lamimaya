var CalculadoraCubiertaCore = (function () {
	var PRODUCTOS = {
		'SSR': {
			nombre: 'SSR-PLUS',
			anchoUtil: 0.46,
			anchoTraslucida: 0.92,
			filasTraslucidaPorLinea: 2,
			stockTraslucida: 10,
			traslapeTraslucida: 0.3,
			ajusteTraslucida: 'SSR',
			calculaClips: true,
			factorPijasTraslucida: { dos: 3.1, uno: 3.1, usaM2: true },
			factorSellador: 0.01
		},
		'KR18-AS': {
			nombre: 'KR-18 (traslucida angosta)',
			anchoUtil: 0.46,
			anchoTraslucida: 0.46,
			filasTraslucidaPorLinea: 1,
			stockTraslucida: 9,
			traslapeTraslucida: 0.3,
			ajusteTraslucida: 'LINEA',
			calculaClips: true,
			factorPijasTraslucida: { dos: 2.1, uno: 2.1, usaM2: true },
			factorSellador: 0.01
		},
		'KR18-DA': {
			nombre: 'KR-18 (traslucida ancha)',
			anchoUtil: 0.46,
			anchoTraslucida: 0.46,
			filasTraslucidaPorLinea: 1,
			stockTraslucida: 9,
			traslapeTraslucida: 0.3,
			ajusteTraslucida: 'METRO_DA',
			calculaClips: true,
			factorPijasTraslucida: { dos: 2.1, uno: 2.1, usaM2: false },
			factorSellador: 0.01
		},
		'R101': {
			nombre: 'R-101 / RN-100',
			anchoUtil: 1.0,
			anchoTraslucida: 1.0,
			filasTraslucidaPorLinea: 1,
			stockTraslucida: 9,
			stockTraslucidaUnAgua: 10,
			traslapeTraslucida: 0.3,
			ajusteTraslucida: 'METRO',
			calculaClips: false,
			factorPijasTraslucida: { dos: 3.1, uno: 2.1, usaM2: false },
			factorSellador: 0.01
		},
		'Panel': {
			nombre: 'Panel de cubierta',
			anchoUtil: 1.0,
			anchoTraslucida: 1.0,
			filasTraslucidaPorLinea: 1,
			stockMetal: 12.2,
			traslapeMetal: 0.2,
			stockTraslucida: 6,
			stockTraslucidaUnAgua: 10,
			traslapeTraslucida: 0.3,
			ajusteTraslucida: 'METRO',
			calculaClips: true,
			separacionClips: 2.0,
			factorPijasClip: 1.1,
			factorPijasTraslucida: { dos: 3.1, uno: 2.1, usaM2: false },
			factorSellador: 0.015
		}
	};

	function roundUp(n) {
		if (!isFinite(n) || n <= 0) {
			return 0;
		}
		return Math.ceil(n - 1e-9);
	}

	function roundExcel(n) {
		if (!isFinite(n)) {
			return 0;
		}
		return Math.round(n);
	}

	function roundUpDec(n, decimals) {
		if (!isFinite(n) || n <= 0) {
			return 0;
		}
		var f = Math.pow(10, decimals || 0);
		return Math.ceil(n * f - 1e-9) / f;
	}

	function num(v) {
		var n = parseFloat(v);
		return isFinite(n) ? n : 0;
	}

	function normalizarFactorSeguridad(v) {
		var f = parseFloat(v);
		if (!isFinite(f) || f < 1) {
			return 1.02;
		}
		if (f > 1.2) {
			return 1.2;
		}
		return f;
	}

	function int(v) {
		var n = parseInt(v, 10);
		return isFinite(n) ? n : 0;
	}

	function largoEnRampa(horizontal, pendientePct) {
		if (pendientePct <= 0) {
			return horizontal;
		}
		var ratio = pendientePct / 100;
		return horizontal * Math.sqrt(1 + ratio * ratio);
	}

	var STOCK_TRASLUCIDA_OPCIONES = [4, 5, 6.1, 7.32, 8, 9, 10];

	function stockTraslucidaProducto(cfg, dosAguas) {
		if (!dosAguas && cfg.stockTraslucidaUnAgua) {
			return cfg.stockTraslucidaUnAgua;
		}
		return cfg.stockTraslucida;
	}

	function esStockTraslucidaValido(v) {
		var n = roundLen(v);
		var i;
		for (i = 0; i < STOCK_TRASLUCIDA_OPCIONES.length; i++) {
			if (Math.abs(n - STOCK_TRASLUCIDA_OPCIONES[i]) < 0.001) {
				return true;
			}
		}
		return false;
	}

	function resolverStockTraslucida(solicitado, cfg, dosAguas) {
		var stockTras = roundLen(solicitado);
		if (esStockTraslucidaValido(stockTras)) {
			return stockTras;
		}
		var stockTrasDefault = stockTraslucidaProducto(cfg, dosAguas);
		if (esStockTraslucidaValido(stockTrasDefault)) {
			return roundLen(stockTrasDefault);
		}
		return 10;
	}

	function factorClipsExcel(separacion) {
		var sep = parseFloat(separacion) || 1.5;
		if (sep >= 2.0) {
			return 1.7;
		}
		if (sep >= 1.5) {
			return 1.7;
		}
		if (sep >= 1.4) {
			return 1.8;
		}
		if (sep >= 1.3) {
			return 1.9;
		}
		return 2.0;
	}

	function calcularFilasMetalAla(cfg, profundidad, lineas) {
		var filasTotal = roundUp(profundidad / cfg.anchoUtil);
		var filasMetal;
		var descuentoTras = lineas * (cfg.filasTraslucidaPorLinea || 1);

		if (cfg.ajusteTraslucida === 'SSR') {
			filasMetal = filasTotal - descuentoTras;
		} else if (cfg.ajusteTraslucida === 'LINEA') {
			filasMetal = filasTotal - lineas;
		} else if (cfg.ajusteTraslucida === 'METRO_DA') {
			filasMetal = roundUp((profundidad - lineas) / cfg.anchoUtil);
		} else if (cfg.ajusteTraslucida === 'METRO') {
			filasMetal = roundUp(profundidad - lineas);
		} else {
			filasMetal = filasTotal - lineas;
		}

		return {
			filasTotal: filasTotal,
			filasMetal: Math.max(0, filasMetal),
			descuentoTras: descuentoTras
		};
	}

	function calcularTraslucida(dosAguas, largo, lineas, stock, traslape, factorSeg) {
		var largoUtil = stock - traslape;
		var largoHoriz = dosAguas ? largo / 2 : largo;
		var lineasTotal = dosAguas ? lineas * 2 : lineas;
		var piezas;

		if (stock === 10 && traslape === 0) {
			piezas = roundUp((lineasTotal * (largoHoriz / stock)) * factorSeg);
		} else {
			piezas = roundUp(((largoHoriz / largoUtil) * lineasTotal) * factorSeg);
		}

		return {
			piezas: piezas,
			ml: piezas * stock
		};
	}

	function calcularClipsFisicos(cfg, dosAguas, largo, separacion, filasMetalTotal, piezasTotal) {
		if (!cfg.calculaClips) {
			return null;
		}

		var sep = cfg.separacionClips || parseFloat(separacion) || 1.5;
		var largoHoriz = dosAguas ? largo / 2 : largo;
		var filasLargueros = roundUp(largoHoriz / sep) + 1;

		if (cfg.nombre.indexOf('Panel') >= 0) {
			return filasLargueros * piezasTotal * 2;
		}

		return filasLargueros * filasMetalTotal * 2;
	}

	function calcularClipsArea(area, separacion) {
		return roundUp(area * factorClipsExcel(separacion));
	}

	function calcularPijasClips(cfg, clips) {
		if (clips === null) {
			return null;
		}
		var factor = cfg.factorPijasClip || 2.1;
		return roundUp(clips * factor);
	}

	function calcularSujetadores(dosAguas, largo, lineas, separacion) {
		var sep = separacion || 1.5;
		var largoHoriz = dosAguas ? largo / 2 : largo;
		var lineasTotal = dosAguas ? lineas * 2 : lineas;
		return (roundUp((largoHoriz / sep) / 2) + 1) * lineasTotal;
	}

	function pijasDirectasTraslucida(cfg, dosAguas, m2Traslucida, mlTraslucida) {
		var factores = cfg.factorPijasTraslucida;
		var factor = dosAguas ? factores.dos : factores.uno;
		var base = factores.usaM2 ? m2Traslucida : mlTraslucida;
		return roundUp(base * factor);
	}

	function m2LaminaMetal(tipo, cfg, mlLamina) {
		if (tipo === 'R101') {
			return mlLamina;
		}
		return mlLamina * cfg.anchoUtil;
	}

	function calcularLaminasPorLineaLongitudinal(D, L, T) {
		var alertas = [];
		var d = num(D);
		var l = num(L);
		var t = num(T);

		if (d <= 0) {
			alertas.push('La longitud requerida de la linea (D) debe ser mayor a cero.');
		}
		if (l <= 0) {
			alertas.push('El largo de lamina (L) debe ser mayor a cero.');
		}
		if (t < 0) {
			alertas.push('El traslape longitudinal (T) no puede ser negativo.');
		}
		if (t >= l) {
			alertas.push('El traslape (T) debe ser menor que el largo de lamina (L).');
		}

		if (alertas.length > 0) {
			return {
				valido: false,
				alertas: alertas,
				N: 0,
				D: d,
				L: l,
				T: t
			};
		}

		var n;
		if (t === 0) {
			n = roundUp(d / l);
		} else {
			n = roundUp((d - t) / (l - t));
		}

		var numTraslapes = Math.max(0, n - 1);
		var traslapeTotal = numTraslapes * t;
		var cobertura = n * l - traslapeTotal;
		var sobrante = cobertura - d;

		if (cobertura + 1e-9 < d) {
			alertas.push('La cobertura calculada no alcanza la longitud requerida.');
		}

		return {
			valido: alertas.length === 0,
			alertas: alertas,
			N: n,
			D: d,
			L: l,
			T: t,
			numTraslapes: numTraslapes,
			traslapeTotal: traslapeTotal,
			cobertura: cobertura,
			sobrante: sobrante
		};
	}

	function desgloseLineaLongitudinal(etiqueta, linea) {
		var pasos = [];
		if (!linea || !linea.valido) {
			return pasos;
		}
		pasos.push(etiqueta + ': N = redondeo((' + linea.D.toFixed(2) + ' - ' + linea.T + ') / (' + linea.L + ' - ' + linea.T + ')) = ' + linea.N + ' pzs por linea');
		pasos.push('Cobertura = ' + linea.N + ' x ' + linea.L + ' - ' + linea.numTraslapes + ' x ' + linea.T + ' = ' + linea.cobertura.toFixed(2) + ' m (sobrante ' + linea.sobrante.toFixed(2) + ' m)');
		return pasos;
	}

	function calcularTraslucidaConTraslape(dosAguas, largo, lineas, stock, traslape, factorSeg) {
		var largoHoriz = dosAguas ? largo / 2 : largo;
		var D = largoHoriz * factorSeg;
		var lineasTotal = dosAguas ? lineas * 2 : lineas;
		var linea = calcularLaminasPorLineaLongitudinal(D, stock, traslape);
		var piezas = lineasTotal > 0 && linea.valido ? linea.N * lineasTotal : 0;

		return {
			linea: linea,
			piezas: piezas,
			piezas_por_linea: linea.valido ? linea.N : 0,
			lineas_total: lineasTotal,
			ml: piezas * stock,
			D: D
		};
	}

	function validar(params, cfg, filasMetalAla, lineas, profundidad) {
		var alertas = [];

		if (profundidad <= 0 || num(params.largo) <= 0) {
			alertas.push('Ingresa largo y profundidad del techo mayores a cero.');
		}

		if (cfg.ajusteTraslucida === 'SSR' && lineas * cfg.filasTraslucidaPorLinea > roundUp(profundidad / cfg.anchoUtil)) {
			alertas.push('Las lineas de traslucida superan el ancho disponible del lado.');
		} else if (cfg.ajusteTraslucida === 'LINEA' && lineas > roundUp(profundidad / cfg.anchoUtil)) {
			alertas.push('Las lineas de traslucida superan las filas disponibles del lado.');
		} else if (cfg.ajusteTraslucida === 'METRO_DA' && lineas >= profundidad) {
			alertas.push('Las traslucidas ocupan toda la profundidad del lado.');
		} else if (cfg.ajusteTraslucida === 'METRO' && lineas >= profundidad) {
			alertas.push('Las traslucidas ocupan toda la profundidad del lado.');
		}

		if (filasMetalAla <= 0 && lineas > 0) {
			alertas.push('No quedan filas metalicas despues de colocar traslucidas.');
		}

		return alertas;
	}

	function calcularV2(params) {
		var tipo = params.tipo_producto;
		var cfg = PRODUCTOS[tipo];
		if (!cfg) {
			return null;
		}

		var dosAguas = params.tipo_cubierta === '2';
		var largo = num(params.largo);
		var profundidad = num(params.profundidad);
		var pendiente = num(params.pendiente);
		var factorSeg = normalizarFactorSeguridad(params.factor_seguridad);
		var lineas = int(params.lineas_traslucida);
		var separacion = String(params.separacion_largueros || (cfg.separacionClips || '1.5'));
		var numAlas = dosAguas ? 2 : 1;

		if (largo <= 0 || profundidad <= 0) {
			return { alertas: ['Ingresa largo y profundidad del techo mayores a cero.'] };
		}

		var desglose = [];
		var largoHorizPieza = dosAguas ? largo / 2 : largo;
		var largoPieza = largoEnRampa(largoHorizPieza, pendiente) * factorSeg;
		var area = largo * profundidad;
		var filas = calcularFilasMetalAla(cfg, profundidad, lineas);
		var filasMetalTotal = filas.filasMetal * numAlas;
		var alertas = validar(params, cfg, filas.filasMetal, lineas, profundidad);

		desglose.push('Filas por lado = redondeo(' + profundidad + ' / ' + cfg.anchoUtil + ') = ' + filas.filasTotal);
		if (lineas > 0) {
			desglose.push('Descuento traslucida = ' + lineas + ' lineas x ' + cfg.filasTraslucidaPorLinea + ' = ' + filas.descuentoTras + ' filas metalicas por lado');
		}
		desglose.push('Filas metalicas por lado = ' + filas.filasMetal);
		desglose.push('Largo de corte = ' + largoHorizPieza.toFixed(2) + ' m en rampa x factor ' + factorSeg + ' = ' + largoPieza.toFixed(2) + ' m');
		desglose.push('Piezas metalicas = ' + filasMetalTotal + ' (1 pieza a medida por fila)');

		var piezasMetal = filasMetalTotal;
		var mlLamina = piezasMetal * largoPieza;
		var m2Lamina = m2LaminaMetal(tipo, cfg, mlLamina);

		var stockTras = stockTraslucidaProducto(cfg, dosAguas);
		var tras = calcularTraslucida(dosAguas, largo, lineas, stockTras, cfg.traslapeTraslucida, factorSeg);
		var m2Traslucida = tras.ml * cfg.anchoTraslucida;
		desglose.push('Traslucida: ' + tras.piezas + ' pzs de stock ' + stockTras + ' m = ' + tras.ml.toFixed(2) + ' ml');

		var kits;
		if (tipo === 'SSR') {
			kits = dosAguas ? filas.filasMetal : filasMetalTotal / 2;
		} else {
			kits = piezasMetal;
		}

		var clips = calcularClipsFisicos(cfg, dosAguas, largo, separacion, filasMetalTotal, piezasMetal);
		var pijas = calcularPijasClips(cfg, clips);
		var sujetadores = calcularSujetadores(dosAguas, largo, lineas, 1.5);
		var pijasSujetadores = roundUp(sujetadores * 2.1);
		var canalon = dosAguas ? profundidad * 2 : profundidad;
		var caballete = profundidad;

		if (clips !== null) {
			desglose.push('Clips = filas de largueros x filas metalicas x 2 = ' + clips);
		}

		return {
			alertas: alertas,
			etiqueta: cfg.nombre + ' - ' + (dosAguas ? 'Dos aguas' : 'Un agua'),
			ancho_util: cfg.anchoUtil,
			ancho_traslucida: cfg.anchoTraslucida,
			largo_pieza: largoPieza,
			area: area,
			filas_metal_ala: filas.filasMetal,
			piezas_lamina_metalica: piezasMetal,
			ml_lamina: mlLamina,
			m2_lamina: m2Lamina,
			stock_traslucida: stockTras,
			piezas_traslucida: tras.piezas,
			ml_traslucida: tras.ml,
			m2_traslucida: m2Traslucida,
			kits_closure: kits,
			clips: clips,
			pijas: pijas,
			pijas_sujetadores: sujetadores > 0 ? pijasSujetadores : null,
			canalon: canalon,
			caballete: caballete,
			sujetadores: sujetadores,
			pijas_traslucida: pijasDirectasTraslucida(cfg, dosAguas, m2Traslucida, tras.ml),
			selladores: roundUp(area * cfg.factorSellador),
			desglose: desglose
		};
	}

	function calcularV1(params) {
		var tipo = params.tipo_producto;
		var cfg = PRODUCTOS[tipo];
		if (!cfg) {
			return null;
		}

		var dosAguas = params.tipo_cubierta === '2';
		var largo = num(params.largo);
		var profundidad = num(params.profundidad);
		var factorSeg = 1.02;
		var lineas = Math.max(0, int(params.lineas_traslucida));
		var separacion = String(params.separacion_largueros || (cfg.separacionClips || '1.5'));
		var numAlas = dosAguas ? 2 : 1;
		var esPanel = tipo === 'Panel';

		if (largo <= 0 || profundidad <= 0) {
			return { alertas: ['Ingresa largo y ancho del techo mayores a cero.'] };
		}

		var desglose = [];
		var largoHoriz = dosAguas ? largo / 2 : largo;
		var largoPieza = largoHoriz * factorSeg;
		var area = largo * profundidad;
		desglose.push('Largo de corte = ' + largoHoriz.toFixed(2) + ' m x ' + factorSeg + ' = ' + largoPieza.toFixed(2) + ' m');
		var filasPorAla = 0;
		var piezasMetal = 0;
		var mlLamina = 0;
		var m2Lamina = 0;
		var kits = 0;
		var clips = null;
		var baseClips;
		var factorClip;
		var sepClips;
		var filasLargueros;
		var barrasPorFila;
		var mlTraslucida = 0;
		var m2Traslucida = 0;
		var sepSujetadores;
		var selladores = 0;

		if (tipo === 'SSR') {
			filasPorAla = Math.max(0, roundExcel((profundidad - lineas * 0.92) / 0.46));
			desglose.push('Filas metalicas por lado = ROUND((' + profundidad + ' - ' + lineas + ' x 0.92) / 0.46) = ' + filasPorAla);
		} else if (tipo === 'KR18-AS') {
			filasPorAla = Math.max(0, roundExcel((profundidad / 0.46) - lineas));
			desglose.push('Filas metalicas por lado = ROUND((' + profundidad + ' / 0.46) - ' + lineas + ') = ' + filasPorAla);
		} else if (tipo === 'KR18-DA') {
			filasPorAla = Math.max(0, roundExcel((profundidad - lineas) / 0.46));
			desglose.push('Filas metalicas por lado = ROUND((' + profundidad + ' - ' + lineas + ') / 0.46) = ' + filasPorAla);
		} else if (tipo === 'R101') {
			filasPorAla = Math.max(0, profundidad - lineas);
			desglose.push('Filas metalicas por lado = ' + profundidad + ' - ' + lineas + ' = ' + filasPorAla);
		} else if (esPanel) {
			filasPorAla = roundUp(profundidad - lineas);
			desglose.push('Filas de panel por lado = ROUNDUP(' + profundidad + ' - ' + lineas + ') = ' + filasPorAla);
		}

		var motorMetal = null;
		var stockMetal = esPanel ? (cfg.stockMetal || 12.2) : null;
		var traslapeMetal = esPanel ? (cfg.traslapeMetal || 0.2) : null;
		var piezasColocadas = 0;
		if (esPanel) {
			var filasPanelTotal = filasPorAla * numAlas;
			var lineasPanel = [];
			var ipPanel;
			for (ipPanel = 0; ipPanel < filasPanelTotal; ipPanel++) {
				lineasPanel.push(largoPieza);
			}
			if (filasPanelTotal > 0 && largoPieza > 0) {
				motorMetal = calcularComercialLongitudinal({
					lineas: lineasPanel,
					L: stockMetal,
					T: traslapeMetal
				});
				barrasPorFila = motorMetal.lineas[0] ? motorMetal.lineas[0].N : 0;
				piezasColocadas = motorMetal.resumen ? motorMetal.resumen.total_piezas : 0;
				piezasMetal = motorMetal.resumen ? motorMetal.resumen.laminas_nuevas : 0;
				mlLamina = piezasMetal * stockMetal;
				m2Lamina = mlLamina;
				desglose.push('Panel comercial L=' + stockMetal + ' m, T=' + traslapeMetal + ' m, largo de fila ' + largoPieza.toFixed(2) + ' m');
				desglose.push('Piezas por fila = ' + barrasPorFila + '. Total colocadas ' + piezasColocadas + ' en ' + filasPanelTotal + ' filas');
				desglose.push('Laminas comerciales nuevas = ' + piezasMetal + ' de ' + stockMetal + ' m');
				if (motorMetal.resumen) {
					desglose.push('Remanentes aprovechados = ' + motorMetal.resumen.remanentes_aprovechados + ', desperdicio ' + motorMetal.resumen.metros_desperdicio + ' m');
				}
			}
		} else {
			piezasMetal = filasPorAla * numAlas;
			mlLamina = piezasMetal * largoPieza;
			m2Lamina = tipo === 'R101' ? mlLamina : mlLamina * cfg.anchoUtil;
			desglose.push('Piezas metalicas = ' + filasPorAla + ' x ' + numAlas + ' = ' + piezasMetal);
			if (piezasMetal > 0 && largoPieza > 0) {
				var lineasMetal = [];
				var im;
				for (im = 0; im < piezasMetal; im++) {
					lineasMetal.push(largoPieza);
				}
				motorMetal = calcularComercialLongitudinal({
					lineas: lineasMetal,
					L: largoPieza,
					T: 0
				});
				desglose.push('Cortes por linea = ' + piezasMetal + ' piezas de ' + largoPieza.toFixed(2) + ' m');
			}
		}

		if (lineas > 0) {
			if (dosAguas) {
				mlTraslucida = roundExcel((largoPieza * 2 * lineas) * 1.1);
			} else {
				mlTraslucida = roundExcel((largoPieza * lineas) * 1.1);
			}
		}

		if (tipo === 'SSR' || tipo === 'KR18-AS') {
			m2Traslucida = mlTraslucida * cfg.anchoTraslucida;
		} else {
			m2Traslucida = mlTraslucida;
		}
		desglose.push('Traslucida = ROUND(largo de corte x lineas x lados x 1.1) = ' + mlTraslucida + ' ml');

		if (tipo === 'SSR') {
			kits = dosAguas ? roundExcel(piezasMetal / 2) : roundUp(piezasMetal / 2);
		} else if (tipo === 'KR18-AS') {
			kits = piezasMetal + lineas;
		} else if (tipo === 'KR18-DA') {
			kits = piezasMetal;
		} else if (esPanel) {
			kits = piezasColocadas;
		} else {
			kits = profundidad * numAlas;
		}
		desglose.push('Kits de closure = ' + kits);

		if (cfg.calculaClips) {
			if (esPanel) {
				sepClips = num(separacion);
				if (sepClips < 1) {
					sepClips = 1;
				}
				if (sepClips > 2) {
					sepClips = 2;
				}
				filasLargueros = roundUp(largoHoriz / sepClips) + 1;
				clips = filasLargueros * (piezasColocadas > 0 ? piezasColocadas : filasPorAla) * 2;
				desglose.push('Clips = (ROUNDUP(largo/sep) + 1) x piezas colocadas x 2 = ' + clips);
			} else {
				factorClip = factorClipsExcel(separacion);
				if (dosAguas) {
					baseClips = profundidad * (largoPieza * 2);
				} else {
					baseClips = profundidad * largoPieza;
				}
				clips = roundUp(baseClips * factorClip);
				desglose.push('Clips = ' + baseClips.toFixed(2) + ' x factor ' + factorClip + ' = ' + clips);
			}
		}

		sepSujetadores = num(separacion);
		if (esPanel) {
			if (sepSujetadores < 1) {
				sepSujetadores = 1;
			}
			if (sepSujetadores > 2) {
				sepSujetadores = 2;
			}
		} else {
			if (sepSujetadores < 0.8) {
				sepSujetadores = 1.5;
			}
			if (sepSujetadores > 3) {
				sepSujetadores = 3;
			}
		}
		var sujetadores = calcularSujetadores(dosAguas, largo, lineas, sepSujetadores);
		var pijas = calcularPijasClips(cfg, clips);
		var pijasLamina = tipo === 'R101' ? roundExcel(mlLamina * 3.1) : null;
		var pijasSujetadores = roundUp(sujetadores * 2.1);
		if (pijasLamina !== null) {
			desglose.push('Pijas lamina metalica = ROUND(' + mlLamina.toFixed(2) + ' x 3.1) = ' + pijasLamina);
		}
		var canalon = dosAguas ? profundidad * 2 : profundidad;
		var caballete = profundidad;
		var pijasTraslucida = pijasDirectasTraslucida(cfg, dosAguas, m2Traslucida, mlTraslucida);

		if (tipo === 'SSR' || tipo === 'KR18-AS') {
			selladores = roundUp(profundidad * largoPieza * 0.01);
		} else if (tipo === 'KR18-DA') {
			selladores = roundUp(profundidad * largoPieza * (dosAguas ? 2 : 1) * 0.01);
		} else if (tipo === 'R101') {
			selladores = roundUp(area * 0.01);
		} else {
			selladores = roundUp(area * 0.015);
		}

		var alertas = validar(params, cfg, filasPorAla, lineas, profundidad);
		if (motorMetal && motorMetal.alertas && motorMetal.alertas.length) {
			alertas = alertas.concat(motorMetal.alertas);
		}

		return {
			alertas: alertas,
			etiqueta: cfg.nombre + ' - ' + (dosAguas ? 'Dos aguas' : 'Un agua'),
			ancho_util: cfg.anchoUtil,
			ancho_traslucida: cfg.anchoTraslucida,
			largo_pieza: largoPieza,
			area: area,
			filas_metal_ala: filasPorAla,
			piezas_sugeridas_ala: filasPorAla,
			piezas_colocacion_ala: filasPorAla,
			piezas_lamina_metalica: piezasMetal,
			ml_lamina: mlLamina,
			m2_lamina: m2Lamina,
			stock_traslucida: null,
			piezas_traslucida: null,
			ml_traslucida: mlTraslucida,
			m2_traslucida: m2Traslucida,
			kits_closure: kits,
			clips: clips,
			pijas: pijas,
			pijas_lamina_metalica: pijasLamina,
			pijas_sujetadores: sujetadores > 0 ? pijasSujetadores : null,
			canalon: canalon,
			caballete: caballete,
			etiqueta_caballete: dosAguas ? 'Caballete' : 'Medio caballete',
			sujetadores: sujetadores,
			pijas_traslucida: pijasTraslucida,
			selladores: selladores,
			desglose: desglose,
			es_panel: esPanel,
			stock_metal: stockMetal,
			traslape_metal: traslapeMetal,
			piezas_colocadas: esPanel ? piezasColocadas : piezasMetal,
			motor_metal: motorMetal
		};
	}

	function calcularV3(params) {
		var tipo = params.tipo_producto;
		var cfg = PRODUCTOS[tipo];
		if (!cfg) {
			return null;
		}

		var dosAguas = params.tipo_cubierta === '2';
		var largo = num(params.largo);
		var profundidad = num(params.profundidad);
		var pendiente = num(params.pendiente);
		var factorSeg = normalizarFactorSeguridad(params.factor_seguridad);
		var lineas = int(params.lineas_traslucida);
		var separacion = String(params.separacion_largueros || (cfg.separacionClips || '1.5'));
		var numAlas = dosAguas ? 2 : 1;
		var esPanel = tipo === 'Panel';

		if (largo <= 0 || profundidad <= 0) {
			return { alertas: ['Ingresa largo y profundidad del techo mayores a cero.'] };
		}

		var desglose = [];
		var alertas = [];
		var largoHorizPieza = dosAguas ? largo / 2 : largo;
		var D = roundLen(largoEnRampa(largoHorizPieza, pendiente) * factorSeg);
		var area = largo * profundidad;
		var filas = calcularFilasMetalAla(cfg, profundidad, lineas);
		var filasMetalTotal = filas.filasMetal * numAlas;
		var lineasTrasTotal = dosAguas ? lineas * 2 : lineas;

		alertas = alertas.concat(validar(params, cfg, filas.filasMetal, lineas, profundidad));

		desglose.push('D por linea = ' + largoHorizPieza.toFixed(2) + ' m horiz. en rampa x factor de seguridad ' + factorSeg + ' = ' + D.toFixed(3) + ' m');
		desglose.push('Filas por lado = redondeo(' + profundidad + ' / ' + cfg.anchoUtil + ') = ' + filas.filasTotal);
		if (lineas > 0) {
			desglose.push('Descuento traslucida = ' + lineas + ' lineas x ' + cfg.filasTraslucidaPorLinea + ' = ' + filas.descuentoTras + ' filas metalicas por lado');
		}
		desglose.push('Filas metalicas por lado = ' + filas.filasMetal + ' (total ' + filasMetalTotal + ')');

		var piezasMetal;
		var mlLamina;
		var m2Lamina;
		var piezasPorFila = 1;
		var largoCorteMetal = D;
		var motorMetal = null;
		var stockMetal = esPanel ? (cfg.stockMetal || 12.2) : null;
		var traslapeMetal = esPanel ? (cfg.traslapeMetal || 0.2) : null;

		if (esPanel) {
			var lineasPanel = [];
			var ip;
			for (ip = 0; ip < filasMetalTotal; ip++) {
				lineasPanel.push(D);
			}
			if (filasMetalTotal > 0) {
				motorMetal = calcularComercialLongitudinal({
					lineas: lineasPanel,
					L: stockMetal,
					T: traslapeMetal
				});
				alertas = alertas.concat(motorMetal.alertas || []);
				piezasPorFila = motorMetal.lineas[0] ? motorMetal.lineas[0].N : 0;
				piezasMetal = motorMetal.resumen.laminas_nuevas;
				mlLamina = piezasMetal * stockMetal;
				m2Lamina = mlLamina;
				largoCorteMetal = stockMetal;
				desglose.push('Panel comercial L=' + stockMetal + ' m, T=' + traslapeMetal + ' m');
				desglose.push('Panel: ' + motorMetal.resumen.total_piezas + ' piezas en ' + filasMetalTotal + ' lineas → ' + piezasMetal + ' laminas comerciales nuevas');
				desglose.push('Panel remanentes: ' + motorMetal.resumen.remanentes_aprovechados + ' aprovechados, desperdicio ' + motorMetal.resumen.metros_desperdicio + ' m');
			} else {
				piezasMetal = 0;
				mlLamina = 0;
				m2Lamina = 0;
			}
		} else {
			piezasMetal = filasMetalTotal;
			mlLamina = piezasMetal * D;
			m2Lamina = m2LaminaMetal(tipo, cfg, mlLamina);
			desglose.push('Lamina metalica a medida: 1 pieza de ' + D.toFixed(3) + ' m por fila');
			desglose.push('Piezas metalicas = ' + piezasMetal);
		}

		var stockTras = resolverStockTraslucida(params.stock_traslucida, cfg, dosAguas);
		var traslapeTras = cfg.traslapeTraslucida;
		var motorTras = null;
		var piezasTras = 0;
		var mlTras = 0;
		var piezasTrasPorLinea = 0;

		if (lineasTrasTotal > 0) {
			var lineasTrasArr = [];
			var it;
			for (it = 0; it < lineasTrasTotal; it++) {
				lineasTrasArr.push(D);
			}
			motorTras = calcularComercialLongitudinal({
				lineas: lineasTrasArr,
				L: stockTras,
				T: traslapeTras
			});
			alertas = alertas.concat(motorTras.alertas || []);
			piezasTrasPorLinea = motorTras.lineas[0] ? motorTras.lineas[0].N : 0;
			piezasTras = motorTras.resumen.laminas_nuevas;
			mlTras = piezasTras * stockTras;
			desglose.push('Traslucida comercial L=' + stockTras + ' m, T=' + traslapeTras + ' m, ' + lineasTrasTotal + ' lineas');
			desglose.push('Traslucida: ' + motorTras.resumen.total_piezas + ' piezas → ' + piezasTras + ' laminas comerciales nuevas');
			desglose.push('Traslucida remanentes: ' + motorTras.resumen.remanentes_aprovechados + ' aprovechados, desperdicio ' + motorTras.resumen.metros_desperdicio + ' m');
		}

		var m2Traslucida = mlTras * cfg.anchoTraslucida;

		var kits;
		if (tipo === 'SSR') {
			kits = dosAguas ? filas.filasMetal : filasMetalTotal / 2;
		} else {
			kits = esPanel ? (motorMetal && motorMetal.resumen ? motorMetal.resumen.total_piezas : piezasMetal) : piezasMetal;
		}

		var piezasParaClips = esPanel && motorMetal && motorMetal.resumen
			? motorMetal.resumen.total_piezas
			: piezasMetal;
		var clips = calcularClipsFisicos(cfg, dosAguas, largo, separacion, filasMetalTotal, piezasParaClips);
		var pijas = calcularPijasClips(cfg, clips);
		var sujetadores = calcularSujetadores(dosAguas, largo, lineas, 1.5);
		var pijasSujetadores = roundUp(sujetadores * 2.1);
		var canalon = dosAguas ? profundidad * 2 : profundidad;
		var caballete = profundidad;

		if (clips !== null) {
			desglose.push('Clips = filas de largueros x filas x piezas/fila x 2 = ' + clips);
		}

		return {
			alertas: alertas,
			etiqueta: cfg.nombre + ' - ' + (dosAguas ? 'Dos aguas' : 'Un agua'),
			ancho_util: cfg.anchoUtil,
			ancho_traslucida: cfg.anchoTraslucida,
			largo_pieza: largoCorteMetal,
			D_linea: D,
			area: area,
			filas_metal_ala: filas.filasMetal,
			filas_metal_total: filasMetalTotal,
			lineas_traslucida_total: lineasTrasTotal,
			piezas_por_fila_longitudinal: piezasPorFila,
			piezas_lamina_metalica: piezasMetal,
			ml_lamina: mlLamina,
			m2_lamina: m2Lamina,
			stock_metal: stockMetal,
			traslape_metal: traslapeMetal,
			motor_metal: motorMetal,
			stock_traslucida: stockTras,
			traslape_traslucida: traslapeTras,
			piezas_traslucida: piezasTras,
			piezas_traslucida_por_linea: piezasTrasPorLinea,
			motor_traslucida: motorTras,
			ml_traslucida: mlTras,
			m2_traslucida: m2Traslucida,
			kits_closure: kits,
			clips: clips,
			pijas: pijas,
			pijas_sujetadores: sujetadores > 0 ? pijasSujetadores : null,
			canalon: canalon,
			caballete: caballete,
			sujetadores: sujetadores,
			pijas_traslucida: pijasDirectasTraslucida(cfg, dosAguas, m2Traslucida, mlTras),
			selladores: roundUp(area * cfg.factorSellador),
			desglose: desglose,
			es_panel: esPanel,
			metal_a_medida: !esPanel
		};
	}

	function pad2(n) {
		return n < 10 ? '0' + n : String(n);
	}

	function roundLen(x) {
		return Math.round(num(x) * 1000) / 1000;
	}

	function longitudesPiezasLinea(D, L, T) {
		var d = roundLen(D);
		var l = roundLen(L);
		var t = roundLen(T);
		var n;
		if (t === 0) {
			n = roundUp(d / l);
		} else {
			n = roundUp((d - t) / (l - t));
		}
		if (n <= 0) {
			return { N: 0, longitudes: [], ultima: 0 };
		}
		var longitudes = [];
		var i;
		for (i = 0; i < n - 1; i++) {
			longitudes.push(l);
		}
		var ultima = roundLen(d - (n - 1) * (l - t));
		if (ultima < 0) {
			ultima = 0;
		}
		if (ultima > l) {
			ultima = l;
		}
		longitudes.push(ultima);
		return { N: n, longitudes: longitudes, ultima: ultima };
	}

	function calcularComercialLongitudinal(params) {
		var lineasIn = params && params.lineas ? params.lineas : [];
		var L = roundLen(params && params.L);
		var T = roundLen(params && params.T);
		var alertas = [];
		var EPS = 1e-6;

		if (L <= 0) {
			alertas.push('El largo comercial (L) debe ser mayor a cero.');
		}
		if (T < 0) {
			alertas.push('El traslape longitudinal (T) no puede ser negativo.');
		}
		if (T >= L && L > 0) {
			alertas.push('El traslape (T) debe ser menor que el largo comercial (L).');
		}
		if (!lineasIn.length) {
			alertas.push('Debes indicar al menos una linea.');
		}

		if (alertas.length > 0) {
			return {
				valido: false,
				alertas: alertas,
				resumen: null,
				lineas: [],
				laminas: [],
				remanentes_finales: []
			};
		}

		var remanentes = [];
		var laminas = [];
		var detalleLineas = [];
		var historialRemanentes = [];
		var contLam = 0;
		var contRem = 0;
		var piezasTotales = 0;
		var piezasDeRemanente = 0;
		var remanentesGenerados = 0;
		var remanentesAprovechados = 0;
		var laminasSinCorte = 0;
		var laminasConCorte = 0;

		function abrirLamina() {
			contLam += 1;
			var id = 'LAM-' + pad2(contLam);
			var lam = {
				id: id,
				largo: L,
				sin_corte: false,
				piezas: [],
				remanentes_generados: []
			};
			laminas.push(lam);
			return lam;
		}

		function crearRemanente(largo, laminaId, lineaId, piezaId) {
			var len = roundLen(largo);
			if (len <= EPS) {
				return null;
			}
			contRem += 1;
			remanentesGenerados += 1;
			var rem = {
				id: 'R' + pad2(contRem),
				largo_inicial: len,
				largo_actual: len,
				lamina_origen: laminaId,
				generado_en_linea: lineaId || null,
				generado_en_pieza: piezaId || null,
				usos: [],
				agotado: false
			};
			remanentes.push(rem);
			historialRemanentes.push(rem);
			var lam = null;
			var i;
			for (i = 0; i < laminas.length; i++) {
				if (laminas[i].id === laminaId) {
					lam = laminas[i];
					break;
				}
			}
			if (lam) {
				lam.remanentes_generados.push(rem.id);
			}
			return rem;
		}

		function buscarBestFit(necesidad) {
			var mejor = null;
			var i;
			for (i = 0; i < remanentes.length; i++) {
				var r = remanentes[i];
				if (r.agotado || r.largo_actual + EPS < necesidad) {
					continue;
				}
				if (!mejor || r.largo_actual < mejor.largo_actual - EPS) {
					mejor = r;
				} else if (mejor && Math.abs(r.largo_actual - mejor.largo_actual) <= EPS && r.id < mejor.id) {
					mejor = r;
				}
			}
			return mejor;
		}

		function consumirRemanente(rem, necesidad, lineaId, piezaId) {
			var usado = roundLen(necesidad);
			var antes = rem.largo_actual;
			var resto = roundLen(antes - usado);
			rem.usos.push({
				linea: lineaId,
				pieza: piezaId,
				longitud_usada: usado,
				largo_antes: antes,
				largo_despues: resto > EPS ? resto : 0
			});
			remanentesAprovechados += 1;
			if (resto <= EPS) {
				rem.largo_actual = 0;
				rem.agotado = true;
				return null;
			}
			rem.largo_actual = resto;
			return rem;
		}

		var idxLinea;
		for (idxLinea = 0; idxLinea < lineasIn.length; idxLinea++) {
			var D = roundLen(lineasIn[idxLinea]);
			var lineaId = 'L' + pad2(idxLinea + 1);
			var piezasLinea = [];

			if (D <= 0) {
				alertas.push(lineaId + ': la longitud debe ser mayor a cero.');
				detalleLineas.push({
					id: lineaId,
					longitud: D,
					N: 0,
					piezas: [],
					alertas: [lineaId + ': la longitud debe ser mayor a cero.']
				});
				continue;
			}

			var plan = longitudesPiezasLinea(D, L, T);
			var p;
			for (p = 0; p < plan.longitudes.length; p++) {
				var esUltima = (p === plan.longitudes.length - 1);
				var largoPieza = roundLen(plan.longitudes[p]);
				var piezaId = lineaId + '-P' + pad2(p + 1);
				var pieza = {
					id: piezaId,
					indice: p + 1,
					longitud: largoPieza,
					es_ultima: esUltima,
					es_completa: !esUltima || Math.abs(largoPieza - L) <= EPS,
					origen: null,
					lamina: null,
					remanente_usado: null,
					remanente_generado: null,
					sin_corte: false
				};

				if (!esUltima) {
					var lamFull = abrirLamina();
					lamFull.sin_corte = true;
					lamFull.piezas.push(piezaId);
					laminasSinCorte += 1;
					pieza.origen = 'nueva';
					pieza.lamina = lamFull.id;
					pieza.sin_corte = true;
					pieza.es_completa = true;
				} else {
					var rem = buscarBestFit(largoPieza);
					if (rem) {
						consumirRemanente(rem, largoPieza, lineaId, piezaId);
						pieza.origen = 'remanente';
						pieza.remanente_usado = rem.id;
						pieza.lamina = rem.lamina_origen;
						piezasDeRemanente += 1;
					} else {
						var lamNew = abrirLamina();
						lamNew.piezas.push(piezaId);
						pieza.origen = 'nueva';
						pieza.lamina = lamNew.id;
						if (Math.abs(largoPieza - L) <= EPS) {
							lamNew.sin_corte = true;
							pieza.sin_corte = true;
							pieza.es_completa = true;
							laminasSinCorte += 1;
						} else {
							lamNew.sin_corte = false;
							laminasConCorte += 1;
							var remGen = crearRemanente(L - largoPieza, lamNew.id, lineaId, piezaId);
							if (remGen) {
								pieza.remanente_generado = remGen.id;
							}
						}
					}
				}

				piezasLinea.push(pieza);
				piezasTotales += 1;
			}

			detalleLineas.push({
				id: lineaId,
				longitud: D,
				N: plan.N,
				longitudes: plan.longitudes.slice(),
				piezas: piezasLinea,
				alertas: []
			});
		}

		var remanentesFinales = [];
		var desperdicio = 0;
		var rIdx;
		for (rIdx = 0; rIdx < remanentes.length; rIdx++) {
			var rf = remanentes[rIdx];
			if (!rf.agotado && rf.largo_actual > EPS) {
				remanentesFinales.push({
					id: rf.id,
					largo: rf.largo_actual,
					largo_inicial: rf.largo_inicial,
					lamina_origen: rf.lamina_origen,
					generado_en_linea: rf.generado_en_linea,
					generado_en_pieza: rf.generado_en_pieza,
					usos: rf.usos.slice(),
					motivo: 'Remanente final no aprovechado por ninguna pieza posterior'
				});
				desperdicio = roundLen(desperdicio + rf.largo_actual);
			}
		}

		return {
			valido: alertas.length === 0,
			alertas: alertas,
			L: L,
			T: T,
			resumen: {
				total_lineas: lineasIn.length,
				total_piezas: piezasTotales,
				laminas_nuevas: laminas.length,
				piezas_de_remanente: piezasDeRemanente,
				remanentes_generados: remanentesGenerados,
				remanentes_aprovechados: remanentesAprovechados,
				remanentes_finales: remanentesFinales.length,
				metros_desperdicio: desperdicio,
				laminas_sin_corte: laminasSinCorte,
				laminas_con_corte: laminasConCorte
			},
			lineas: detalleLineas,
			laminas: laminas,
			remanentes: historialRemanentes,
			remanentes_finales: remanentesFinales
		};
	}

	function approxEq(a, b, tol) {
		var t = tol === undefined ? 0.01 : tol;
		return Math.abs(num(a) - num(b)) <= t;
	}

	function probarMotorComercial() {
		var resultados = [];

		function assert(nombre, cond, detalle) {
			resultados.push({
				nombre: nombre,
				ok: !!cond,
				detalle: detalle || ''
			});
		}

		// Caso 1: 3 x 6.10, L=12.20, T=0 → 2 laminas
		var c1 = calcularComercialLongitudinal({
			lineas: [6.1, 6.1, 6.1],
			L: 12.2,
			T: 0
		});
		assert(
			'Caso 1: 3x6.10 → 2 laminas',
			c1.valido && c1.resumen.laminas_nuevas === 2 && c1.resumen.piezas_de_remanente === 1,
			'laminas=' + c1.resumen.laminas_nuevas + ' rem_piezas=' + c1.resumen.piezas_de_remanente
		);

		// Caso 2: 12 x 6.10 → 6 laminas
		var lineas12 = [];
		var i;
		for (i = 0; i < 12; i++) {
			lineas12.push(6.1);
		}
		var c2 = calcularComercialLongitudinal({ lineas: lineas12, L: 12.2, T: 0 });
		assert(
			'Caso 2: 12x6.10 → 6 laminas',
			c2.valido && c2.resumen.laminas_nuevas === 6,
			'laminas=' + c2.resumen.laminas_nuevas
		);

		// Caso 3: 1 x 18.10 → piezas 12.20 + 6.10; 2 laminas + remanente 6.10
		var c3 = calcularComercialLongitudinal({ lineas: [18.1], L: 12.2, T: 0.2 });
		var p3 = c3.lineas[0] && c3.lineas[0].piezas ? c3.lineas[0].piezas : [];
		assert(
			'Caso 3: 18.10 → 12.20+6.10, 2 laminas, remanente 6.10',
			c3.valido &&
				c3.resumen.laminas_nuevas === 2 &&
				p3.length === 2 &&
				approxEq(p3[0].longitud, 12.2) &&
				approxEq(p3[1].longitud, 6.1) &&
				c3.remanentes_finales.length === 1 &&
				approxEq(c3.remanentes_finales[0].largo, 6.1),
			'laminas=' + c3.resumen.laminas_nuevas +
				' piezas=' + p3[0].longitud + '+' + p3[1].longitud +
				' rem_final=' + (c3.remanentes_finales[0] ? c3.remanentes_finales[0].largo : 0)
		);

		// Caso 4: 2 x 18.10 → 2ª línea reutiliza remanente 6.10
		var c4 = calcularComercialLongitudinal({ lineas: [18.1, 18.1], L: 12.2, T: 0.2 });
		var l2 = c4.lineas[1];
		var ultimaL2 = l2 && l2.piezas ? l2.piezas[l2.piezas.length - 1] : null;
		assert(
			'Caso 4: 2x18.10 → 3 laminas, ultima L2 de remanente',
			c4.valido &&
				c4.resumen.laminas_nuevas === 3 &&
				ultimaL2 &&
				ultimaL2.origen === 'remanente' &&
				approxEq(ultimaL2.longitud, 6.1),
			'laminas=' + c4.resumen.laminas_nuevas +
				' L2-ultima origen=' + (ultimaL2 ? ultimaL2.origen : 'n/a')
		);

		// Caso 5: D=25 → 12.20 + 12.20 + 1.00
		var c5 = calcularComercialLongitudinal({ lineas: [25], L: 12.2, T: 0.2 });
		var p5 = c5.lineas[0] && c5.lineas[0].piezas ? c5.lineas[0].piezas : [];
		assert(
			'Caso 5: 25m → 12.20+12.20+1.00',
			c5.valido &&
				p5.length === 3 &&
				approxEq(p5[0].longitud, 12.2) &&
				approxEq(p5[1].longitud, 12.2) &&
				approxEq(p5[2].longitud, 1.0) &&
				c5.resumen.laminas_nuevas === 3,
			'piezas=' + p5[0].longitud + '+' + p5[1].longitud + '+' + p5[2].longitud +
				' laminas=' + c5.resumen.laminas_nuevas
		);

		var fallos = 0;
		var out = [];
		for (i = 0; i < resultados.length; i++) {
			var r = resultados[i];
			var marca = r.ok ? 'OK' : 'FAIL';
			if (!r.ok) {
				fallos += 1;
			}
			out.push('[' + marca + '] ' + r.nombre + (r.detalle ? ' (' + r.detalle + ')' : ''));
		}
		out.push(fallos === 0 ? 'Todos los casos pasaron.' : fallos + ' caso(s) fallaron.');

		if (typeof console !== 'undefined' && console.log) {
			console.log(out.join('\n'));
		}

		return {
			ok: fallos === 0,
			fallos: fallos,
			resultados: resultados,
			texto: out.join('\n')
		};
	}

	return {
		PRODUCTOS: PRODUCTOS,
		calcularV1: calcularV1,
		calcularV2: calcularV2,
		calcularV3: calcularV3,
		calcularLaminasPorLineaLongitudinal: calcularLaminasPorLineaLongitudinal,
		calcularComercialLongitudinal: calcularComercialLongitudinal,
		probarMotorComercial: probarMotorComercial,
		normalizarFactorSeguridad: normalizarFactorSeguridad,
		STOCK_TRASLUCIDA_OPCIONES: STOCK_TRASLUCIDA_OPCIONES,
		esStockTraslucidaValido: esStockTraslucidaValido,
		getProducto: function (tipo) {
			return PRODUCTOS[tipo];
		}
	};
})();
