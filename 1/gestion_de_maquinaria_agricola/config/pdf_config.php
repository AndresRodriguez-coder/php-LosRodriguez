<?php

require_once __DIR__ . '/../vendor/tcpdf/tcpdf.php';
class PDFGenerator extends TCPDF
{
    // Configuración personalizada de header
    public function Header()
    {
        $this->SetFont('helvetica', 'B', 20);
        $this->SetTextColor(26, 45, 122); // Color #1A2D7A
        $this->Cell(0, 15, 'Sistema de Maquinaria Agrícola', 0, 1, 'C');
        $this->Ln(5);
        // Línea separadora
        $this->SetLineWidth(0.5);
        $this->SetDrawColor(26, 45, 122);
        $this->Line(15, 35, 195, 35);
        $this->Ln(10);
    }
    // Configuración personalizada de footer
    public function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('helvetica', 'I', 8);
        $this->SetTextColor(128, 128, 128);
        $this->Cell(0, 10, 'Página ' . $this->getAliasNumPage() . ' de ' . $this->getAliasNbPages(), 0, 0, 'C');
        $this->SetY(-20);
        $this->Cell(0, 10, 'Generado el: ' . date('d/m/Y H:i:s'), 0, 0, 'R');
    }
}
