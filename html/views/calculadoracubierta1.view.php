<?php
$titlePage = "Calculadora de Cubierta - Versi&oacute;n 1";
$breadCum = "Herramientas/Calculadora de Cubierta/Versi&oacute;n 1";
$_lugar = LUGAR_CALCULADORACUBIERTA_V1;

$_addStyle = "
<style>
	.calc-cubierta-section { border-bottom: 1px solid #e7eaec; margin-bottom: 18px; padding-bottom: 8px; }
	.calc-cubierta-section h5 { margin-top: 0; font-weight: 600; color: #676a6c; }
	.calc-toggle-btn.active { background-color: #1ab394; border-color: #1ab394; color: #fff; }
	.calc-croquis-wrap { background: #f9f9f9; border: 1px solid #e7eaec; border-radius: 4px; padding: 12px; text-align: center; overflow: hidden; }
	.calc-croquis-wrap svg { display: block; width: 100%; max-width: 100%; height: auto; }
	.calc-croquis-leyenda { font-size: 11px; color: #888; margin-top: 8px; }
	.calc-croquis-cortes { max-height: 640px; overflow: auto !important; text-align: left; border: 1px solid #dfc8c8; background: #fff; }
	.calc-croquis-cortes svg { display: block; width: 520px; max-width: none; height: auto; max-height: none; min-height: 120px; }
	.calc-croquis-scroll-hint { font-size: 11px; color: #e67e22; margin: 0 0 6px 0; }
	.calc-croquis-sticky { position: sticky; top: 12px; }
	.calc-steps { display: flex; margin: 0 0 22px; padding: 12px 8px 4px; list-style: none; background: #fff; border: 1px solid #e7eaec; border-radius: 4px; }
	.calc-steps li { flex: 1; text-align: center; position: relative; }
	.calc-steps li:not(:last-child):after { content: ''; position: absolute; top: 16px; left: 50%; right: -50%; height: 2px; background: #e7eaec; z-index: 0; }
	.calc-steps li.done:not(:last-child):after, .calc-steps li.active:not(:last-child):after { background: #1ab394; }
	.calc-step-num { display: inline-block; width: 32px; height: 32px; line-height: 32px; border-radius: 50%; background: #e7eaec; color: #888; font-weight: 700; position: relative; z-index: 1; }
	.calc-steps li.done .calc-step-num { background: #1ab394; color: #fff; }
	.calc-steps li.active .calc-step-num { background: #1ab394; color: #fff; box-shadow: 0 0 0 4px rgba(26,179,148,.2); }
	.calc-steps li a { color: #888; display: block; }
	.calc-steps li.active a, .calc-steps li.done a { color: #1ab394; font-weight: 600; }
	.calc-steps .calc-step-lbl { display: block; font-size: 11px; margin-top: 6px; }
	.calc-perfil-card { border: 1px solid #e7eaec; border-radius: 4px; padding: 16px 10px; text-align: center; cursor: pointer; min-height: 118px; background: #fff; transition: border-color .15s, box-shadow .15s, background .15s; }
	.calc-perfil-card:hover { border-color: #1ab394; }
	.calc-perfil-card.active { border-color: #1ab394; background: #f3fffb; box-shadow: 0 0 0 1px #1ab394; }
	.calc-perfil-card i { font-size: 22px; color: #1ab394; display: block; margin-bottom: 8px; }
	.calc-perfil-card strong { display: block; margin-bottom: 4px; }
	.calc-perfil-card small { color: #888; }
	.calc-chips { margin: 0 0 16px; }
	.calc-chip { display: inline-block; background: #f3fffb; border: 1px solid #c8ebe3; color: #2f4050; border-radius: 16px; padding: 4px 11px; font-size: 12px; margin: 0 6px 6px 0; }
	.calc-chip i { color: #1ab394; margin-right: 4px; }
	.calc-chip-muted { background: #f9f9f9; border-color: #e7eaec; color: #888; }
	.calc-kpi { background: #fff; border: 1px solid #e7eaec; border-top: 3px solid #1ab394; border-radius: 4px; padding: 12px 14px; }
	.calc-kpi span { display: block; font-size: 11px; color: #888; text-transform: uppercase; letter-spacing: .03em; }
	.calc-kpi strong { display: block; font-size: 22px; color: #2f4050; line-height: 1.2; margin: 4px 0 0; }
	.calc-kpi small { color: #999; }
	.calc-section-lbl { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; color: #1ab394; margin: 18px 0 4px; }
	.calc-section-lbl:first-child { margin-top: 0; }
	.calc-kv { width: 100%; margin-bottom: 0; }
	.calc-kv td { border: none; border-bottom: 1px solid #f1f1f1; padding: 8px 2px; vertical-align: middle; }
	.calc-kv tr:last-child td { border-bottom: none; }
	.calc-kv td:first-child { color: #676a6c; }
	.calc-kv td:last-child { text-align: right; font-weight: 700; color: #2f4050; white-space: nowrap; font-size: 14px; }
	.calc-info-box { background: #f8fafb; border: 1px solid #e7eaec; border-left: 3px solid #23c6c8; border-radius: 4px; padding: 12px 14px; margin-top: 16px; }
	.calc-info-box h5 { margin: 0 0 4px; font-weight: 600; color: #2f4050; }
	.calc-info-box p { margin: 0 0 8px; color: #888; font-size: 12px; }
	.calc-info-box table { margin-bottom: 0; }
	.calc-info-box td { background: transparent !important; }
	.calc-actions { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; margin-top: 12px; }
	.calc-actions .btn { margin: 0 4px 4px 0; }
	@media (max-width: 991px) {
		.calc-croquis-sticky { position: static; margin-top: 16px; }
	}
	@media print {
		#side-menu, .navbar-static-side, .navbar-static-top, .footer, .pace, .calc-no-print { display: none !important; }
		#page-wrapper { margin: 0 !important; border: none !important; }
		body { background: #fff !important; }
		.ibox { border: none !important; margin: 0 !important; }
		.ibox-content { border: none !important; }
		#calc-resultados { width: 100% !important; max-width: 100% !important; float: none !important; }
		.calc-croquis-sticky { position: static !important; }
		.calc-croquis-cortes { max-height: none !important; overflow: visible !important; }
	}
</style>
";
?>

<div class="row calc-no-print">
	<div class="col-lg-12">
		<ul class="calc-steps">
			<li :class="{ active: pasoVista === 1, done: perfilListo && pasoVista !== 1 }">
				<a href="#" @click.prevent="irAlPaso(1)">
					<span class="calc-step-num">
						<i v-if="perfilListo && pasoVista !== 1" class="fa fa-check"></i>
						<template v-else>1</template>
					</span>
					<span class="calc-step-lbl">Perfil</span>
				</a>
			</li>
			<li :class="{ active: pasoVista === 2, done: medidasListas && pasoVista !== 2 }">
				<a href="#" @click.prevent="irAlPaso(2)">
					<span class="calc-step-num">
						<i v-if="medidasListas && pasoVista !== 2" class="fa fa-check"></i>
						<template v-else>2</template>
					</span>
					<span class="calc-step-lbl">Medidas</span>
				</a>
			</li>
			<li :class="{ active: pasoVista === 3, done: estructuraLista && pasoVista !== 3 }">
				<a href="#" @click.prevent="irAlPaso(3)">
					<span class="calc-step-num">
						<i v-if="estructuraLista && pasoVista !== 3" class="fa fa-check"></i>
						<template v-else>3</template>
					</span>
					<span class="calc-step-lbl">Luz y estructura</span>
				</a>
			</li>
			<li :class="{ active: pasoVista === 4, done: !!resultado && pasoVista !== 4 }">
				<a href="#" @click.prevent="irAlPaso(4)">
					<span class="calc-step-num">
						<i v-if="resultado && pasoVista !== 4" class="fa fa-check"></i>
						<template v-else>4</template>
					</span>
					<span class="calc-step-lbl">Resultado</span>
				</a>
			</li>
		</ul>
	</div>
</div>

<div class="row">
	<div class="col-lg-8 col-lg-offset-2 calc-no-print" v-if="pasoVista < 4">
		<div class="ibox float-e-margins">
			<div class="ibox-title">
				<h5><i class="fa fa-sliders"></i> Datos de la cubierta <small class="text-muted">(m&eacute;todo Excel)</small></h5>
			</div>
			<div class="ibox-content">
				<div class="calc-chips" v-if="perfil">
					<span class="calc-chip"><i class="fa fa-cube"></i> {{ nombrePerfil || 'KR-18' }}</span>
					<span class="calc-chip" v-if="tipo_cubierta"><i class="fa fa-home"></i> {{ esDosAguas ? 'Dos aguas' : 'Un agua' }}</span>
					<span class="calc-chip" v-if="largo > 0"><i class="fa fa-arrows-h"></i> Largo {{ formatNumber(largo) }} m</span>
					<span class="calc-chip" v-if="profundidad > 0"><i class="fa fa-arrows-v"></i> Ancho {{ formatNumber(profundidad) }} m</span>
					<span class="calc-chip" v-if="medidasListas"><i class="fa fa-sun-o"></i> {{ formatNumber(lineas_traslucida, 0) }} l&iacute;neas</span>
					<span class="calc-chip" v-if="separacionValida"><i class="fa fa-minus"></i> Largueros {{ formatSep }} m</span>
				</div>

				<div class="alert alert-danger m-b-sm" v-for="(msg, idx) in alertasPeligro" :key="'d'+idx">
					<i class="fa fa-exclamation-triangle"></i> {{ msg }}
				</div>
				<div class="alert alert-warning m-b-sm" v-for="(msg, idx) in alertasAdvertencia" :key="'w'+idx">
					<i class="fa fa-warning"></i> {{ msg }}
				</div>

				<div class="calc-cubierta-section" v-if="pasoVista === 1">
					<h5><i class="fa fa-cube"></i> Perfil o aplicaci&oacute;n</h5>
					<div class="row">
						<div class="col-sm-6 m-b-sm">
							<div class="calc-perfil-card" :class="{ active: perfil === 'SSR' }" @click="elegirPerfil('SSR')">
								<i class="fa fa-th"></i>
								<strong>SSR-PLUS</strong>
								<small>Standing seam, trasl&uacute;cida 0.92 m</small>
							</div>
						</div>
						<div class="col-sm-6 m-b-sm">
							<div class="calc-perfil-card" :class="{ active: perfil === 'KR18' }" @click="elegirPerfil('KR18')">
								<i class="fa fa-th-large"></i>
								<strong>KR-18</strong>
								<small>L&aacute;mina 0.46 m</small>
							</div>
						</div>
						<div class="col-sm-6 m-b-sm">
							<div class="calc-perfil-card" :class="{ active: perfil === 'R101' }" @click="elegirPerfil('R101')">
								<i class="fa fa-square-o"></i>
								<strong>R-101 / RN-100</strong>
								<small>L&aacute;mina de 1.00 m</small>
							</div>
						</div>
					</div>

					<div class="form-group m-t-sm" v-if="perfil === 'KR18'">
						<label>Ancho de la trasl&uacute;cida</label>
						<div class="btn-group btn-group-justified">
							<a href="#" class="btn btn-default calc-toggle-btn" :class="{ active: kr_traslucida === 'AS' }" @click.prevent="kr_traslucida = 'AS'">
								Ancho sencillo
							</a>
							<a href="#" class="btn btn-default calc-toggle-btn" :class="{ active: kr_traslucida === 'DA' }" @click.prevent="kr_traslucida = 'DA'">
								Doble ancho
							</a>
						</div>
					</div>

					<div class="form-group m-b-none" v-if="tipo_producto">
						<label>Tipo de cubierta</label>
						<div class="btn-group btn-group-justified">
							<a href="#" class="btn btn-default calc-toggle-btn" :class="{ active: tipo_cubierta === '2' }" @click.prevent="setTipoCubierta('2')">
								<i class="fa fa-home"></i> Dos aguas
							</a>
							<a href="#" class="btn btn-default calc-toggle-btn" :class="{ active: tipo_cubierta === '1' }" @click.prevent="setTipoCubierta('1')">
								<i class="fa fa-building"></i> Un agua
							</a>
						</div>
						<p class="help-block m-b-none m-t-sm" v-if="productoCfg">
							Ancho &uacute;til: <strong>{{ productoCfg.anchoUtil }} m</strong> met&aacute;lica
							<span v-if="productoCfg.anchoTraslucida !== productoCfg.anchoUtil">
								/ <strong>{{ productoCfg.anchoTraslucida }} m</strong> trasl&uacute;cida
							</span>
						</p>
					</div>
				</div>

				<div class="calc-cubierta-section" id="calc-paso-medidas" v-if="pasoVista === 2">
					<h5><i class="fa fa-arrows-alt"></i> Medidas del techo</h5>
					<div class="form-group">
						<label>Ancho de cubierta</label>
						<div class="input-group">
							<input type="number" class="form-control text-right" v-model.number="largo" min="0" step="0.01" @input="calcular">
							<span class="input-group-addon">m</span>
						</div>
						<span class="help-block m-b-none">Longitud a la que se corta cada pieza, a lo largo del rollo.</span>
					</div>
					<div class="form-group">
						<label>Largo de cubierta</label>
						<div class="input-group">
							<input type="number" class="form-control text-right" v-model.number="profundidad" min="0" step="0.01" @input="calcular">
							<span class="input-group-addon">m</span>
						</div>
						<span class="help-block m-b-none">Luz a cubrir a lo ancho del rollo. En dos aguas, es <strong>un solo lado</strong>.</span>
					</div>
					<p class="help-block" v-if="esDosAguas">El largo de corte ser&aacute; la mitad del largo capturado &times; 1.02.</p>
					<p class="help-block" v-else>El largo de corte ser&aacute; el largo capturado &times; 1.02.</p>
					<calc-croquis v-if="tipo_cubierta" :croquis="croquis" :dos-aguas="esDosAguas" :medida-ancho="textoMedida(largo)" :medida-largo="textoMedida(profundidad)"></calc-croquis>
				</div>

				<div class="calc-cubierta-section" v-if="pasoVista === 3">
					<h5><i class="fa fa-sun-o"></i> Luz y estructura</h5>
					<div class="form-group">
						<label>L&iacute;neas de trasl&uacute;cida {{ esDosAguas ? 'por lado' : '' }}</label>
						<input type="number" class="form-control text-right" v-model.number="lineas_traslucida" min="0" step="1" @input="calcular">
						<span class="help-block m-b-none" v-if="tipo_producto === 'SSR'">En SSR-PLUS cada l&iacute;nea reemplaza el ancho de <strong>0.92 m</strong> (doble de la met&aacute;lica).</span>
						<span class="help-block m-b-none" v-else>Puede ser 0 si no lleva ventanas de luz.</span>
					</div>
					<div class="form-group m-b-none">
						<label>Separaci&oacute;n entre largueros</label>
						<div class="btn-group btn-group-justified" v-if="!separacionLibre">
							<a href="#" class="btn btn-default calc-toggle-btn" v-for="op in opcionesSeparacionFija" :key="op"
								:class="{ active: separacion_largueros === op }" @click.prevent="elegirSeparacion(op)">
								{{ op }} m
							</a>
						</div>
						<div class="input-group" v-else>
							<input type="number" class="form-control text-right" v-model="separacion_largueros"
								:min="esPanel ? 1 : 0.8" :max="esPanel ? 2 : 3" step="0.1" list="calc-sep-libre"
								:placeholder="esPanel ? '1.00 a 2.00' : '0.80 a 3.00'" @input="calcular">
							<span class="input-group-addon">m</span>
						</div>
						<datalist id="calc-sep-libre">
							<option v-for="op in opcionesSeparacionLibre" :key="op" :value="op"></option>
						</datalist>
						<span class="help-block m-b-none" v-if="!separacionLibre">
							Se usa para clips y sujetadores.
						</span>
						<span class="help-block m-b-none" v-else-if="esPanel">
							De 1.00 a 2.00 m (lista cada 10 cm o escr&iacute;belo). Se usa para clips y sujetadores.
						</span>
						<span class="help-block m-b-none" v-else>
							De 0.80 a 3.00 m (lista cada 10 cm o escr&iacute;belo). Se usa para sujetadores. R-101 / RN-100 no calcula clips.
						</span>
						<span class="text-danger" v-if="separacionLibre && separacion_largueros !== '' && !separacionValida">
							La separaci&oacute;n debe estar entre {{ esPanel ? '1.00 y 2.00' : '0.80 y 3.00' }} m.
						</span>
					</div>
				</div>

				<div class="calc-actions">
					<div>
						<button type="button" class="btn btn-white" v-if="pasoVista > 1" @click.prevent="atras">
							<i class="fa fa-arrow-left"></i> Atr&aacute;s
						</button>
						<button type="button" class="btn btn-white" @click.prevent="cargarEjemplo">
							<i class="fa fa-magic"></i> Ejemplo
						</button>
						<button type="button" class="btn btn-white" @click.prevent="limpiar">
							<i class="fa fa-eraser"></i> Limpiar
						</button>
					</div>
					<div>
						<button type="button" class="btn btn-primary" v-if="pasoVista === 1" @click.prevent="continuar" :disabled="!perfilListo">
							Continuar <i class="fa fa-arrow-right"></i>
						</button>
						<button type="button" class="btn btn-primary" v-if="pasoVista === 2" @click.prevent="continuar" :disabled="!medidasListas">
							Continuar <i class="fa fa-arrow-right"></i>
						</button>
						<button type="button" class="btn btn-primary" v-if="pasoVista === 3" @click.prevent="continuar" :disabled="!estructuraLista">
							Ver resultado <i class="fa fa-arrow-right"></i>
						</button>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="col-lg-12" id="calc-resultados" v-if="pasoVista === 4 && resultado">
			<div class="row m-b-sm">
				<div class="col-lg-3 col-md-6 col-sm-6 m-b-sm">
					<div class="calc-kpi">
						<span>&Aacute;rea</span>
						<strong>{{ formatNumber(resultado.area) }}</strong>
						<small>m&sup2;</small>
					</div>
				</div>
				<div class="col-lg-3 col-md-6 col-sm-6 m-b-sm">
					<div class="calc-kpi">
						<span>{{ esPanel ? 'L&aacute;minas comerciales' : 'Piezas totales' }}</span>
						<strong>{{ formatNumber(resultado.piezas_lamina_metalica, 0) }}</strong>
						<small v-if="esPanel">{{ formatNumber(resultado.piezas_colocadas, 0) }} piezas colocadas</small>
						<small v-else>{{ formatNumber(resultado.piezas_colocacion_ala, 0) }} {{ esDosAguas ? 'por lado' : 'en un agua' }}</small>
					</div>
				</div>
				<div class="col-lg-3 col-md-6 col-sm-6 m-b-sm">
					<div class="calc-kpi">
						<span>m&sup2; l&aacute;mina</span>
						<strong>{{ formatNumber(resultado.m2_lamina) }}</strong>
						<small>m&sup2;</small>
					</div>
				</div>
				<div class="col-lg-3 col-md-6 col-sm-6 m-b-sm">
					<div class="calc-kpi">
						<span>Largo de corte</span>
						<strong>{{ formatNumber(resultado.largo_pieza) }}</strong>
						<small>m</small>
					</div>
				</div>
			</div>

			<div class="ibox float-e-margins">
				<div class="ibox-title">
					<h5>Resultado para cotizar</h5>
					<div class="ibox-tools">
						<span class="label label-success">{{ resultado.etiqueta }}</span>
					</div>
				</div>
				<div class="ibox-content">
					<div class="calc-chips calc-no-print">
						<span class="calc-chip"><i class="fa fa-cube"></i> {{ nombrePerfil }}</span>
						<span class="calc-chip"><i class="fa fa-home"></i> {{ esDosAguas ? 'Dos aguas' : 'Un agua' }}</span>
						<span class="calc-chip"><i class="fa fa-arrows-h"></i> Ancho {{ formatNumber(largo) }} m</span>
						<span class="calc-chip"><i class="fa fa-arrows-v"></i> Largo {{ formatNumber(profundidad) }} m</span>
						<span class="calc-chip"><i class="fa fa-sun-o"></i> {{ formatNumber(lineas_traslucida, 0) }} l&iacute;neas</span>
						<span class="calc-chip" v-if="separacionValida"><i class="fa fa-minus"></i> Largueros {{ formatSep }} m</span>
					</div>

					<div class="btn-group m-b-md calc-no-print">
						<button type="button" class="btn btn-white btn-sm" @click.prevent="atras">
							<i class="fa fa-arrow-left"></i> Atr&aacute;s
						</button>
						<button type="button" class="btn btn-white btn-sm" @click.prevent="copiarResumen">
							<i class="fa fa-copy"></i> Copiar
						</button>
						<button type="button" class="btn btn-white btn-sm" @click.prevent="imprimirPdf">
							<i class="fa fa-file-pdf-o"></i> PDF
						</button>
						<button type="button" class="btn btn-white btn-sm" @click.prevent="limpiar">
							<i class="fa fa-eraser"></i> Limpiar
						</button>
					</div>

					<div class="row">
						<div class="col-lg-7">
							<div class="calc-section-lbl">L&aacute;mina met&aacute;lica / panel</div>
							<table class="calc-kv">
								<tbody>
									<tr v-if="esPanel">
										<td>L&aacute;minas comerciales a pedir</td>
										<td>{{ formatNumber(resultado.piezas_lamina_metalica, 0) }} de {{ formatNumber(resultado.stock_metal, 2) }} m</td>
									</tr>
									<tr v-if="esPanel">
										<td>Piezas colocadas</td>
										<td>{{ formatNumber(resultado.piezas_colocadas, 0) }} pzs</td>
									</tr>
									<tr v-if="esPanel">
										<td>Stock / traslape</td>
										<td>{{ formatNumber(resultado.stock_metal, 2) }} m / {{ formatNumber(resultado.traslape_metal, 2) }} m</td>
									</tr>
									<tr v-if="esPanel && resultado.motor_metal && resultado.motor_metal.resumen">
										<td>Remanente aprovechado / desperdicio</td>
										<td>{{ formatNumber(resultado.motor_metal.resumen.piezas_de_remanente, 0) }} pzs / {{ formatNumber(resultado.motor_metal.resumen.metros_desperdicio) }} m</td>
									</tr>
									<tr v-if="!esPanel">
										<td>Piezas por lado / total</td>
										<td>{{ formatNumber(resultado.piezas_colocacion_ala, 0) }} / {{ formatNumber(resultado.piezas_lamina_metalica, 0) }} pzs</td>
									</tr>
									<tr>
										<td>{{ esPanel ? 'Largo de cada fila' : 'Largo de cada pieza' }}</td>
										<td>{{ formatNumber(resultado.largo_pieza) }} m</td>
									</tr>
									<tr>
										<td>Metros lineales</td>
										<td>{{ formatNumber(resultado.ml_lamina) }} ml</td>
									</tr>
									<tr>
										<td>Metros cuadrados</td>
										<td>{{ formatNumber(resultado.m2_lamina) }} m&sup2;</td>
									</tr>
								</tbody>
							</table>

							<div class="calc-section-lbl">L&aacute;mina trasl&uacute;cida</div>
							<table class="calc-kv">
								<tbody>
									<tr>
										<td>Metros lineales</td>
										<td>{{ formatNumber(resultado.ml_traslucida) }} ml</td>
									</tr>
									<tr>
										<td>Metros cuadrados</td>
										<td>{{ formatNumber(resultado.m2_traslucida) }} m&sup2;</td>
									</tr>
								</tbody>
							</table>

							<div class="calc-section-lbl">Accesorios</div>
							<table class="calc-kv">
								<tbody>
									<tr>
										<td>Kits de closure</td>
										<td>{{ formatNumber(resultado.kits_closure, 0) }}</td>
									</tr>
									<tr v-if="resultado.clips !== null">
										<td>Clips de sujeci&oacute;n</td>
										<td>{{ formatNumber(resultado.clips, 0) }}</td>
									</tr>
									<tr v-if="resultado.pijas !== null">
										<td>Pijas para clips</td>
										<td>{{ formatNumber(resultado.pijas, 0) }}</td>
									</tr>
									<tr v-if="resultado.pijas_lamina_metalica !== null && resultado.pijas_lamina_metalica !== undefined">
										<td>Pijas para l&aacute;mina met&aacute;lica</td>
										<td>{{ formatNumber(resultado.pijas_lamina_metalica, 0) }}</td>
									</tr>
									<tr>
										<td>Canal&oacute;n</td>
										<td>{{ formatNumber(resultado.canalon) }} ml</td>
									</tr>
									<tr>
										<td>{{ resultado.etiqueta_caballete || 'Caballete' }}</td>
										<td>{{ formatNumber(resultado.caballete) }} ml</td>
									</tr>
									<tr>
										<td>Sujetadores para trasl&uacute;cida</td>
										<td>{{ formatNumber(resultado.sujetadores, 0) }}</td>
									</tr>
									<tr v-if="resultado.pijas_sujetadores !== null">
										<td>Pijas para sujetadores trasl&uacute;cida</td>
										<td>{{ formatNumber(resultado.pijas_sujetadores, 0) }}</td>
									</tr>
									<tr>
										<td>Pijas directas a trasl&uacute;cida</td>
										<td>{{ formatNumber(resultado.pijas_traslucida, 0) }}</td>
									</tr>
									<tr>
										<td>Selladores</td>
										<td>{{ formatNumber(resultado.selladores, 0) }}</td>
									</tr>
								</tbody>
							</table>

							<div class="calc-info-box" v-if="esPanel">
								<h5><i class="fa fa-info-circle"></i> Sugerencias de pijas</h5>
								<p>Solo informativo: no se calcula ni se incluye en la cotizaci&oacute;n. Elige el largo seg&uacute;n el espesor del panel.</p>
								<table class="calc-kv">
									<tbody>
										<tr>
											<td>Panel 1 1/2&quot;</td>
											<td>Pija 4&quot; o 5&quot;</td>
										</tr>
										<tr>
											<td>Panel 2&quot;</td>
											<td>Pija 5&quot;</td>
										</tr>
										<tr>
											<td>Panel 2 1/2&quot;</td>
											<td>Pija 6&quot;</td>
										</tr>
									</tbody>
								</table>
							</div>
						</div>
						<div class="col-lg-5">
							<div class="calc-croquis-sticky">
								<div class="calc-section-lbl">Croquis</div>
								<calc-croquis :croquis="croquis" :dos-aguas="esDosAguas" :medida-ancho="textoMedida(largo)" :medida-largo="textoMedida(profundidad)"></calc-croquis>
							</div>
						</div>
					</div>

					<div class="m-t-md calc-no-print">
						<a href="#" @click.prevent="mostrarDesglose = !mostrarDesglose">
							<i class="fa" :class="mostrarDesglose ? 'fa-chevron-down' : 'fa-chevron-right'"></i>
							Ver c&oacute;mo se calcul&oacute;
						</a>
						<ol class="m-t-sm" v-show="mostrarDesglose">
							<li v-for="(paso, idx) in resultado.desglose" :key="idx">{{ paso }}</li>
						</ol>
					</div>

					<p class="text-muted m-t-md m-b-none">
						<small>
							* Datos sugeridos para vendedores y clientes, r&eacute;plica del Excel resumido (factor 1.02 en largo de corte y 10% en trasl&uacute;cida).<br>
							* No se considera ning&uacute;n tipo de moldura de vista / remates.<br>
							* No incluye c&aacute;lculo de pijas LAP.<br>
							* Estos datos son solo para cubierta, no para faldones, fachadas y/o contrafachadas.
						</small>
					</p>
					<p class="text-danger m-t-sm m-b-none" style="font-weight:600;">
						<i class="fa fa-exclamation-circle"></i>
						Este c&aacute;lculo es solo una sugerencia de la cantidad de material que se ocupar&aacute;, en base en las dimensiones capturadas. No sustituye el proyecto ni el levantamiento real en obra.
					</p>
				</div>
			</div>
	</div>
</div>
