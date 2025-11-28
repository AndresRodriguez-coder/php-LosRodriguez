<?php
require_once '../config/database.php';
require_once '../libs/tcpdf/tcpdf.php';

class PDF extends TCPDF {
    public function Header() {
        $this->SetFont('helvetica', 'B', 16);
        $this->Cell(0, 10, 'Reporte de Mantenimiento Predictivo', 0, 1, 'C');
    }
    public function Footer() {
        $this->SetY(-15);
        $this->SetFont('helvetica', 'I', 8);
        $this->Cell(0, 10, 'Página '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, 0, 'C');
    }
}

// Crear PDF
$pdf = new PDF();
$pdf->AddPage();
$pdf->SetFont('helvetica', '', 11);

$pdf->Ln(5);
$pdf->Cell(0, 10, 'Fecha de Generación: ' . date('d/m/Y H:i'), 0, 1);

$pdf->Ln(5);
$pdf->SetFont('helvetica', 'B', 12);
$pdf->Cell(40, 10, 'Equipo', 1);
$pdf->Cell(40, 10, 'Tipo', 1);
$pdf->Cell(60, 10, 'Mensaje', 1);
$pdf->Cell(30, 10, 'Nivel', 1, 1);

$pdf->SetFont('helvetica', '', 11);

$stmt = $pdo->query("
    SELECT e.nombre AS equipo, a.tipo, a.mensaje, a.nivel
    FROM alertas a
    JOIN equipos e ON e.id = a.equipo_id
    ORDER BY a.created_at DESC
");

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $pdf->Cell(40, 10, $row['equipo'], 1);
    $pdf->Cell(40, 10, $row['tipo'], 1);
    $pdf->Cell(60, 10, substr($row['mensaje'], 0, 40), 1);
    $pdf->Cell(30, 10, ucfirst($row['nivel']), 1, 1);
}

$pdf->Output('reporte_mantenimiento.pdf', 'I');
?>
