<?php
require_once FOLDER_INCLUDE . 'lib/fpdf/fpdfnerk.php';

function calcPdfTexto($valor)
{
	$texto = trim((string) $valor);
	$convertido = utf8_decode($texto);
	if ($convertido === false) {
		return $texto;
	}
	return $convertido;
}

class CalculadoraCubiertaPDF extends PDFNerk
{
	var $tituloDoc = 'CALCULADORA DE CUBIERTA';

	function Header()
	{
		if (is_file('img/galvalogo.jpeg')) {
			$this->Image('img/galvalogo.jpeg', 8, 6, 46);
		}
		$this->SetTextColor(71, 171, 235);
		$this->sucursal(58, 'TORRES LANDA', array(
			'BLVD. JUAN JOSE TORRES LANDA No. 2807',
			'COL. LAS AMALIAS C.P. 37438',
			'TELS. (477) 778 0341 Y 778 0273',
			'LEON, GTO. MEXICO'
		));
		$this->sucursal(112, 'MORELOS', array(
			'BLVD. JOSE MARIA MORELOS No. 2743-B',
			'COL. SAN MIGUEL DE RENTERIA',
			'TELS. (477) 170 2746 Y 170 2747',
			'LEON, GTO. MEXICO'
		));
		$this->sucursal(158, 'LAGOS', array(
			'LIBRAMIENTO CARRETERA NORTE No. 3850',
			'COL. LA LADERA',
			'TELS. (477) 684 5981 Y (474) 287 4332',
			'LAGOS DE MORENO, JAL. MEXICO'
		));

		$this->SetTextColor(0, 0, 0);
		$this->SetFont('Arial', 'B', 13);
		$this->SetXY(10, 34);
		$this->Cell(0, 7, calcPdfTexto($this->tituloDoc), 0, 1);
		$this->SetDrawColor(71, 171, 235);
		$this->Line(10, 42, 206, 42);
		$this->SetY(46);
	}

	function sucursal($x, $nombre, $lineas)
	{
		$this->SetXY($x, 6);
		$this->SetFont('Arial', 'B', 6);
		$this->Cell(48, 3.2, $nombre, 0, 2);
		$this->SetFont('Arial', '', 5);
		foreach ($lineas as $linea) {
			$this->SetX($x);
			$this->Cell(48, 2.8, $linea, 0, 2);
		}
	}

	function Footer()
	{
		$this->SetY(-20);
		$this->SetFont('Arial', 'B', 8);
		$this->SetTextColor(192, 57, 43);
		$this->MultiCell(0, 3.5, calcPdfTexto('Este cálculo es solo una sugerencia de la cantidad de material que se ocupará, en base en las dimensiones capturadas. No sustituye el proyecto ni el levantamiento real en obra.'), 0, 'C');
		$this->SetFont('Arial', '', 7);
		$this->SetTextColor(80, 80, 80);
		$this->Cell(0, 4, calcPdfTexto('Página ' . $this->PageNo()), 0, 0, 'C');
	}
}

$payload = array();
if (isset($_POST['payload'])) {
	$dec = json_decode($_POST['payload'], true);
	if (is_array($dec)) {
		$payload = $dec;
	}
}

$pdf = new CalculadoraCubiertaPDF('P', 'mm', 'Letter');
$pdf->SetAutoPageBreak(false);
$pdf->AddPage();

if (!$payload) {
	$pdf->SetFont('Arial', '', 11);
	$pdf->MultiCell(0, 6, calcPdfTexto('No hay datos para imprimir. Genera el PDF desde el resultado de la calculadora.'));
	$pdf->Output();
	exit;
}

$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 6, calcPdfTexto(isset($payload['etiqueta']) ? $payload['etiqueta'] : ''), 0, 1);
$pdf->Ln(1);

$conceptos = isset($payload['conceptos']) && is_array($payload['conceptos']) ? $payload['conceptos'] : array();
$pdf->SetFillColor(243, 255, 251);
$pdf->SetDrawColor(200, 214, 210);
$pdf->SetFont('Arial', 'B', 8);
$pdf->Cell(110, 6, 'Concepto', 1, 0, 'L', true);
$pdf->Cell(86, 6, 'Cantidad', 1, 1, 'R', true);
$pdf->SetFont('Arial', '', 8);
$fila = 0;
foreach ($conceptos as $filaDato) {
	if (!is_array($filaDato) || count($filaDato) < 2) {
		continue;
	}
	$cantidad = trim((string) $filaDato[1]);
	if ($cantidad === '') {
		continue;
	}
	if ($pdf->GetY() > 240) {
		$pdf->AddPage();
	}
	$pdf->SetFillColor($fila % 2 === 0 ? 255 : 248, $fila % 2 === 0 ? 255 : 250, $fila % 2 === 0 ? 255 : 249);
	$pdf->Cell(110, 5.5, calcPdfTexto($filaDato[0]), 1, 0, 'L', true);
	$pdf->Cell(86, 5.5, calcPdfTexto($cantidad), 1, 1, 'R', true);
	$fila++;
}

$pdf->Output();
exit;
