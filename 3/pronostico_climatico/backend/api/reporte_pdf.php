<?php
require_once '../config/database.php';
require_once '../libs/tcpdf/tcpdf.php';
require_once '../auth/verificar_sesion.php';

class PDF extends TCPDF {
  public function Header(){ $this->SetFont('helvetica','B',14); $this->Cell(0,10,'Reporte Clima - Alertas',0,1,'C'); }
}
$pdf = new PDF(); $pdf->AddPage(); $pdf->SetFont('helvetica','',10);
$pdf->Cell(0,8,'Generado: '.date('Y-m-d H:i'),0,1);

$pdf->Ln(4);
$pdf->SetFont('helvetica','B',10);
$pdf->Cell(40,7,'Fecha',1); $pdf->Cell(40,7,'Lat',1); $pdf->Cell(40,7,'Lon',1); $pdf->Cell(40,7,'Temp (C)',1); $pdf->Ln();
$pdf->SetFont('helvetica','',9);
$stmt = $pdo->query("SELECT * FROM weather_data ORDER BY recorded_at DESC LIMIT 100");
while($r=$stmt->fetch()){
  $pdf->Cell(40,7,$r['recorded_at'],1); $pdf->Cell(40,7,$r['latitude'],1); $pdf->Cell(40,7,$r['longitude'],1); $pdf->Cell(40,7,$r['temperature'],1); $pdf->Ln();
}
$pdf->Output('reporte_clima.pdf','I');
