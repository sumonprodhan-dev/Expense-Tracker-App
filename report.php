<?php
require('fpdf/fpdf.php');
include 'db.php';

// মাস নেওয়া (যেমন ?month=2025-10)
$month = isset($_GET['month']) ? $_GET['month'] : date('Y-m');

class PDF extends FPDF {
    function Header() {
        $this->SetFont('Arial','B',16);
        $this->Cell(0,10,'Monthly Expense Report',0,1,'C');
        $this->Ln(5);
    }

    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial','I',10);
        $this->Cell(0,10,'Page '.$this->PageNo(),0,0,'C');
    }
}

$pdf = new PDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',12);

// টেবিল হেডার
$pdf->Cell(20,10,'SL',1);
$pdf->Cell(80,10,'Title',1);
$pdf->Cell(40,10,'Amount (TK)',1);
$pdf->Cell(50,10,'Date',1);
$pdf->Ln();

// ডেটা আনা (selected month)
$sql = "SELECT * FROM expenses WHERE DATE_FORMAT(created_at, '%Y-%m') = '$month'";
$result = $conn->query($sql);

$sl = 1;
$total = 0;
$pdf->SetFont('Arial','',12);

while($row = $result->fetch_assoc()) {
    $pdf->Cell(20,10,$sl++,1);
    $pdf->Cell(80,10,$row['title'],1);
    $pdf->Cell(40,10,number_format($row['amount'],2),1,0,'R');
    $pdf->Cell(50,10,$row['created_at'],1);
    $pdf->Ln();
    $total += $row['amount'];
}

// মোট যোগফল
$pdf->SetFont('Arial','B',12);
$pdf->Cell(100,10,'Total',1);
$pdf->Cell(40,10,number_format($total,2),1,0,'R');
$pdf->Cell(50,10,'',1);

// ফাইল তৈরি ও ডাউনলোড
$pdf->Output('D', "Expense_Report_$month.pdf");
?>
