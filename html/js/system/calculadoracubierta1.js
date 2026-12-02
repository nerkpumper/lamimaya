var CalculadoraCubiertaV1 = {
	calcular: function (params) {
		return CalculadoraCubiertaCore.calcularV1({
			tipo_producto: params.tipo_producto,
			tipo_cubierta: params.tipo_cubierta,
			largo: params.largo,
			profundidad: params.profundidad,
			lineas_traslucida: params.lineas_traslucida,
			separacion_largueros: params.separacion_largueros
		});
	}
};

Vue.component('calc-croquis', {
	props: ['croquis', 'dosAguas', 'medidaAncho', 'medidaLargo'],
	template:
		'<div class="calc-croquis-wrap">' +
			'<svg :viewBox="croquis.viewBox" preserveAspectRatio="xMidYMid meet" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Croquis de cubierta">' +
				'<defs>' +
					'<pattern id="pat-metal" width="8" height="8" patternUnits="userSpaceOnUse" patternTransform="rotate(45)">' +
						'<line x1="0" y1="0" x2="0" y2="8" stroke="#d1dade" stroke-width="2"/>' +
					'</pattern>' +
					'<pattern id="pat-tras" width="6" height="6" patternUnits="userSpaceOnUse">' +
						'<rect width="6" height="6" fill="#d9eef8"/>' +
						'<line x1="0" y1="6" x2="6" y2="0" stroke="#7eb6d9" stroke-width="1"/>' +
					'</pattern>' +
				'</defs>' +
				'<g v-if="dosAguas">' +
					'<rect :x="croquis.ox" :y="croquis.oy" :width="croquis.ladoW" :height="croquis.h" fill="url(#pat-metal)" stroke="#676a6c" stroke-width="1.5"/>' +
					'<rect :x="croquis.ox + croquis.ladoW" :y="croquis.oy" :width="croquis.ladoW" :height="croquis.h" fill="url(#pat-metal)" stroke="#676a6c" stroke-width="1.5"/>' +
					'<line :x1="croquis.ox + croquis.ladoW" :y1="croquis.oy" :x2="croquis.ox + croquis.ladoW" :y2="croquis.oy + croquis.h" stroke="#1ab394" stroke-width="2" stroke-dasharray="5,3"/>' +
					'<rect v-for="(b, i) in croquis.bandasTras" :key="\'t\'+i" :x="b.x" :y="b.y" :width="b.w" :height="b.h" fill="url(#pat-tras)" stroke="#7eb6d9" stroke-width="1"/>' +
					'<text :x="croquis.ox + croquis.ladoW / 2" :y="croquis.oy + croquis.h / 2" dominant-baseline="middle" text-anchor="middle" font-size="11" fill="#676a6c">Lado 1</text>' +
					'<text :x="croquis.ox + croquis.ladoW + croquis.ladoW / 2" :y="croquis.oy + croquis.h / 2" dominant-baseline="middle" text-anchor="middle" font-size="11" fill="#676a6c">Lado 2</text>' +
					'<text :x="croquis.ox + croquis.ladoW" :y="croquis.oy - 6" text-anchor="middle" font-size="10" font-weight="bold" fill="#1ab394">Caballete</text>' +
				'</g>' +
				'<g v-else>' +
					'<rect :x="croquis.ox" :y="croquis.oy" :width="croquis.w" :height="croquis.h" fill="url(#pat-metal)" stroke="#676a6c" stroke-width="1.5"/>' +
					'<rect v-for="(b, i) in croquis.bandasTras" :key="\'u\'+i" :x="b.x" :y="b.y" :width="b.w" :height="b.h" fill="url(#pat-tras)" stroke="#7eb6d9" stroke-width="1"/>' +
				'</g>' +
				'<line :x1="croquis.ox" :y1="croquis.oy + croquis.h" :x2="croquis.ox" :y2="croquis.cotaLargoY" stroke="#aaa" stroke-width="1"/>' +
				'<line :x1="croquis.ox + croquis.w" :y1="croquis.oy + croquis.h" :x2="croquis.ox + croquis.w" :y2="croquis.cotaLargoY" stroke="#aaa" stroke-width="1"/>' +
				'<line :x1="croquis.ox" :y1="croquis.cotaLargoY" :x2="croquis.ox + croquis.w" :y2="croquis.cotaLargoY" stroke="#333" stroke-width="1"/>' +
				'<text :x="croquis.ox + croquis.w / 2" :y="croquis.cotaLargoY + 14" text-anchor="middle" font-size="12" fill="#1ab394">Ancho {{ medidaAncho }}</text>' +
				'<line :x1="croquis.ox" :y1="croquis.oy" :x2="croquis.cotaAnchoX" :y2="croquis.oy" stroke="#aaa" stroke-width="1"/>' +
				'<line :x1="croquis.ox" :y1="croquis.oy + croquis.h" :x2="croquis.cotaAnchoX" :y2="croquis.oy + croquis.h" stroke="#aaa" stroke-width="1"/>' +
				'<line :x1="croquis.cotaAnchoX" :y1="croquis.oy" :x2="croquis.cotaAnchoX" :y2="croquis.oy + croquis.h" stroke="#333" stroke-width="1"/>' +
				'<text :x="8" :y="croquis.oy + croquis.h / 2 - 6" text-anchor="start" font-size="12" fill="#1ab394">Largo</text>' +
				'<text :x="8" :y="croquis.oy + croquis.h / 2 + 12" text-anchor="start" font-size="13" fill="#333">{{ medidaLargo }}</text>' +
			'</svg>' +
			'<p class="calc-croquis-leyenda m-b-none">' +
				'<span class="m-r-sm"><span style="display:inline-block;width:12px;height:12px;background:#f3f3f4;border:1px solid #ccc;vertical-align:middle;"></span> L&aacute;mina</span>' +
				'<span class="m-r-sm"><span style="display:inline-block;width:12px;height:12px;background:#d9eef8;border:1px solid #7eb6d9;vertical-align:middle;"></span> Transl&uacute;cida</span>' +
			'</p>' +
		'</div>'
});

var app = new Vue({
	el: '#app',
	data: {
		perfil: '',
		kr_traslucida: '',
		tipo_cubierta: '',
		largo: 0,
		profundidad: 0,
		lineas_traslucida: 0,
		separacion_largueros: '',
		resultado: null,
		alertas: [],
		mostrarDesglose: false,
		pasoVista: 1
	},
	computed: {
		tipo_producto: function () {
			if (this.perfil === 'KR18') {
				if (this.kr_traslucida === 'AS') {
					return 'KR18-AS';
				}
				if (this.kr_traslucida === 'DA') {
					return 'KR18-DA';
				}
				return '';
			}
			return this.perfil || '';
		},
		perfilListo: function () {
			return !!this.tipo_producto && (this.tipo_cubierta === '1' || this.tipo_cubierta === '2');
		},
		medidasListas: function () {
			return this.perfilListo && this.largo > 0 && this.profundidad > 0;
		},
		estructuraLista: function () {
			if (!this.medidasListas) {
				return false;
			}
			return this.separacionValida;
		},
		esDosAguas: function () {
			return this.tipo_cubierta === '2';
		},
		esPanel: function () {
			return this.perfil === 'Panel';
		},
		esR101: function () {
			return this.perfil === 'R101';
		},
		separacionLibre: function () {
			return this.esR101 || this.esPanel;
		},
		opcionesSeparacionFija: function () {
			return ['1.5', '1.4', '1.3', '1.2'];
		},
		opcionesSeparacionLibre: function () {
			var opts = [];
			var i;
			var desde = this.esPanel ? 10 : 8;
			var hasta = this.esPanel ? 20 : 30;
			for (i = desde; i <= hasta; i++) {
				opts.push((i / 10).toFixed(2));
			}
			return opts;
		},
		separacionValida: function () {
			var n = parseFloat(this.separacion_largueros);
			if (!isFinite(n) || n <= 0) {
				return false;
			}
			if (this.esPanel) {
				return n >= 1 && n <= 2;
			}
			if (this.separacionLibre) {
				return n >= 0.8 && n <= 3;
			}
			return n === 1.5 || n === 1.4 || n === 1.3 || n === 1.2;
		},
		formatSep: function () {
			var n = parseFloat(this.separacion_largueros);
			if (!isFinite(n)) {
				return '';
			}
			return (Math.round(n * 100) / 100).toFixed(2).replace(/0+$/, '').replace(/\.$/, '');
		},
		productoCfg: function () {
			if (!this.tipo_producto) {
				return null;
			}
			return CalculadoraCubiertaCore.getProducto(this.tipo_producto);
		},
		nombrePerfil: function () {
			if (this.tipo_producto === 'SSR') {
				return 'SSR-PLUS';
			}
			if (this.tipo_producto === 'KR18-AS') {
				return 'KR-18 ancho sencillo';
			}
			if (this.tipo_producto === 'KR18-DA') {
				return 'KR-18 doble ancho';
			}
			if (this.tipo_producto === 'R101') {
				return 'R-101 / RN-100';
			}
			if (this.tipo_producto === 'Panel') {
				return 'Panel de cubierta';
			}
			if (this.perfil === 'KR18') {
				return 'KR-18';
			}
			return '';
		},
		pasoMaximo: function () {
			if (!this.perfilListo) {
				return 1;
			}
			if (!this.medidasListas) {
				return 2;
			}
			if (!this.estructuraLista) {
				return 3;
			}
			return 4;
		},
		pasoActual: function () {
			return this.pasoVista;
		},
		alertasPeligro: function () {
			return this.alertas.filter(function (msg) {
				return msg.indexOf('No quedan') >= 0 || msg.indexOf('mayores a cero') >= 0 || msg.indexOf('ocupan tod') >= 0;
			});
		},
		alertasAdvertencia: function () {
			var self = this;
			return this.alertas.filter(function (msg) {
				return self.alertasPeligro.indexOf(msg) < 0;
			});
		},
		croquis: function () {
			var dibujo = CalculadoraCubiertaCroquis.build({
				largo: this.largo,
				profundidad: this.profundidad,
				pendiente: 0,
				lineas_traslucida: this.lineas_traslucida,
				dosAguas: this.esDosAguas,
				producto: this.tipo_producto,
				mostrarPendiente: false,
				margenIzq: 110
			});
			dibujo.lblAncho = this.textoMedida(this.largo);
			dibujo.lblLargo = this.textoMedida(this.profundidad);
			return dibujo;
		},
		croquisCortesPanel: function () {
			if (!this.resultado || !this.resultado.motor_metal) {
				return null;
			}
			return CalculadoraCubiertaCroquis.buildCortes({
				motor: this.resultado.motor_metal,
				titulo: 'Cortes por linea',
				maxLineas: 80
			});
		}
	},
	watch: {
		perfil: function (val) {
			if (val !== 'KR18') {
				this.kr_traslucida = '';
			}
			this.calcular();
		},
		kr_traslucida: function () {
			this.calcular();
		},
		tipo_cubierta: function () {
			this.calcular();
		}
	},
	methods: {
		elegirPerfil: function (id) {
			this.perfil = id;
			if (id !== 'KR18') {
				this.kr_traslucida = '';
			}
			this.separacion_largueros = '';
			this.pasoVista = 1;
			this.calcular();
		},
		setTipoCubierta: function (tipo) {
			var self = this;
			this.tipo_cubierta = tipo;
			this.$nextTick(function () {
				if (self.perfilListo && self.pasoVista === 1) {
					self.pasoVista = 2;
				}
				self.calcular();
			});
		},
		elegirSeparacion: function (op) {
			this.separacion_largueros = op;
			this.calcular();
		},
		irAlPaso: function (paso) {
			if (paso < 1 || paso > 4) {
				return;
			}
			if (paso > this.pasoMaximo) {
				return;
			}
			this.pasoVista = paso;
			if (paso === 4) {
				this.calcular();
			}
		},
		continuar: function () {
			if (this.pasoVista === 1 && this.perfilListo) {
				this.pasoVista = 2;
				return;
			}
			if (this.pasoVista === 2 && this.medidasListas) {
				this.pasoVista = 3;
				return;
			}
			if (this.pasoVista === 3 && this.estructuraLista) {
				this.calcular();
				this.pasoVista = 4;
			}
		},
		atras: function () {
			if (this.pasoVista > 1) {
				this.pasoVista -= 1;
			}
		},
		calcular: function () {
			if (!this.estructuraLista) {
				this.resultado = null;
				this.alertas = [];
				return;
			}

			var res = CalculadoraCubiertaV1.calcular({
				tipo_producto: this.tipo_producto,
				tipo_cubierta: this.tipo_cubierta,
				largo: this.largo,
				profundidad: this.profundidad,
				lineas_traslucida: this.lineas_traslucida,
				separacion_largueros: this.separacion_largueros
			});

			if (!res || !res.etiqueta) {
				this.resultado = null;
				this.alertas = res && res.alertas ? res.alertas : [];
				return;
			}

			this.resultado = res;
			this.alertas = res.alertas || [];
		},
		cargarEjemplo: function () {
			var self = this;
			this.perfil = 'SSR';
			this.kr_traslucida = '';
			this.tipo_cubierta = '2';
			this.largo = 100;
			this.profundidad = 200;
			this.lineas_traslucida = 20;
			this.separacion_largueros = '1.5';
			this.mostrarDesglose = false;
			this.$nextTick(function () {
				self.calcular();
				self.pasoVista = 4;
			});
		},
		limpiar: function () {
			this.perfil = '';
			this.kr_traslucida = '';
			this.tipo_cubierta = '';
			this.largo = 0;
			this.profundidad = 0;
			this.lineas_traslucida = 0;
			this.separacion_largueros = '';
			this.resultado = null;
			this.alertas = [];
			this.mostrarDesglose = false;
			this.pasoVista = 1;
		},
		copiarResumen: function () {
			if (!this.resultado) {
				return;
			}
			var r = this.resultado;
			var texto = 'CALCULADORA DE CUBIERTA V1 - ' + r.etiqueta + '\n';
			texto += 'Area: ' + this.formatNumber(r.area) + ' m2\n';
			if (r.es_panel) {
				texto += 'Laminas comerciales: ' + this.formatNumber(r.piezas_lamina_metalica, 0) + '\n';
				texto += 'Piezas colocadas: ' + this.formatNumber(r.piezas_colocadas, 0) + '\n';
				if (r.motor_metal && r.motor_metal.resumen) {
					texto += 'Desperdicio: ' + this.formatNumber(r.motor_metal.resumen.metros_desperdicio) + ' m\n';
				}
			} else {
				texto += 'Piezas metalicas: ' + this.formatNumber(r.piezas_lamina_metalica, 0) + ' pzs\n';
			}
			texto += 'Largo de corte: ' + this.formatNumber(r.largo_pieza) + ' m\n';
			texto += 'm2 lamina: ' + this.formatNumber(r.m2_lamina) + '\n';
			texto += 'm2 traslucida: ' + this.formatNumber(r.m2_traslucida) + '\n';
			texto += 'Kits closure: ' + this.formatNumber(r.kits_closure, 0) + '\n';
			if (r.clips !== null) {
				texto += 'Clips: ' + this.formatNumber(r.clips, 0) + '\n';
			}
			if (r.pijas_lamina_metalica !== null && r.pijas_lamina_metalica !== undefined) {
				texto += 'Pijas lamina metalica: ' + this.formatNumber(r.pijas_lamina_metalica, 0) + '\n';
			}
			texto += 'Canalon: ' + this.formatNumber(r.canalon) + ' ml\n';
			texto += (r.etiqueta_caballete || 'Caballete') + ': ' + this.formatNumber(r.caballete) + ' ml\n';
			texto += 'Selladores: ' + this.formatNumber(r.selladores, 0) + '\n';

			if (navigator.clipboard && navigator.clipboard.writeText) {
				navigator.clipboard.writeText(texto).then(function () {
					if (typeof saTexto === 'function') {
						saTexto('Resumen copiado al portapapeles');
					}
				});
			}
		},
		imprimirPdf: function () {
			if (!this.resultado) {
				return;
			}
			var r = this.resultado;
			var conceptos = [
				['Ancho de cubierta', this.formatNumber(this.largo) + ' m'],
				['Largo de cubierta', this.formatNumber(this.profundidad) + ' m'],
				['Tipo', this.esDosAguas ? 'Dos aguas' : 'Un agua'],
				['Lineas de translucida', this.formatNumber(this.lineas_traslucida, 0)],
				['Separacion entre largueros', this.separacionValida ? this.formatSep + ' m' : ''],
				['Area', this.formatNumber(r.area) + ' m2'],
				['Largo de corte', this.formatNumber(r.largo_pieza) + ' m']
			];
			if (r.es_panel) {
				conceptos.push(['Laminas comerciales', this.formatNumber(r.piezas_lamina_metalica, 0)]);
				conceptos.push(['Piezas colocadas', this.formatNumber(r.piezas_colocadas, 0)]);
				conceptos.push(['Stock / traslape', this.formatNumber(r.stock_metal, 2) + ' m / ' + this.formatNumber(r.traslape_metal, 2) + ' m']);
			} else {
				conceptos.push(['Piezas por lado', this.formatNumber(r.piezas_colocacion_ala, 0)]);
				conceptos.push(['Piezas metalicas', this.formatNumber(r.piezas_lamina_metalica, 0)]);
			}
			conceptos.push(['Metros lineales lamina', this.formatNumber(r.ml_lamina) + ' ml']);
			conceptos.push(['Metros cuadrados lamina', this.formatNumber(r.m2_lamina) + ' m2']);
			conceptos.push(['Metros lineales translucida', this.formatNumber(r.ml_traslucida) + ' ml']);
			conceptos.push(['Metros cuadrados translucida', this.formatNumber(r.m2_traslucida) + ' m2']);
			conceptos.push(['Kits de closure', this.formatNumber(r.kits_closure, 0)]);
			if (r.clips !== null) {
				conceptos.push(['Clips de sujecion', this.formatNumber(r.clips, 0)]);
			}
			if (r.pijas !== null) {
				conceptos.push(['Pijas para clips', this.formatNumber(r.pijas, 0)]);
			}
			conceptos.push(['Canalon', this.formatNumber(r.canalon) + ' ml']);
			conceptos.push([r.etiqueta_caballete || 'Caballete', this.formatNumber(r.caballete) + ' ml']);
			conceptos.push(['Sujetadores para translucida', this.formatNumber(r.sujetadores, 0)]);
			conceptos.push(['Pijas directas a translucida', this.formatNumber(r.pijas_traslucida, 0)]);
			conceptos.push(['Selladores', this.formatNumber(r.selladores, 0)]);

			var payload = {
				etiqueta: r.etiqueta || '',
				conceptos: conceptos
			};
			var form = document.createElement('form');
			form.method = 'POST';
			form.action = (typeof URL_BASE === 'string' ? URL_BASE : '') + 'calculadoracubierta1pdf';
			form.target = '_blank';
			var input = document.createElement('input');
			input.type = 'hidden';
			input.name = 'payload';
			input.value = JSON.stringify(payload);
			form.appendChild(input);
			document.body.appendChild(form);
			form.submit();
			document.body.removeChild(form);
		},
		textoMedida: function (value) {
			var n = parseFloat(value);
			if (!isFinite(n)) {
				n = 0;
			}
			return (Math.round(n * 100) / 100).toFixed(2) + ' m';
		},
		formatNumber: function (value, decimals) {
			if (value === null || value === undefined || value === '') {
				return '0';
			}
			var dec = (decimals === undefined || decimals === null) ? 2 : decimals;
			return formatNumber(parseFloat(value).toFixed(dec));
		}
	}
});
