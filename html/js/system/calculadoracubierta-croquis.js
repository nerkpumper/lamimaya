var CalculadoraCubiertaCroquis = (function () {
	function build(opts) {
		var L = parseFloat(opts.largo) || 0;
		var prof = parseFloat(opts.profundidad) || 0;
		var pend = parseFloat(opts.pendiente) || 0;
		var lineas = parseInt(opts.lineas_traslucida, 10) || 0;
		var dos = !!opts.dosAguas;
		var mostrarPendiente = opts.mostrarPendiente !== false;

		// Orientación horizontal (girada 90°):
		// X = Largo (cumbrera → alero); Y = Ancho de techo
		// Dos aguas: Lado 1 | Caballete | Lado 2
		var vbW = 440;
		var vbH = 210;
		var marginLeft = parseFloat(opts.margenIzq) > 0 ? parseFloat(opts.margenIzq) : 50;
		var marginRight = 10;
		var marginTop = 28;
		var marginBottom = 36;
		var insetW = mostrarPendiente ? 64 : 0;
		var insetH = 44;
		var gapInset = mostrarPendiente ? 8 : 0;

		var realAncho = prof > 0 ? prof : 50;
		var realLargoTotal = L > 0 ? L : 100;
		var realLargoLado = dos ? realLargoTotal / 2 : realLargoTotal;
		var totalLargo = dos ? realLargoLado * 2 : realLargoLado;

		var drawW = vbW - marginLeft - marginRight - insetW - gapInset;
		var drawH = vbH - marginTop - marginBottom;

		var scale = Math.min(drawW / totalLargo, drawH / realAncho);
		var ladoW = Math.round(realLargoLado * scale * 10) / 10;
		var w = dos ? Math.round(ladoW * 2 * 10) / 10 : ladoW;
		var h = Math.round(realAncho * scale * 10) / 10;

		var ox = Math.round((marginLeft + (drawW - w) / 2) * 10) / 10;
		var oy = Math.round((marginTop + (drawH - h) / 2) * 10) / 10;

		var bandasTras = [];
		var i;
		var bh;
		var by;
		var gap = 3;
		var cfg = opts.producto ? CalculadoraCubiertaCore.getProducto(opts.producto) : null;
		var anchoTrasRel = cfg ? (cfg.anchoTraslucida / cfg.anchoUtil) : 2;

		if (lineas > 0) {
			bh = Math.max(h / (lineas + 1) * 0.55 * anchoTrasRel, 3);
			for (i = 0; i < lineas; i++) {
				by = oy + (i + 1) * (h / (lineas + 1)) - bh / 2;
				if (dos) {
					bandasTras.push({ x: ox + gap, y: by, w: ladoW - gap * 2, h: bh });
					bandasTras.push({ x: ox + ladoW + gap, y: by, w: ladoW - gap * 2, h: bh });
				} else {
					bandasTras.push({ x: ox + gap, y: by, w: w - gap * 2, h: bh });
				}
			}
		}

		var cotaGap = 8;
		var cotaLargoY = oy + h + cotaGap;
		var cotaAnchoX = ox - cotaGap;
		var lblAncho = (prof > 0 ? prof : realAncho) + ' m';
		var lblLargo = dos
			? ((L > 0 ? L / 2 : realLargoLado) + ' m / lado')
			: ((L > 0 ? L : realLargoTotal) + ' m');

		var insetX = marginLeft + drawW + gapInset;
		if (insetX + insetW > vbW - 4) {
			insetX = vbW - insetW - 4;
		}
		var insetY = Math.round(oy + Math.max(0, (h - insetH) / 2));
		if (insetY < 4) {
			insetY = 4;
		}
		if (insetY + insetH > vbH - 4) {
			insetY = Math.max(4, vbH - insetH - 4);
		}
		var insetBaseY = insetH - 12;
		var pendRise = Math.min(pend * 0.28, insetBaseY - 14);
		var insetRoofY = insetBaseY - pendRise;

		var flechasPendiente = [];
		var numFlechas = 3;
		var j;
		var fy;
		var pad = 0.16;
		for (j = 0; j < numFlechas; j++) {
			fy = oy + (j + 1) * h / (numFlechas + 1);
			if (dos) {
				// Lado 1: caballete → alero (izquierda)
				flechasPendiente.push({
					x1: ox + ladoW * (1 - pad),
					y1: fy,
					x2: ox + ladoW * pad,
					y2: fy
				});
				// Lado 2: caballete → alero (derecha)
				flechasPendiente.push({
					x1: ox + ladoW + ladoW * pad,
					y1: fy,
					x2: ox + ladoW + ladoW * (1 - pad),
					y2: fy
				});
			} else {
				// Un agua: cumbrera (izq) → alero (der)
				flechasPendiente.push({
					x1: ox + w * pad,
					y1: fy,
					x2: ox + w * (1 - pad),
					y2: fy
				});
			}
		}

		return {
			viewBox: '0 0 ' + vbW + ' ' + vbH,
			ox: ox,
			oy: oy,
			w: w,
			h: h,
			ladoW: ladoW,
			profH: ladoW,
			cotaLargoY: cotaLargoY,
			cotaAnchoX: cotaAnchoX,
			cotaAnchoY: oy - cotaGap,
			cotaX: cotaAnchoX,
			cotaProfH: h,
			cotaY: cotaLargoY,
			lblAncho: lblAncho,
			lblLargo: lblLargo,
			lblProf: lblAncho,
			lblPendiente: pend + '%',
			bandasTras: bandasTras,
			flechasPendiente: flechasPendiente,
			mostrarPendiente: mostrarPendiente,
			insetX: insetX,
			insetY: insetY,
			insetW: insetW,
			insetH: insetH,
			insetBaseY: insetBaseY,
			insetRoofY: insetRoofY
		};
	}

	/**
	 * Croquis de cortes longitudinales a partir del resultado del motor comercial.
	 * No calcula: solo representa piezas / remanentes.
	 */
	function buildCortes(opts) {
		var motor = opts && opts.motor ? opts.motor : null;
		var titulo = (opts && opts.titulo) ? opts.titulo : 'Cortes longitudinales';
		var maxLineas = parseInt(opts && opts.maxLineas, 10);
		if (!maxLineas || maxLineas < 1) {
			maxLineas = 80;
		}

		var colores = {
			nueva: '#1c84c6',
			remanente: '#1ab394',
			remanenteDisp: '#f8ac59',
			desperdicio: '#ed5565',
			traslape: '#e67e22',
			texto: '#676a6c',
			guia: '#e7eaec'
		};

		if (!motor || !motor.lineas || !motor.lineas.length) {
			return {
				vacio: true,
				titulo: titulo,
				viewBox: '0 0 400 60',
				filas: [],
				traslapes: [],
				remanentes: [],
				leyenda: [],
				resumen: null,
				colores: colores,
				mensaje: 'Sin lineas comerciales para dibujar.',
				observacionTraslape: '',
				muestraTraslape: false
			};
		}

		var lineasAll = motor.lineas;
		var truncado = lineasAll.length > maxLineas;
		var lineas = truncado ? lineasAll.slice(0, maxLineas) : lineasAll;

		var L = parseFloat(motor.L) || 0;
		var T = parseFloat(motor.T) || 0;
		var remFinales = motor.remanentes_finales || [];
		var remFinalByLinea = {};
		var i;
		var j;
		for (i = 0; i < remFinales.length; i++) {
			var rfline = remFinales[i].generado_en_linea || '';
			if (!remFinalByLinea[rfline]) {
				remFinalByLinea[rfline] = [];
			}
			remFinalByLinea[rfline].push(remFinales[i]);
		}

		var maxLen = L;
		for (i = 0; i < lineas.length; i++) {
			var suma = 0;
			var longs = lineas[i].longitudes || [];
			for (j = 0; j < longs.length; j++) {
				suma += parseFloat(longs[j]) || 0;
			}
			var remLinPre = remFinalByLinea[lineas[i].id] || [];
			for (j = 0; j < remLinPre.length; j++) {
				suma += parseFloat(remLinPre[j].largo) || 0;
			}
			if (suma > maxLen) {
				maxLen = suma;
			}
			if ((parseFloat(lineas[i].longitud) || 0) > maxLen) {
				maxLen = parseFloat(lineas[i].longitud) || 0;
			}
		}
		if (maxLen <= 0) {
			maxLen = 1;
		}

		var marginLeft = 52;
		var marginRight = 16;
		var marginTop = 28;
		var marginBottom = 36;
		var rowH = 16;
		var rowGap = 4;
		var pieceH = 12;

		var remBlockH = 0;
		if (remFinales.length > 0) {
			remBlockH = 28 + remFinales.length * (rowH + 2);
		}

		var vbW = 520;
		var drawW = vbW - marginLeft - marginRight;
		var scaleX = drawW / maxLen;
		var filasH = lineas.length * (rowH + rowGap);
		var vbH = marginTop + filasH + remBlockH + marginBottom + (truncado ? 18 : 0);

		var filas = [];
		var traslapesSvg = [];
		for (i = 0; i < lineas.length; i++) {
			var lin = lineas[i];
			var y = marginTop + i * (rowH + rowGap);
			var piezasSvg = [];
			var x = marginLeft;
			var piezas = lin.piezas || [];
			for (j = 0; j < piezas.length; j++) {
				var p = piezas[j];
				var plen = parseFloat(p.longitud) || 0;
				var pw = Math.max(plen * scaleX, plen > 0 ? 2 : 0);
				var py = Math.round((y + (rowH - pieceH) / 2) * 10) / 10;
				var px = Math.round(x * 10) / 10;
				var fill = (p.origen === 'remanente') ? colores.remanente : colores.nueva;
				var tieneTraslape = (T > 0 && j > 0);
				piezasSvg.push({
					id: p.id,
					x: px,
					y: py,
					w: Math.round(pw * 10) / 10,
					h: pieceH,
					fill: fill,
					origen: p.origen,
					longitud: plen,
					label: plen.toFixed(2),
					es_remanente_final: false,
					tiene_traslape: tieneTraslape
				});
				if (tieneTraslape) {
					var tw = Math.min(T * scaleX, Math.max(pw * 0.4, 2));
					tw = Math.min(tw, pw);
					traslapesSvg.push({
						id: p.id + '-T',
						x: px,
						y: py,
						w: Math.round(tw * 10) / 10,
						h: pieceH,
						fill: colores.traslape,
						T: T,
						pieza: p.id
					});
				}
				x += pw + 1;
			}

			// Remanentes finales generados en esta linea → cuadros rojos al final de la fila
			var remLinea = remFinalByLinea[lin.id] || [];
			for (j = 0; j < remLinea.length; j++) {
				var rfRow = remLinea[j];
				var rlRow = parseFloat(rfRow.largo) || 0;
				if (rlRow <= 0) {
					continue;
				}
				var rwRow = Math.max(rlRow * scaleX, 3);
				piezasSvg.push({
					id: rfRow.id,
					x: Math.round(x * 10) / 10,
					y: Math.round((y + (rowH - pieceH) / 2) * 10) / 10,
					w: Math.round(rwRow * 10) / 10,
					h: pieceH,
					fill: colores.desperdicio,
					origen: 'desperdicio',
					longitud: rlRow,
					label: rlRow.toFixed(2),
					es_remanente_final: true,
					tiene_traslape: false
				});
				x += rwRow + 1;
			}

			filas.push({
				id: lin.id,
				labelY: Math.round((y + rowH / 2) * 10) / 10,
				y: y,
				N: lin.N,
				longitud: lin.longitud,
				piezas: piezasSvg
			});
		}

		var remSvg = [];
		var remY0 = marginTop + filasH + 18;
		for (i = 0; i < remFinales.length; i++) {
			var rf = remFinales[i];
			var rl = parseFloat(rf.largo) || 0;
			var rw = Math.max(rl * scaleX, 3);
			remSvg.push({
				id: rf.id,
				x: marginLeft,
				y: remY0 + i * (rowH + 2),
				w: Math.round(rw * 10) / 10,
				h: pieceH,
				fill: colores.desperdicio,
				longitud: rl,
				labelY: remY0 + i * (rowH + 2) + pieceH / 2,
				linea_origen: rf.generado_en_linea || ''
			});
		}

		var leyenda = [
			{ color: colores.nueva, texto: 'Pieza de lamina comercial nueva' },
			{ color: colores.remanente, texto: 'Pieza obtenida de remanente' },
			{ color: colores.traslape, texto: 'Traslape longitudinal (T = ' + T + ' m)' },
			{ color: colores.desperdicio, texto: 'Remanente final (desperdicio)' }
		];

		var observacionTraslape = T > 0
			? 'Observacion: el color naranja marca la zona de traslape al inicio de cada pieza desde la 2.a. El calculo descuenta T: cada pieza adicional aporta L - T metros nuevos. La medida impresa en la pieza es la longitud fisica (stock/corte), no la cobertura neta.'
			: 'Observacion: sin traslape longitudinal (T = 0). La cobertura coincide con la suma de longitudes fisicas.';

		return {
			vacio: false,
			titulo: titulo,
			viewBox: '0 0 ' + vbW + ' ' + Math.ceil(vbH),
			vbW: vbW,
			vbH: Math.ceil(vbH),
			marginLeft: marginLeft,
			filas: filas,
			traslapes: traslapesSvg,
			remanentes: remSvg,
			leyenda: leyenda,
			colores: colores,
			L: L,
			T: T,
			scaleX: scaleX,
			truncado: truncado,
			totalLineas: lineasAll.length,
			maxLineas: maxLineas,
			mensajeTruncado: truncado
				? ('Mostrando ' + maxLineas + ' de ' + lineasAll.length + ' lineas')
				: '',
			resumen: motor.resumen || null,
			etiquetaEscala: 'Escala: ancho proporcional a metros reales (L ref. ' + L + ' m)',
			observacionTraslape: observacionTraslape,
			muestraTraslape: T > 0 && traslapesSvg.length > 0
		};
	}

	return {
		build: build,
		buildCortes: buildCortes
	};
})();
