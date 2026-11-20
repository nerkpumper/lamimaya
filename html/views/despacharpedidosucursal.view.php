<?php
$titlePage = "Surtir Pedido";
$breadCum = "Producci&oacute;n/Surtir";
$_lugar = LUGAR_PRODUCCION_DESPACHARPEDIDO;

$_addHead="

 		<link href='".URL_BASE."assets/inspinia/css/plugins/footable/footable.core.css' rel='stylesheet'>
 		<style>
 			.debug-surtir{background:#000;color:#fff;padding:8px 10px;margin:8px 0;font-family:'Courier New',monospace;font-size:12px;border-radius:4px;border-left:4px solid #f39c12;}
 			.debug-surtir b{color:#fff;}
 			.debug-surtir .dv{color:#2ecc71;font-weight:bold;}
 			.debug-btn{display:inline-block;background:#000;color:#fff;font-family:'Courier New',monospace;font-size:11px;padding:1px 6px;margin:2px 4px 2px 0;border-radius:3px;border:1px solid #f39c12;vertical-align:middle;}
 			.debug-btn .dv{color:#2ecc71;font-weight:bold;}
 		</style>
 		";

$_addScript="

 		<script src=\"".URL_BASE."assets/inspinia/js/plugins/footable/footable.all.min.js\"></script>
 		";

$debugRenglones = true;

?>

<div v-show="debugSurtir" style="position: fixed; top: 60px; right: 10px; z-index: 9999; background:#000; color:#2ecc71; border:1px solid #2ecc71; padding:6px 10px; font-family:'Courier New',monospace; font-size:12px; border-radius:4px;">
	DEBUG SURTIR ACTIVO &mdash; en consola: app.debugSurtir = false
</div>


<!-- Modal Listado de Registros de Produccion -->
<div class="modal inmodal fade" id="modalRegistrosProduccion" tabindex="-1"
	role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal">
					<span aria-hidden="true">&times;</span><span class="sr-only">Close</span>
				</button>
				<h4 class="modal-title">Selecci&oacute;n de Registros de Producci&oacute;n</h4>				
			</div>
			<div class="modal-body">
				<div class="input-group m-b">
					<span class="input-group-addon"><i class="fa fa-search"></i></span>
					<input type="text" placeholder="Filtrar por # Rollo" v-model="rpFiltroNoRollo" class="form-control">
				</div>
				<div class="table-responsive">
					<table class="table table-stripped toggle-arrow-tiny" data-page-size="5">
						<thead>
							<tr>
								<th>Material</th>
								<th># Rollo</th>
								<th>Kilos</th>
								<th>Maquilados</th>
								<th>Almacen</th>
								<th>Seleccione </th>
							</tr>
						</thead>
						<tbody >
							<tr v-for="(rp, index) in rpRegistrosDeProduccionFiltered">
								<td><h3>{{rp.rollo}}</h3></td>
								<td><h3>{{rp.noRollo}}</h3></td>
								<td>{{rp.kilos}}</td>
								<td>{{rp.kilosMaquilados}}</td>
								<td>{{rp.almacen}}</td>
<td><span v-show="debugSurtir" class="debug-btn">L<?php echo __LINE__; ?> &rarr; <span class="dv">seleccionarRegistroProduccion</span></span><button v-show="rp.almacen != 'OBRA' && rp.idSucursal == idSucursal" @click.prevent="seleccionarRegistroProduccion(rp.idRegistroProduccion, rp.rpIdRemisionRollo, rp)" class="btn btn-primary btn-xs">Seleccionar<?php if ($debugRenglones && Permisos::userIsThisRol(Permisos::$rol_ROOT)): ?> {{rp.idRegistroProduccion}} <?php endif; ?></button></td>
							</tr>

						</tbody>
						<tfoot>
							<tr>
								<td colspan="7">
									<ul class="pagination pull-right"></ul>
								</td>
							</tr>
						</tfoot>
					</table>
				</div>

			</div>

			<div class="modal-footer">
				<button type="button" class="btn btn-white" data-dismiss="modal">Cerrar</button>
			</div>
		</div>
	</div>
</div>
<!-- Fin Modal Listado de Registros de Produccion -->


<div class="modal inmodal fade" id="modalNoRollos" tabindex="-1"
	role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal">
					<span aria-hidden="true">&times;</span><span class="sr-only">Close</span>
				</button>
				<h4 class="modal-title">Seleccione Numero de Rollo</h4>
				<small class="font-bold">{{ descripcionRollo }}</small>
			</div>
			<div class="modal-body">
				<div class="table-responsive">
					<table id="tblNoRollos"
						class="table table-stripped toggle-arrow-tiny" data-page-size="5">
						<thead>
							<tr>
								<th data-sort-ignore="true"># Rollo</th>
								<th data-sort-ignore="true" data-hide="phone">Remisi&oacute;n</th>
								<!-- 							<th data-sort-ignore="true" data-hide="phone">Disponible KG</th>							 -->
								<th data-sort-ignore="true" class="">Seleccione</th>
							</tr>
						</thead>
						<tbody id="tblNoRollosBody">


						</tbody>
						<tfoot>
							<tr>
								<td colspan="7">
									<ul class="pagination pull-right"></ul>
								</td>
							</tr>
						</tfoot>
					</table>
				</div>

			</div>

			<div class="modal-footer">
				<button type="button" class="btn btn-white" data-dismiss="modal">Cerrar</button>
			</div>
		</div>
	</div>
</div>

<div class="modal inmodal fade" id="modalStockNoRollos" tabindex="-1"
	role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal">
					<span aria-hidden="true">&times;</span><span class="sr-only">Close</span>
				</button>
				<h4 class="modal-title">Seleccione Stock Numero de Rollo</h4>
<!-- 				<small class="font-bold">{{ descripcionRollo }}</small> -->
			</div>
			<div class="modal-body">
				<div class="table-responsive">
					<table id="tblStockNoRollos"
						class="table table-stripped toggle-arrow-tiny" data-page-size="5">
						<thead>
							<tr>
								<th data-sort-ignore="true"># Rollo</th>
								<th data-sort-ignore="true">Existencia</th>
								<!-- 							<th data-sort-ignore="true" data-hide="phone">Disponible KG</th>							 -->
								<th data-sort-ignore="true" class="">Seleccione</th>
							</tr>
						</thead>
						<tbody id="tblStockNoRollosBody">


						</tbody>
						<tfoot>
							<tr>
								<td colspan="3">
									<ul class="pagination pull-right"></ul>
								</td>
							</tr>
						</tfoot>
					</table>
				</div>

			</div>

			<div class="modal-footer">
				<button type="button" class="btn btn-white" data-dismiss="modal">Cerrar</button>
			</div>
		</div>
	</div>
</div>

<div v-show="seleccionarPedido">
	<h2 class="m-l">No. Pedido:</h2>
	<div class="col-sm-3 m-b-xs">
	 	<div class="input-group">
	 		<input type="text" class="form-control input-lg"
	 		v-model="idPedido"
	 		v-on:keypress.enter="cargarDatosPedido"
			oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*)\./g, '$1');"
			maxlength='8'>
			<span class="input-group-btn">
				<span v-show="debugSurtir" class="debug-btn">L<?php echo __LINE__; ?> &rarr; <span class="dv">cargarDatosPedido</span></span><button @click.prevent="cargarDatosPedido"
					class="btn btn-primary btn-lg " type="button">
					<i class="fa fa-check"></i><span class="bold"></span>
				</button>
			</span>
	 	</div>
	 </div>



</div>

<div v-show="pedidoTerminado" id="secDespachado">
	<div class="text-center animated fadeInDown alert alert-success" >
        <h1 style="font-size: 70px; ">PEDIDO TERMINADO</h1>
        <h3 class="font-bold">El Pedido no puede Surtirse</h3>

        <div class="error-desc">
            El Pedido ya ha sido surtido y no puede volver a surtirse.
            <br/><a href="<?php  echo URL_BASE;?>pedidos" class="btn btn-primary m-t">Ir a Listado de Pedidos</a>
            <span v-show="debugSurtir" class="debug-btn">L<?php echo __LINE__; ?> &rarr; <span class="dv">seleccionarOtroPedido</span></span><button @click.prevent="seleccionarOtroPedido" class="btn btn-warning m-t">
	    			 Seleccionar otro Pedido
	    		</button>
	    		
	    	
	    		
	    		
        </div>
    </div>
</div>

<div v-show="pedidoNoProduccion" id="secNo">
	<div class="text-center animated fadeInDown alert alert-danger" >
        <h1 style="font-size: 70px; ">PEDIDO {{ pedidoEstado }}</h1>
        <h3 class="font-bold">El Pedido debe estar en estatus de Producci&oacute;n para poder surtirlo.</h3>

        <div class="error-desc">
            El Pedido ya ha sido surtido y no puede volver a surtirse.
            <br/><a href="<?php  echo URL_BASE;?>pedidos" class="btn btn-danger m-t">Ir a Listado de Pedidos</a>
            <span v-show="debugSurtir" class="debug-btn">L<?php echo __LINE__; ?> &rarr; <span class="dv">seleccionarOtroPedido</span></span><button @click.prevent="seleccionarOtroPedido" class="btn btn-warning m-t">
	    			 Seleccionar otro Pedido
	    		</button>
	    		
	    	
        </div>
    </div>
</div>

<div v-show="pedidoProduccion" id="secPedido">
	<div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
		<div class="ibox">
	    	<div class="ibox-content">
	    		<span v-show="debugSurtir" class="debug-btn">L<?php echo __LINE__; ?> &rarr; <span class="dv">seleccionarOtroPedido</span></span><button @click.prevent="seleccionarOtroPedido" class="btn btn-warning btn-sm">
	    			<i class="fa fa-angle-double-left"></i> Seleccionar otro Pedido
	    		</button>
	    		<span v-show="debugSurtir" class="debug-btn">L<?php echo __LINE__; ?> &rarr; <span class="dv">cargarDatosPedido</span></span><button @click.prevent="cargarDatosPedido" class="btn btn-primary btn-sm pull-right">
	    			 <i class="fa fa-refresh"></i>
	    		</button>
	    		<hr>
	    		<h2>Pedido <strong class="pull-right" style="font-size: 38px;">{{ idPedido }}</strong></h2>
				<hr>
				<div v-for="(pd, index) in pedidoDetalle" >
					<a href="#" class="product-name">{{ pd.codigo }}</a>
					<div class=" m-t-xs">
						<span class="h4 bagde badge-info m-r">{{ pd.partida }} </span> {{ pd.fullName }} <span v-show="pd.ml > 0 &&  pd.shortUnidad == 'ML'">[{{ pd.ml}} ML]</span>
					</div>
					<div class="small m-t-xs">
						<i>
							{{ pd.unidad }}
						</i>

					</div>
					
<!-- 					<address> -->
						<h2><small>A surtir: </small><span class="text-success">{{ pd.colocaCantidad }}</span><small> pzas. de </small><span class="text-success">{{ pd.sucursalNombre }}</span></h2>	                		                                        	                                        
<!-- 					</address> -->
					
					<div v-show="debugSurtir" class="debug-surtir">
						<b>Notas del renglón</b><br>
						<span>pd.isParcial</span> = <span class="dv">{{ pd.isParcial }}</span> &rarr; nota "complemento en otra sucursal"<br>
						<span>pd.ml</span> = <span class="dv">{{ pd.ml }}</span>, <span>pedidoRecogeEntrega</span> = <span class="dv">{{ pedidoRecogeEntrega }}</span> &rarr; nota "Registro de Producci&oacute;n" si ML &gt; 12.2 y OBRA
					</div>

					<i v-show="pd.isParcial == 'SI' || debugSurtir">"Esta Partida tiene un complemento que se surtir&aacute; en otra sucursal"</i>
					
					<h5 v-show="(pd.ml > 12.2 && pedidoRecogeEntrega == 'OBRA') || debugSurtir" class="text-info">Este Producto se surte mediante un Registro de Producci&oacute;n</h5>
					
					<?php 
    					if (Permisos::userIsThisRol(Permisos::$rol_ROOT))
    					{
    					 echo "<br>";
    					 echo "idProducto {{ pd.idProducto}}";
    					 echo "<br>";
    					}
					
					?>
					
					<div v-show="debugSurtir" class="debug-surtir">
						<b>Acci&oacute;n del rengl&oacute;n (Surtir directo vs Surtir de Stock)</b><br>
						<span>pd.shortUnidad</span> = <span class="dv">{{ pd.shortUnidad }}</span> &nbsp;
						<span>pd.idrollo</span> = <span class="dv">{{ pd.idrollo }}</span> &nbsp;
						<span>pd.codigo</span> = <span class="dv">{{ pd.codigo }}</span><br>
						v-if: pd.shortUnidad == 'PZA' || (pd.shortUnidad == 'ML' &amp;&amp; pd.idrollo == 1) || pd.codigo == 'MOL' || pd.codigo == 'MAQ'
					</div>
					<div v-if="pd.despachado == 'SI' || debugSurtir" class="pull-right text-navy">
					    <h4>Producto Surtido <span v-show="debugSurtir" class="debug-btn">L<?php echo __LINE__; ?> &rarr; <span class="dv">viewDespachoPedidoDetalle</span></span><button class="btn btn-info" @click.prevent="viewDespachoPedidoDetalle(index)"><i class="fa fa-eye"></i></button> </h4>

					</div>
					<div v-if="pd.despachado != 'SI' || debugSurtir" class="m-t text-right">

						<div v-if="!pd.despachando || debugSurtir">
							<div v-if="pd.shortUnidad == 'PZA'  || (pd.shortUnidad == 'ML' && pd.idrollo == 1) || pd.codigo == 'MOL' || pd.codigo == 'MAQ' || debugSurtir">
								<span v-show="debugSurtir" class="debug-btn">L<?php echo __LINE__; ?> &rarr; <span class="dv">despacharPedidoDetalle</span></span><button  @click.prevent="despacharPedidoDetalle(index)" class="btn btn-md btn-primary">Surtir <i
										class="fa fa-flag-checkered"></i>
								</button>
							</div>
							<div v-if="!(pd.shortUnidad == 'PZA'  || (pd.shortUnidad == 'ML' && pd.idrollo == 1) || pd.codigo == 'MOL' || pd.codigo == 'MAQ') || debugSurtir">
								<h5 class="text-info">Este Producto se surte mediante un Registro de Producci&oacute;n</h5>
								<span v-show="debugSurtir" class="debug-btn">L<?php echo __LINE__; ?> &rarr; <span class="dv">despacharPedidoRPDeStock</span></span><button  @click.prevent="despacharPedidoRPDeStock(index)" class="btn btn-md btn-success">Surtir de Stock <i
										class="fa fa-flag-checkered"></i>
								</button>
								
							</div>

						</div>
						<div v-if="pd.despachando || debugSurtir">
							<h3>Surtiendo...</h3>
						</div>
					</div>

					<div class="clearfix"></div>
					<hr />
				</div>




			</div>	
	    </div>
	</div>
	<div class="col-lg-8 col-md-8 col-sm-12 col-xs-12">
		<div class="ibox">
	    	<div class="ibox-content">
	    		<h4>Surtiendo</h4>
	    		<hr>
	    		<div v-show="despachandoAlgo">
	    			<div class="row">
	    					<?php if ($debugRenglones && Permisos::userIsThisRol(Permisos::$rol_ROOT))  echo "row: {".__LINE__."}"; ?>
<!-- 	    				<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12"> -->
<!-- 		    				<h1 class="text-navy">{{ proCodigo }}</h2> -->
<!-- 		    			</div> -->
		    			<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
		    				<h2 style="padding-top: 5px;"><span class="h2 bagde badge-info m-r">{{ detPartida }} </span> <span class='text-navy' style="font-size: 28px;">{{ proCodigo }}</span> {{ proFullname }} <span v-show="detCantidadReal > 0 && proShortUnidad == 'ML'">[{{ detCantidadReal}} ML]</span></h3>
		    			</div>
	    			</div>
	    			<div v-show="debugSurtir" class="debug-surtir">
	    				<b>ALERTA "Se descontar&aacute;n {{ queSeSaca }} de {{ deDondeSeSaca }}"</b><br>
	    				<span>detProductoDetalleDespachado</span> = <span class="dv">{{ detProductoDetalleDespachado }}</span> &nbsp;
	    				<span>totalPorDespachar</span> = <span class="dv">{{ totalPorDespachar }}</span> &nbsp;
	    				<span>isMoldura</span> = <span class="dv">{{ isMoldura }}</span> &nbsp;
	    				<span>isMaquilaMoldura</span> = <span class="dv">{{ isMaquilaMoldura }}</span><br>
	    				v-if: !detProductoDetalleDespachado &amp;&amp; totalPorDespachar &gt; 0 &amp;&amp; !isMoldura &amp;&amp; !isMaquilaMoldura
	    			</div>
	    			<div v-if="(!detProductoDetalleDespachado && totalPorDespachar > 0 && !isMoldura && !isMaquilaMoldura) || debugSurtir" class="alert alert-info">
	    					<?php if ($debugRenglones && Permisos::userIsThisRol(Permisos::$rol_ROOT))  echo "row: {".__LINE__."}"; ?>
                        Se descontar&aacute;n <strong>{{ queSeSaca }} </strong> de <strong>{{ deDondeSeSaca }} </strong> para este producto.
                    </div>
                    
                    <div v-show="debugSurtir" class="debug-surtir">
	    				<b>ALERTA "Molduras se surten a partir de L&aacute;minas Lisas"</b><br>
	    				<span>detProductoDetalleDespachado</span> = <span class="dv">{{ detProductoDetalleDespachado }}</span> &nbsp;
	    				<span>totalPorDespachar</span> = <span class="dv">{{ totalPorDespachar }}</span> &nbsp;
	    				<span>isMoldura</span> = <span class="dv">{{ isMoldura }}</span> &nbsp;
	    				<span>isMaquilaMoldura</span> = <span class="dv">{{ isMaquilaMoldura }}</span> &nbsp;
	    				<span>molIsScrap</span> = <span class="dv">{{ molIsScrap }}</span><br>
	    				v-if: !detProductoDetalleDespachado &amp;&amp; totalPorDespachar &gt; 0 &amp;&amp; isMoldura &amp;&amp; !isMaquilaMoldura &amp;&amp; !molIsScrap
	    			</div>
                    <div v-if="(!detProductoDetalleDespachado && totalPorDespachar > 0 && isMoldura && !isMaquilaMoldura && !molIsScrap) || debugSurtir" class="alert alert-info">
                        	<?php if ($debugRenglones && Permisos::userIsThisRol(Permisos::$rol_ROOT))  echo "row: {".__LINE__."}"; ?>
                        Las <strong>Molduras</strong> se surten a partir de <strong>L&aacute;minas Lisas del Calibre, Material y Pies</strong> que se ha especificado. As&iacute; mismo, pueden ser desarrolladas mediante <strong>Scrap</strong> . 
                    </div>
                    
                    <div v-show="debugSurtir" class="debug-surtir">
	    				<b>ALERTA "Molduras solo de Scrap"</b><br>
	    				<span>detProductoDetalleDespachado</span> = <span class="dv">{{ detProductoDetalleDespachado }}</span> &nbsp;
	    				<span>totalPorDespachar</span> = <span class="dv">{{ totalPorDespachar }}</span> &nbsp;
	    				<span>isMoldura</span> = <span class="dv">{{ isMoldura }}</span> &nbsp;
	    				<span>isMaquilaMoldura</span> = <span class="dv">{{ isMaquilaMoldura }}</span> &nbsp;
	    				<span>molIsScrap</span> = <span class="dv">{{ molIsScrap }}</span><br>
	    				v-if: !detProductoDetalleDespachado &amp;&amp; totalPorDespachar &gt; 0 &amp;&amp; isMoldura &amp;&amp; !isMaquilaMoldura &amp;&amp; molIsScrap
	    			</div>
                    <div v-if="(!detProductoDetalleDespachado && totalPorDespachar > 0 && isMoldura && !isMaquilaMoldura && molIsScrap) || debugSurtir" class="alert alert-info">
                        	<?php if ($debugRenglones && Permisos::userIsThisRol(Permisos::$rol_ROOT))  echo "row: {".__LINE__."}"; ?>
                        Estas <strong>Molduras</strong> se realizan solo de <strong>Scrap</strong> . 
                    </div>
                    
                    <div v-show="debugSurtir" class="debug-surtir">
	    				<b>ALERTA "Maquilas NO se surten, solo se marcan Realizadas"</b><br>
	    				<span>detProductoDetalleDespachado</span> = <span class="dv">{{ detProductoDetalleDespachado }}</span> &nbsp;
	    				<span>totalPorDespachar</span> = <span class="dv">{{ totalPorDespachar }}</span> &nbsp;
	    				<span>isMoldura</span> = <span class="dv">{{ isMoldura }}</span> &nbsp;
	    				<span>isMaquilaMoldura</span> = <span class="dv">{{ isMaquilaMoldura }}</span><br>
	    				v-if: !detProductoDetalleDespachado &amp;&amp; totalPorDespachar &gt; 0 &amp;&amp; !isMoldura &amp;&amp; isMaquilaMoldura
	    			</div>
                    <div v-if="(!detProductoDetalleDespachado && totalPorDespachar > 0 && !isMoldura && isMaquilaMoldura) || debugSurtir" class="alert alert-info">
                        	<?php if ($debugRenglones && Permisos::userIsThisRol(Permisos::$rol_ROOT))  echo "row: {".__LINE__."}"; ?>
                        Las <strong>Maquilas NO</strong> se surten, solo se marcan como <strong> Realizadas</strong> . 
                    </div>

<!-- 					Total a Surtir y surdito a nivel renglon -->
	    			<div class="row m-t">
	    					<?php if ($debugRenglones && Permisos::userIsThisRol(Permisos::$rol_ROOT))  echo "row: {".__LINE__."}"; ?>
	    				<div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
	    					<h4>	<span v-if="deDondeSeSaca == 'ROLLO'">estimada</span> a Surtir TOTAL:&nbsp;<strong style="font-size: 24px;"> {{ totalExplotar }}</strong></h4>
	    					<!-- <h4>Cantidad <span v-if="deDondeSeSaca == 'ROLLO'">estimada</span> a despachar:&nbsp;<strong style="font-size: 24px;"> {{ detPartida }}</strong></h4>-->

	    				</div>
	    				<div v-show="debugSurtir" class="debug-surtir">
	    					<b>Columna "Cantidad real Surtida" (total rengl&oacute;n)</b><br>
	    					<span>deDondeSeSaca</span> = <span class="dv">{{ deDondeSeSaca }}</span><br>
	    					v-if: deDondeSeSaca == 'INVENTARIO'
	    				</div>
	    				<div v-if="deDondeSeSaca == 'INVENTARIO' || debugSurtir" class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
	    					<h4>Cantidad <span v-if="deDondeSeSaca == 'ROLLO'">real</span> Surtida:&nbsp;<strong style="font-size: 24px;"> {{ explotadoReal  }}</strong></h4>
	    				</div>
	    			</div>	    			
	    			
	    			<div v-show="debugSurtir" class="debug-surtir">
	    				<b>Historial de remisi&oacute;n</b><br>
	    				<span>remisionHistorial</span> = <span class="dv">{{ remisionHistorial }}</span><br>
	    				v-if: remisionHistorial
	    			</div>
	    			<div v-if="remisionHistorial || debugSurtir" class="row">
	    				<div v-html="remisionHistorial" class="well">

	    				</div>
	    			</div>
	    			
<!-- 					Total a Surtir y surdito a nivel sucursal-->
					
					
					<div class="panel panel-info">
                    	<div class="panel-heading">
                    		<?php if ($debugRenglones && Permisos::userIsThisRol(Permisos::$rol_ROOT))  echo "row: {".__LINE__."}"; ?>
                        	<h2>{{ sucursalNombre }}</h2>
                        </div>
                        <div class="panel-body">
                        	<?php if ($debugRenglones && Permisos::userIsThisRol(Permisos::$rol_ROOT))  echo "row: {".__LINE__."}"; ?>
                        	<div class="row m-t">
        	    				<div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
        	    					<h4>Cantidad <span v-if="deDondeSeSaca == 'ROLLO'">estimada</span> a Surtir:&nbsp;<strong style="font-size: 24px;"> {{ colocaCantidad }}</strong></h4>
        	    					<!-- <h4>Cantidad <span v-if="deDondeSeSaca == 'ROLLO'">estimada</span> a despachar:&nbsp;<strong style="font-size: 24px;"> {{ detPartida }}</strong></h4>-->
        
        	    				</div>
        	    				<div v-show="debugSurtir" class="debug-surtir">
        	    					<b>Columna "Cantidad real Surtida" (sucursal)</b><br>
        	    					<span>deDondeSeSaca</span> = <span class="dv">{{ deDondeSeSaca }}</span><br>
        	    					v-if: deDondeSeSaca == 'INVENTARIO'
        	    				</div>
        	    				<div v-if="deDondeSeSaca == 'INVENTARIO' || debugSurtir" class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
        	    					<h4>Cantidad <span v-if="deDondeSeSaca == 'ROLLO'">real</span> Surtida:&nbsp;<strong style="font-size: 24px;"> {{ colocaCantidadSurtida  }}</strong></h4>
        	    				</div>
        	    			</div>
                        </div>
                    </div>
					
					
	    			

	    			

<!-- 	    			SACAR DE ROLLOS -->
<!-- 					en INC manda llamar darSalidaARollo y usa ModeloInvzmovrollo -->
	    			<div v-show="debugSurtir" class="debug-surtir">
	    				<b>BLOQUE: SACAR DE ROLLOS (Seleccionar No Rollo / remisi&oacute;n)</b><br>
	    				<span>deDondeSeSaca</span> = <span class="dv">{{ deDondeSeSaca }}</span> &nbsp;
	    				<span>detProductoDetalleDespachado</span> = <span class="dv">{{ detProductoDetalleDespachado }}</span> &nbsp;
	    				<span>totalPorDespachar</span> = <span class="dv">{{ totalPorDespachar }}</span><br>
	    				v-if: deDondeSeSaca == 'ROLLO' &amp;&amp; !detProductoDetalleDespachado &amp;&amp; totalPorDespachar &gt; 0
	    			</div>
	    			<div v-if="(deDondeSeSaca == 'ROLLO' && !detProductoDetalleDespachado && totalPorDespachar > 0) || debugSurtir">
	    				<hr>
	    				<?php if ($debugRenglones && Permisos::userIsThisRol(Permisos::$rol_ROOT))  echo "row: {".__LINE__."}"; ?>
	    				<span v-show="debugSurtir" class="debug-btn">L<?php echo __LINE__; ?> &rarr; <span class="dv">showModalNoRollos</span></span><button type="button" class="btn btn-primary m-b" @click.prevent="showModalNoRollos">
<!-- 	    				 data-toggle="modal" data-target="#modalNoRollos" -->
                            Seleccionar No Rollo
                        </button>
                        <div class="row">
                        		<?php if ($debugRenglones && Permisos::userIsThisRol(Permisos::$rol_ROOT))  echo "row: {".__LINE__."}"; ?>
                        	<div class="col-lg-3 col-md-6 col-sm-12 col-xs-12">
								<div class="form-group">
									<label class="control-label" for="remision">Remisi&oacute;n</label>
									<h4><strong style="font-size: 24px;">{{ remisionRemision }}</strong></h4>
								</div>
							</div>
							<div class="col-lg-3 col-md-6 col-sm-12 col-xs-12">
								<div class="form-group">
									<label class="control-label" for="remision"># Rollo</label>
									<h4><strong style="font-size: 24px;">{{ remisionNoRollo }}</strong></h4>
								</div>
							</div>
							<div class="col-lg-3 col-md-6 col-sm-12 col-xs-12">
								<div class="form-group">
									<label class="control-label" for="remision">Existencia</label>
									<h4><strong style="font-size: 24px;">{{ remisionExistencia }}</strong></h4>
								</div>
							</div>
							<div v-show="debugSurtir" class="debug-surtir">
								<b>Campo Cantidad de remisi&oacute;n de rollo</b><br>
								<span>remisionNoRollo</span> = <span class="dv">{{ remisionNoRollo }}</span> &nbsp;
								<span>totalPorDespachar</span> = <span class="dv">{{ totalPorDespachar }}</span><br>
								v-if: remisionNoRollo != ''
							</div>
							<div v-if="remisionNoRollo != '' || debugSurtir" class="col-lg-3 col-md-6 col-sm-12 col-xs-12">
								<div class="form-group">
									<label class="control-label" for="remision">Cantidad</label>
									<input v-model="remisionCantidadSacar" type="text" class="form-control text-right" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" maxlength='8'>
									<label class="control-label" for="remision">Por Surtir: {{ totalPorDespachar }}</label>
								</div>
							</div>
<!--                         	<div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                        		<h4>Remisi&oacute;n: <strong style="font-size: 24px;"> {{ remisionRemision }}</strong></h4>-->
<!--                         	</div> -->
<!--                         	<div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                        		<h4># Rollo: <strong style="font-size: 24px;"> {{ remisionNoRollo }}</strong></h4>-->
<!--                         	</div> -->
<!--                         	<div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                        		<h4>Existencia: <strong style="font-size: 24px;"> {{ remisionExistencia }}</strong></h4>-->
<!--                         	</div> -->
                        </div>
                        <div v-show="debugSurtir" class="debug-surtir">
                        	<b>Bot&oacute;n "Descontar de Rollo"</b><br>
                        	<span>remisionNoRollo</span> = <span class="dv">{{ remisionNoRollo }}</span><br>
                        	v-if: remisionNoRollo != ''
                        </div>
                        <div v-if="remisionNoRollo != '' || debugSurtir" class="row">
                        		<?php if ($debugRenglones && Permisos::userIsThisRol(Permisos::$rol_ROOT))  echo "row: {".__LINE__."}"; ?>
                        	<div class="col-lg12 col-md-12 col-sm-12 col-xs-12">
                        		<span v-show="debugSurtir" class="debug-btn">L<?php echo __LINE__; ?> &rarr; <span class="dv">descontarDeRollo</span></span><button class="btn btn-primary pull-right" @click.prevent="descontarDeRollo">Descontar de Rollo</button>
                        	</div>
                        </div>
<!--                         <div class="row"> -->
<!--                         	<div class="col-lg-2 col-md-2 col-sm-12 col-xs-12">                        		 -->
<!--                         		<h4>Cantidad:</h4>        -->
<!--                         	</div> -->
<!--                         	<div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">                 		 -->
<!--                         		<input type="text" class="form-control " oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" maxlength='8'> -->

<!--                         	</div> -->
<!--                         </div>	    					    				 -->
	    			</div>

<!-- 	    			FIN SACAR DE ROLLOS -->

<!-- 	    			SACAR DE INVENTARIO -->

	    			<div v-show="debugSurtir" class="debug-surtir">
	    				<b>BLOQUE: SACAR DE INVENTARIO</b><br>
	    				<span>deDondeSeSaca</span> = <span class="dv">{{ deDondeSeSaca }}</span> &nbsp;
	    				<span>detProductoDetalleDespachado</span> = <span class="dv">{{ detProductoDetalleDespachado }}</span> &nbsp;
	    				<span>totalPorDespachar</span> = <span class="dv">{{ totalPorDespachar }}</span><br>
	    				v-if: deDondeSeSaca == 'INVENTARIO' &amp;&amp; !detProductoDetalleDespachado &amp;&amp; totalPorDespachar &gt; 0
	    			</div>
	    			<div v-if="(deDondeSeSaca == 'INVENTARIO' && !detProductoDetalleDespachado && totalPorDespachar > 0) || debugSurtir">
	    				<hr>
	    					<?php if ($debugRenglones && Permisos::userIsThisRol(Permisos::$rol_ROOT))  echo "row: {".__LINE__."}"; ?>
	    					
	    				<div v-show="debugSurtir" class="debug-surtir">
	    					<b>Panel "Surtir Mercanc&iacute;a de Inventario"</b><br>
	    					<span>isMaquilaMoldura</span> = <span class="dv">{{ isMaquilaMoldura }}</span> &nbsp;
	    					<span>molIsScrap</span> = <span class="dv">{{ molIsScrap }}</span><br>
	    					v-show: !isMaquilaMoldura &amp;&amp; !molIsScrap
	    				</div>
	    				<div v-show="(!isMaquilaMoldura && !molIsScrap) || debugSurtir" class="panel panel-info">
                        	<div class="panel-heading">
                        		<?php if ($debugRenglones && Permisos::userIsThisRol(Permisos::$rol_ROOT))  echo "row: {".__LINE__."}"; ?>
                            	<h3>Surtir Mercancia de Inventario</h3>
                            </div>
                            <div class="panel-body">
                            	<div v-show="debugSurtir" class="debug-surtir">
                            		<b>ALERTA "No existe Producto LISA para descontar, solo Scrap"</b><br>
                            		<span>molIsScrap</span> = <span class="dv">{{ molIsScrap }}</span> &nbsp;
                            		<span>detProductoDetalleDespachado</span> = <span class="dv">{{ detProductoDetalleDespachado }}</span> &nbsp;
                            		<span>totalPorDespachar</span> = <span class="dv">{{ totalPorDespachar }}</span> &nbsp;
                            		<span>isMoldura</span> = <span class="dv">{{ isMoldura }}</span> &nbsp;
                            		<span>isMaquilaMoldura</span> = <span class="dv">{{ isMaquilaMoldura }}</span> &nbsp;
                            		<span>molIdProductoLisa</span> = <span class="dv">{{ molIdProductoLisa }}</span><br>
                            		v-if: !molIsScrap &amp;&amp; !detProductoDetalleDespachado &amp;&amp; totalPorDespachar &gt; 0 &amp;&amp; isMoldura &amp;&amp; !isMaquilaMoldura &amp;&amp; molIdProductoLisa == 0
                            	</div>
                            	<div v-if="(!molIsScrap && !detProductoDetalleDespachado && totalPorDespachar > 0 && isMoldura && !isMaquilaMoldura && molIdProductoLisa == 0) || debugSurtir" class="alert alert-warning">
                                    	<?php if ($debugRenglones && Permisos::userIsThisRol(Permisos::$rol_ROOT))  echo "row: {".__LINE__."}"; ?>
                                    No existe un Producto de Aplicaci&oacute;n LISA, con las especificaciones de la Moldura para descontar, solo podr&aacute; Surtir indicando que tom&oacute; <strong> Scrap</strong>.
                                </div>
        	    				
        <!-- 	    				<button v-show="!isMoldura && !isMaquilaMoldura" type="button" class="btn btn-primary m-b" @click.prevent="showModalStockNoRollos"> -->
        <!-- 	    				 data-toggle="modal" data-target="#modalNoRollos" -->
        <!--                             Seleccionar Stock -->
        <!--                         </button> -->
                                
        
        <!-- 						O P C I O N   S U R T I R -->
        <!-- 						en INC manda llamar cargarStockNoRollos, ahorita lee de invmzstocknorollos, hay que -->
        <!-- 						leer el inventariosucursal para el idproducto de la molIdProductoLisa -->
                                <div v-show="debugSurtir" class="debug-surtir">
                                	<b>Sub-panel "L&aacute;mina a Utilizar"</b><br>
                                	<span>isMoldura</span> = <span class="dv">{{ isMoldura }}</span> &nbsp;
                                	<span>molIdProductoLisa</span> = <span class="dv">{{ molIdProductoLisa }}</span><br>
                                	v-show: isMoldura &amp;&amp; molIdProductoLisa != 0
                                </div>
                                <div v-show="(isMoldura && molIdProductoLisa != 0) || debugSurtir">
                                
                                	
                                	<h3>L&aacute;mina a Utilizar</h3>
                                	<div class="row">
                                		<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                		    				<h2 style="padding-top: 5px;"><span class='text-navy' style="font-size: 24px;">{{ molCodigoLisa }}</span> {{ molDescripcionLisa }}</h3>
                		    			</div>
                                	</div>
                                	<div class="row">
                                		<span v-show="debugSurtir" class="debug-btn">L<?php echo __LINE__; ?> &rarr; <span class="dv">showModalStockNoRollosParaMoldura</span></span><button v-show="(isMoldura && false) || debugSurtir" type="button" class="btn btn-primary m-b" @click.prevent="showModalStockNoRollosParaMoldura">
                <!-- 	    				 data-toggle="modal" data-target="#modalNoRollos" -->
                                            Seleccionar Stock de L&aacute;mina Lisa
                                        </button>
                                	</div>
                                	<hr>
                                    
                                </div>
                                
        <!-- 						O P C I O N   S U R T I R -->
                                
                                <div v-show="debugSurtir" class="debug-surtir">
                                	<b>Fila de captura (Sucursal / Existencia / Cantidad)</b><br>
                                	<span>isMoldura</span> = <span class="dv">{{ isMoldura }}</span> &nbsp;
                                	<span>isMaquilaMoldura</span> = <span class="dv">{{ isMaquilaMoldura }}</span> &nbsp;
                                	<span>molIdProductoLisa</span> = <span class="dv">{{ molIdProductoLisa }}</span><br>
                                	v-show: (!isMoldura &amp;&amp; !isMaquilaMoldura) || (isMoldura &amp;&amp; molIdProductoLisa != 0)
                                </div>
                                <div  v-show="((!isMoldura && !isMaquilaMoldura) || (isMoldura && molIdProductoLisa != 0)) || debugSurtir"  class="row">
                                		<?php if ($debugRenglones && Permisos::userIsThisRol(Permisos::$rol_ROOT))  echo "row: {".__LINE__."}"; ?>
        							<div class="col-lg-4 col-md-6 col-sm-12 col-xs-12">
        								<div class="form-group">
        									<label class="control-label" for="remision">Sucursal</label>
        									<h4><strong style="font-size: 24px;">{{ sucursalNombre }}</strong></h4>
        								</div>
        							</div>
        							<div class="col-lg-2 col-md-6 col-sm-12 col-xs-12">
        								<div class="form-group">
        									<label class="control-label" for="remision">Existencia</label>
        									<h4><strong style="font-size: 24px;">{{ sucursalExistencia }}</strong></h4>
        								</div>	
        							</div>
        							<div v-show="debugSurtir" class="debug-surtir">
        								<b>Campo "Cantidad / L&aacute;minas a Tomar"</b><br>
        								<span>sucursalExistencia</span> = <span class="dv">{{ sucursalExistencia }}</span> &nbsp;
        								<span>isMoldura</span> = <span class="dv">{{ isMoldura }}</span> &nbsp;
        								<span>molLaminasATomar</span> = <span class="dv">{{ molLaminasATomar }}</span> &nbsp;
        								<span>totalPorDespachar</span> = <span class="dv">{{ totalPorDespachar }}</span><br>
        								v-if: sucursalExistencia &gt; 0
        							</div>
        							<div v-if="sucursalExistencia > 0 || debugSurtir" class="col-lg-3 col-md-6 col-sm-12 col-xs-12">
        								<?php if ($debugRenglones && Permisos::userIsThisRol(Permisos::$rol_ROOT))  echo "row: {".__LINE__."}"; ?>
        								<div class="form-group">
        									<label class="control-label" for="remision"><span v-show="!isMoldura">Cantidad</span><span v-show="isMoldura">L&aacute;minas a Tomar</span></label>
        									<input v-model="sucursalCantidadSacar" type="text" class="form-control text-right" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" maxlength='8'>
        									<label v-show="isMoldura && molLaminasATomar > 0" class="control-label" for="remision">Se deben utilizar: {{ molLaminasATomar }}</label>
        									<label v-show="!isMoldura" class="control-label" for="remision">Por Surtir: {{ totalPorDespachar }}</label>
        								</div>
        							</div>
        							<div v-show="debugSurtir" class="debug-surtir">
        								<b>Campo "Molduras A Surtir"</b><br>
        								<span>sucursalExistencia</span> = <span class="dv">{{ sucursalExistencia }}</span> &nbsp;
        								<span>isMoldura</span> = <span class="dv">{{ isMoldura }}</span> &nbsp;
        								<span>totalPorDespachar</span> = <span class="dv">{{ totalPorDespachar }}</span><br>
        								v-if: sucursalExistencia &gt; 0 &amp;&amp; isMoldura
        							</div>
        							<div v-if="(sucursalExistencia > 0 && isMoldura) || debugSurtir" class="col-lg-3 col-md-6 col-sm-12 col-xs-12">
        								<?php if ($debugRenglones && Permisos::userIsThisRol(Permisos::$rol_ROOT))  echo "row: {".__LINE__."}"; ?>
        								<div class="form-group">
        									<label class="control-label" for="remision">Molduras A Surtir</label>
        									<input v-model="molCantidadSurtir" type="text" class="form-control text-right" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*)\./g, '$1');" maxlength='8'>
        									<label class="control-label" for="remision">Por Surtir: {{ totalPorDespachar }}</label>
        								</div>
        							</div>
        <!--                         	<div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                                		<h4>Remisi&oacute;n: <strong style="font-size: 24px;"> {{ remisionRemision }}</strong></h4>-->
        <!--                         	</div> -->
        <!--                         	<div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                                		<h4># Rollo: <strong style="font-size: 24px;"> {{ remisionNoRollo }}</strong></h4>-->
        <!--                         	</div> -->
        <!--                         	<div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                                		<h4>Existencia: <strong style="font-size: 24px;"> {{ remisionExistencia }}</strong></h4>-->
        <!--                         	</div> -->
                                </div>
                                
                                
        <!-- 						O P C I O N   S U R T I R -->                        
                                
                                <div v-show="debugSurtir" class="debug-surtir">
                                	<b>Fila de botones de surtido de inventario</b><br>
                                	<span>sucursalExistencia</span> = <span class="dv">{{ sucursalExistencia }}</span> &nbsp;
                                	<span>isMoldura</span> = <span class="dv">{{ isMoldura }}</span> &nbsp;
                                	<span>isMaquilaMoldura</span> = <span class="dv">{{ isMaquilaMoldura }}</span><br>
                                	v-if: sucursalExistencia &gt; 0
                                </div>
                                <div v-if="sucursalExistencia > 0 || debugSurtir" class="row">
                                		<?php if ($debugRenglones && Permisos::userIsThisRol(Permisos::$rol_ROOT))  echo "row: {".__LINE__."}"; ?>
        <!--                         	en INC llama a darSalidaAInventarioFromStockNoRollo y usa ModeloInvzmov -->
                                	<div v-show="(!isMoldura && !isMaquilaMoldura) || debugSurtir" class="col-lg12 col-md-12 col-sm-12 col-xs-12">
                                			<?php if ($debugRenglones && Permisos::userIsThisRol(Permisos::$rol_ROOT))  echo "row: {".__LINE__."}"; ?>
                                		<span v-show="debugSurtir" class="debug-btn">L<?php echo __LINE__; ?> &rarr; <span class="dv">descontarDeStockNoRollo</span></span><button class="btn btn-primary pull-right" @click.prevent="descontarDeStockNoRollo">
        <!--                         			Surtir de este Stock No Rollo -->
        										Surtir
                                		</button>
                                	</div>
        <!--                         	en INC llama a darSalidaAInventarioFromStockNoRolloLaminaYScrap e inserta 2 INVZMOV uno para la lamina lisa y otro para la moldura,  -->
        <!--                         	solo la Lisa lleva inventario -->
                                	<div v-show="(isMoldura && !isMaquilaMoldura) || debugSurtir" class="col-lg12 col-md-12 col-sm-12 col-xs-12">
                                			<?php if ($debugRenglones && Permisos::userIsThisRol(Permisos::$rol_ROOT))  echo "row: {".__LINE__."}"; ?>
                                		<span v-show="debugSurtir" class="debug-btn">L<?php echo __LINE__; ?> &rarr; <span class="dv">descontarDeStockNoRolloLaminaYScrap</span></span><button class="btn btn-primary pull-right" @click.prevent="descontarDeStockNoRolloLaminaYScrap">Descontar L&aacute;minas y Surtir Molduras</button>
                                	</div>
                                	
                                	
                                </div>
                            </div>
                        </div>
	    				
                        
<!--                         <div class="row"> -->
<!--                         	<div class="col-lg-2 col-md-2 col-sm-12 col-xs-12">                        		 -->
<!--                         		<h4>Cantidad:</h4>        -->
<!--                         	</div> -->
<!--                         	<div class="col-lg-3 col-md-3 col-sm-12 col-xs-12">                 		 -->
<!--                         		<input type="text" class="form-control " oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" maxlength='8'> -->

<!--                         	</div> -->
<!--                         </div>	    					    				 -->

						<hr>

						<div v-show="debugSurtir" class="debug-surtir">
							<b>Panel "Registrar Producci&oacute;n L&aacute;mina"</b><br>
							<span>molIdRollo</span> = <span class="dv">{{ molIdRollo }}</span> &nbsp;
							<span>proIdRollo</span> = <span class="dv">{{ proIdRollo }}</span> &nbsp;
							<span>isMoldura</span> = <span class="dv">{{ isMoldura }}</span><br>
							v-show: molIdRollo &gt; 1
						</div>
						<div v-show="molIdRollo > 1 || debugSurtir" class="panel panel-info">
							<div class="panel-heading">
                        		<?php if ($debugRenglones && Permisos::userIsThisRol(Permisos::$rol_ROOT))  echo "row: {".__LINE__."}"; ?>
                            	<h3>Registrar Produci&oacute;n L&aacute;mina <span class="pull-right">Utilice esta opci&oacute;n para no usar Stock</span></h3>                            	
                            </div>
                            <div class="panel-body">
								<div class="alert alert-info">
                                    	<?php if ($debugRenglones && Permisos::userIsThisRol(Permisos::$rol_ROOT))  echo "row: {".__LINE__."}"; ?>
                                    Se recomienda utilizar esta secci&oacute;n cuando va a fabricar L&aacute;minas en Lugar de tomar mercanc&iacute; de Stock.
								</div>
								<div v-show="debugSurtir" class="debug-surtir">
									<b>Aviso "No ha seleccionado un Registro de Producci&oacute;n"</b><br>
									<span>rpIdRegistroProduccion</span> = <span class="dv">{{ rpIdRegistroProduccion }}</span><br>
									v-show: rpIdRegistroProduccion == 0
								</div>
								<div v-show="rpIdRegistroProduccion == 0 || debugSurtir" class="text text-danger">No ha seleccionado un Registro de Producci&oacute;n</div>
								<span v-show="debugSurtir" class="debug-btn">L<?php echo __LINE__; ?> &rarr; <span class="dv">showModalRegistrosProduccion</span></span><button @click.prevent="showModalRegistrosProduccion" class="btn btn-primary pull-right">Seleccionar Registro de Producci&oacute;n</button>
								<div v-show="debugSurtir" class="debug-surtir">
									<b>Sub-panel "Registro de Producci&oacute;n seleccionado"</b><br>
									<span>rpIdRegistroProduccion</span> = <span class="dv">{{ rpIdRegistroProduccion }}</span> &nbsp;
									<span>rpKilos</span> = <span class="dv">{{ rpKilos }}</span> &nbsp;
									<span>rpKilosMaquilados</span> = <span class="dv">{{ rpKilosMaquilados }}</span><br>
									v-show: rpIdRegistroProduccion &gt; 0
								</div>
								<div v-show="rpIdRegistroProduccion > 0 || debugSurtir" >
									<h3>Registro Producci&oacute;n: <strong>{{rpIdRegistroProduccion}}</strong></h3>
									<h3>Kilos: <strong>{{rpKilos}}</strong></h3>
									<h3>Kilos Maquilados: <strong>{{rpKilosMaquilados}}</strong></h3>
									<h3>KG estimado X ML: <strong>{{rpPesoEstimadoXKiloRolloSeleccionado}}</strong></h3>
									
									<hr>
									<div class="well">
										<h4>Detalle de Registro de Producci&oacute;n</h4>
										<table class="table table-striped table-bordered">
											<thead>
												<tr>
													<th>NUM. DE PEDIDO</th>
													<th>NOMBRE DEL CLIENTE</th>
													<th>PIEZAS</th>
													<th>ML</th>
													<th>TOTAL DE ML</th>
													<th>TOTAL KG</th>
												</tr>
											</thead>
											<tbody>
												<tr v-for="item in rpRegistroProduccionDetalle">
													<td>{{ item.nopedido }}</td>
													<td>{{ item.nombrecliente }}</td>
													<td>{{ item.partida }}</td>
													<td>{{ item.longitud }}</td>
													<td>{{ formatNumber(item.totalml) }}</td>
													<td>{{ formatNumber(item.totalkg) }}</td>
												</tr>
											</tbody>
										</table>
									</div>
									<hr>
									<div class="row">
									
										<div  class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
											<?php if ($debugRenglones && Permisos::userIsThisRol(Permisos::$rol_ROOT))  echo "row: {".__LINE__."}"; ?>
											<div class="form-group">
												<label class="control-label" for="remision"><span>Laminas a fabricar</label>
												<input v-model="rpSucursalCantidadSacar" type="text" class="form-control text-right" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" maxlength='8'>										
												<label v-show="isMoldura" class="control-label" for="remision">[{{detCantidadReal }} ML] ~ [{{formatNumber(rpSucursalCantidadSacar*detCantidadReal*rpPesoEstimadoXKiloRolloSeleccionado)}}] KG</label>
												<label v-show="!isMoldura" class="control-label" for="remision">[{{proLongitud }} ML] ~ [{{formatNumber(rpSucursalCantidadSacar*proLongitud*rpPesoEstimadoXKiloRolloSeleccionado)}}] KG</label>
												<!-- <label v-show="isMoldura && molLaminasATomar > 0" class="control-label" for="remision">Se deben utilizar: {{ molLaminasATomar }}</label> -->
												<!-- <label v-show="!isMoldura" class="control-label" for="remision">Por Surtir: {{ totalPorDespachar }}</label> -->
												<!-- <div class="form-group"> -->
        									<!-- <label class="control-label" for="remision"><span v-show="!isMoldura">Cantidad</span><span v-show="isMoldura">L&aacute;minas a Tomar</span></label>
        									<input v-model="sucursalCantidadSacar" type="text" class="form-control text-right" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" maxlength='8'>
        									<label v-show="isMoldura && molLaminasATomar > 0" class="control-label" for="remision">Se deben utilizar: {{ molLaminasATomar }}</label> -->
        										<br>
												<label v-show="!isMoldura" class="control-label" for="remision">L&aacute;minas Por Surtir: {{ totalPorDespachar }}</label>	
												<br>
												<div v-show="!isMoldura || debugSurtir" class="text text-danger">{{ errRpSucursalCantidad }}</div>
												

        								<!-- </div> -->
											</div>
										</div>
										<!-- {{ colocaCantidadSurtida  }} -->
										<div v-show="!isMoldura || debugSurtir"  class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
												<?php if ($debugRenglones && Permisos::userIsThisRol(Permisos::$rol_ROOT))  echo "row: {".__LINE__."}"; ?>
												<h4>L&aacute;minas surtidas/fabricadas: <strong>{{colocaCantidadSurtida}}</strong></h4>									
												
											
										</div>
									
										<div v-if="isMoldura || debugSurtir" class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
											<?php if ($debugRenglones && Permisos::userIsThisRol(Permisos::$rol_ROOT))  echo "row: {".__LINE__."}"; ?>
											<div class="form-group">
												<label class="control-label" for="remision">Molduras A Surtir</label>
												<input v-model="rpmolCantidadSurtir" type="text" class="form-control text-right" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*)\./g, '$1');" maxlength='8'>
												<label class="control-label" for="remision">Molduras Por Surtir: {{ totalPorDespachar }}</label>
											</div>
										</div>
									</div>

									<div class="col-lg12 col-md-12 col-sm-12 col-xs-12">
                                			<?php if ($debugRenglones && Permisos::userIsThisRol(Permisos::$rol_ROOT))  echo "row: {".__LINE__."}"; ?>
                                		<span v-show="debugSurtir" class="debug-btn">L<?php echo __LINE__; ?> &rarr; <span class="dv">registrarProduccionYDescontarMolduras</span></span><button class="btn btn-primary pull-right" :disabled="surtidoEnProceso" @click.prevent="registrarProduccionYDescontarMolduras">
                                			<span v-if="surtidoEnProceso">Registrando...</span>
                                			<span v-else>Registrar Producci&oacute;n y Surtir Molduras</span>
                                		</button>
                                	</div>
								</div>
								
                            </div>
						</div>

						<hr>
						
<!-- 						O P C I O N   S U R T I R -->		

						<div v-show="debugSurtir" class="debug-surtir">
							<b>Panel "Surtir Mercanc&iacute;a de Scrap / Maquilas"</b><br>
							<span>isMoldura</span> = <span class="dv">{{ isMoldura }}</span> &nbsp;
							<span>isMaquilaMoldura</span> = <span class="dv">{{ isMaquilaMoldura }}</span> &nbsp;
							<span>molIsScrap</span> = <span class="dv">{{ molIsScrap }}</span> &nbsp;
							<span>totalPorDespachar</span> = <span class="dv">{{ totalPorDespachar }}</span><br>
							v-show: isMoldura || isMaquilaMoldura
						</div>
						<div v-show="isMoldura || isMaquilaMoldura || debugSurtir" class="panel panel-info">
                        	<div class="panel-heading">
                        		<?php if ($debugRenglones && Permisos::userIsThisRol(Permisos::$rol_ROOT))  echo "row: {".__LINE__."}"; ?>
                            	<h3 v-show="!isMaquilaMoldura">Surtir Mercancia de Scrap <span class="pull-right">No se toma mercancia de Stock</span></h3>
								<h3 v-show="isMaquilaMoldura">Maquilas <span></h3>
                            	
                            </div>
                            <div class="panel-body">
                            	<h3 v-if="isMoldura">Molduras Producidas de Scrap</h3>
        						<h3 v-if="isMaquilaMoldura">Maquila de Molduras</h3>
        						<div class="row">
        							<div v-if="(isMoldura && !molIsScrap) || debugSurtir" class="col-lg-3 col-md-6 col-sm-12 col-xs-12">
        									<?php if ($debugRenglones && Permisos::userIsThisRol(Permisos::$rol_ROOT))  echo "row: {".__LINE__."}"; ?>
        								<div class="form-group">
        									<label class="control-label" for="remision"><span v-show="!isMoldura">Molduras A Surtir</span><span v-show="isMoldura">L&aacute;minas a Tomar</span></label>
        									<input v-model="molCantidadSurtirScrap" type="text" class="form-control text-right" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/(\..*)\./g, '$1');" maxlength='8'>
        									<label  class="control-label pull-right" for="remision">Por Surtir: {{ totalPorDespachar }}</label>
        								</div>
        							</div>
        						</div>
        						
        						<!-- 						O P C I O N   S U R T I R -->						
        <!-- 						en INC.PHP solo manda llamar a darSalidaAInventarioFromStockNoRolloScrap y da salida solo a molduras, no  -->
        <!-- 						se maneja inventario -->
        						<div v-if="(isMoldura && !molIsScrap) || debugSurtir" class="row">
                                	<div class="col-lg12 col-md-12 col-sm-12 col-xs-12">
                                			<?php if ($debugRenglones && Permisos::userIsThisRol(Permisos::$rol_ROOT))  echo "row: {".__LINE__."}"; ?>
                                		<span v-show="debugSurtir" class="debug-btn">L<?php echo __LINE__; ?> &rarr; <span class="dv">descontarDeStockNoRolloScrap</span></span><button class="btn btn-primary " @click.prevent="descontarDeStockNoRolloScrap">Surtir Moldura de Scrap</button>
                                	</div>
                                </div>
                                
                                <!-- 						O P C I O N   S U R T I R -->                        
        <!--                         INC.PHP solo se marca en pedidodetalle -->                        
                                <div v-if="(isMoldura && molIsScrap) || debugSurtir" class="row">
                                	<div class="col-lg12 col-md-12 col-sm-12 col-xs-12">
                                		<?php if ($debugRenglones && Permisos::userIsThisRol(Permisos::$rol_ROOT))  echo "row: {".__LINE__."}"; ?>
                                		<span v-show="debugSurtir" class="debug-btn">L<?php echo __LINE__; ?> &rarr; <span class="dv">marcarMaquilaRealizada</span></span><button class="btn btn-primary " @click.prevent="marcarMaquilaRealizada">Marcar Molduras de Scrap como Realizadas</button>
                                	</div>
                                </div>
                                
                                <!-- 						O P C I O N   S U R T I R -->                        
        <!--                         INC.PHP solo se marca en pedidodetalle -->
                                <div v-if="isMaquilaMoldura || debugSurtir" class="row">
                                		<?php if ($debugRenglones && Permisos::userIsThisRol(Permisos::$rol_ROOT))  echo "row: {".__LINE__."}"; ?>
                                	<div class="col-lg12 col-md-12 col-sm-12 col-xs-12">
                                			<?php if ($debugRenglones && Permisos::userIsThisRol(Permisos::$rol_ROOT))  echo "row: {".__LINE__."}"; ?>
                                		<span v-show="debugSurtir" class="debug-btn">L<?php echo __LINE__; ?> &rarr; <span class="dv">marcarMaquilaRealizada</span></span><button class="btn btn-primary " @click.prevent="marcarMaquilaRealizada">Marcar Maquilas como Realizadas</button>
                                	</div>
                                </div>
        	    			</div>
                            </div>
                        </div>				
						
						
						

                        




<!-- 	    			FIN SACAR DE INVENTARIO -->

	    			<div v-show="debugSurtir" class="debug-surtir">
	    				<b>Aviso "Producto Surtido"</b><br>
	    				<span>detProductoDetalleDespachado</span> = <span class="dv">{{ detProductoDetalleDespachado }}</span><br>
	    				v-if: detProductoDetalleDespachado
	    			</div>
	    			<div v-if="detProductoDetalleDespachado || debugSurtir" class="text-center text-navy">
	    				<hr>
	    				<h2>Producto Surtido</h2>
	    			</div>
	    			<div v-show="debugSurtir" class="debug-surtir">
	    				<b>Aviso "Los Productos para esta Sucursal se han Surtido"</b><br>
	    				<span>totalPorDespachar</span> = <span class="dv">{{ totalPorDespachar }}</span> &nbsp;
	    				<span>isParcial</span> = <span class="dv">{{ isParcial }}</span><br>
	    				v-if: totalPorDespachar == 0 &amp;&amp; isParcial == 'SI'
	    			</div>
	    			<div v-if="(totalPorDespachar == 0 && isParcial == 'SI') || debugSurtir" class="text-center text-navy">
	    				<hr>
	    				<h2>Los Productos para esta Sucursal se han Surtido.</h2>
	    				<h4>Este Surtido es complemento de otra Sucursal.</h4>
	    			</div>
	    			<div v-if="!(totalPorDespachar == 0 && isParcial == 'SI') || debugSurtir">
	    				<hr>
<!-- 	    				<div v-if="deDondeSeSaca == 'INVENTARIO'" class="text-center m-t-l" > -->
<!-- 		    				<button class="btn btn-success btn-lg" @click.prevent="darSalidaAInventario">Dar Salida a Inventario</button> -->
<!-- 		    			</div> -->
		    			<div v-show="debugSurtir" class="debug-surtir">
		    				<b>Bot&oacute;n "Marcar como Surtido" (solo ROLLO)</b><br>
		    				<span>deDondeSeSaca</span> = <span class="dv">{{ deDondeSeSaca }}</span> &nbsp;
		    				<span>totalPorDespachar</span> = <span class="dv">{{ totalPorDespachar }}</span><br>
		    				v-if: deDondeSeSaca == 'ROLLO'
		    			</div>
		    			<div v-if="deDondeSeSaca == 'ROLLO' || debugSurtir" class="text-center m-t-l" >
		    					<?php if ($debugRenglones && Permisos::userIsThisRol(Permisos::$rol_ROOT))  echo "row: {".__LINE__."}"; ?>
		    				<span v-show="debugSurtir" class="debug-btn">L<?php echo __LINE__; ?> &rarr; <span class="dv">marcarComoDespachado</span></span><button class="btn btn-success btn-lg" @click.prevent="marcarComoDespachado">Marcar como Surtido</button>
		    			</div>
	    			</div>




	    			<div class="clearfix"></div>

	    		</div>
	    		<div v-show="!despachandoAlgo">Seleccione Producto</div>

	    	</div>
	    </div>
	</div>



</div>


<?php

if (Permisos::userIsThisRol(Permisos::$idROOTUSER))
{

echo "<pre>{{ \$data  }}</pre>";

}

?>