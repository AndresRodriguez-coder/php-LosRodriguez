<?php
// backend/api/reporte_pdf.php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../auth/verificar_sesion.php';
require_once __DIR__ . '/../libs/tcpdf/tcpdf.php';

class PDF extends TCPDF {
    public function Header() {
        $this->SetFont('helvetica', 'B', 14);
        $this->Cell(0, 10, 'Reporte de Animales - Sistema Ganadero', 0, 1, 'C');
    }
    public function Footer() {
        $this->SetY(-15);
        $this->SetFont('helvetica','I',8);
        $this->Cell(0,10,'Página '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(),0,0,'C');
    }
}

$pdf = new PDF();
$pdf->AddPage();
$pdf->SetFont('helvetica', '', 10);

$pdf->Cell(35,8,'Arete',1);
$pdf->Cell(35,8,'Especie',1);
$pdf->Cell(45,8,'Raza',1);
$pdf->Cell(20,8,'Sexo',1);
$pdf->Cell(30,8,'Peso (kg)',1);
$pdf->Cell(25,8,'Fecha Nac.',1);
$pdf->Ln();

$stmt = $pdo->query("SELECT arete, especie, raza, sexo, peso_actual, fecha_nacimiento FROM animales ORDER BY arete ASC LIMIT 500");
while ($r = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $pdf->Cell(35,7,$r['arete'],1);
    $pdf->Cell(35,7,$r['especie'],1);
    $pdf->Cell(45,7,substr($r['raza'],0,20),1);
    $pdf->Cell(20,7,$r['sexo'],1);
    $pdf->Cell(30,7,($r['peso_actual'] ?? '-'),1);
    $pdf->Cell(25,7,$r['fecha_nacimiento'],1);
    $pdf->Ln();
}

$pdf->Output('reporte_animales.pdf', 'I');
exit;
?>
