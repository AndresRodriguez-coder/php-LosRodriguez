<?php
// backend/api/reporte_pdf.php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../libs/tcpdf/tcpdf.php';

class PDF extends TCPDF {
    public function Header() {
        $this->SetFont('helvetica', 'B', 14);
        $this->Cell(0, 10, 'Reporte de Certificados y Productos', 0, 1, 'C');
        $this->Ln(2);
    }
    public function Footer() {
        $this->SetY(-15);
        $this->SetFont('helvetica', 'I', 8);
        $this->Cell(0, 10, 'Página ' . $this->getAliasNumPage() . '/' . $this->getAliasNbPages(), 0, 0, 'C');
    }
}

$pdf = new PDF();
$pdf->AddPage();
$pdf->SetFont('helvetica', '', 10);

$pdf->Cell(40, 8, 'Producto', 1);
$pdf->Cell(40, 8, 'Código', 1);
$pdf->Cell(30, 8, 'Estado', 1);
$pdf->Cell(60, 8, 'Fecha Emisión', 1);
$pdf->Ln();

$stmt = $pdo->query("SELECT c.codigo, c.estado, c.fecha_emision, p.nombre AS producto FROM certificados c LEFT JOIN productos p ON c.producto_id = p.id ORDER BY c.fecha_emision DESC LIMIT 200");
while ($r = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $pdf->Cell(40, 8, substr($r['producto'] ?? '-', 0, 30), 1);
    $pdf->Cell(40, 8, $r['codigo'], 1);
    $pdf->Cell(30, 8, ucfirst($r['estado']), 1);
    $pdf->Cell(60, 8, $r['fecha_emision'] ?? '-', 1);
    $pdf->Ln();
}

$pdf->Output('reporte_certificados.pdf', 'I');
?>
