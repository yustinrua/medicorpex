<?php
require('fpdf.php'); 
session_start();

// Validar ID de factura
if (!isset($_GET['factura_id'])) {
    die("ID de factura no proporcionado.");
}

$factura_id = (int) $_GET['factura_id'];

// Conexión BD
try {
    $conn = new PDO("mysql:host=localhost;dbname=medicorpex", 'root', '');
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}

// Obtener datos de factura y cliente
$queryFactura = "
    SELECT f.factura_id, f.total, f.fecha, u.NOMBRE AS cliente, u.CORREO, u.DIRECCION
    FROM factura f
    INNER JOIN usuario u ON u.usuario_id = f.usuario_id
    WHERE f.factura_id = :factura_id
";
$stmt = $conn->prepare($queryFactura);
$stmt->bindValue(':factura_id', $factura_id, PDO::PARAM_INT);
$stmt->execute();
$factura = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$factura) {
    die("Factura no encontrada.");
}

// Obtener detalles de factura
$queryDetalles = "
    SELECT d.ID_PRODUCTO, p.NOMBRE, d.cantidad, d.precio_unitario, d.sub_total
    FROM factura_detalle d
    INNER JOIN producto p ON p.ID_PRODUCTO = d.ID_PRODUCTO
    WHERE d.factura_id = :factura_id
";
$stmtDet = $conn->prepare($queryDetalles);
$stmtDet->bindValue(':factura_id', $factura_id, PDO::PARAM_INT);
$stmtDet->execute();
$detalles = $stmtDet->fetchAll(PDO::FETCH_ASSOC);

$total = $factura['total'];

// ---------------- PDF ---------------- //
class PDF extends FPDF {
    function Header() {
        $logoPath = '../img/logo.jpeg';
        if(file_exists($logoPath)){
            $this->Image($logoPath, 10, 8, 20);
        }
        $this->SetFont('Arial', 'B', 14);
        $this->Cell(0, 10, 'MediCorpEx', 0, 1, 'C');
        $this->SetFont('Arial', '', 9);
        $this->Cell(0, 5, 'Calle 123, Ciudad - Tel: 3000000000', 0, 1, 'C');
        $this->Cell(0, 5, 'Email: contacto@medicorpex.com', 0, 1, 'C');
        $this->Ln(5);
    }

    function Footer() {
        $this->SetY(-25);
        $this->SetFont('Arial', '', 9);
        $this->Cell(0, 5, 'Gracias por su compra', 0, 1, 'C');
        $this->Cell(0, 5, 'MediCorpEx', 0, 1, 'C');
        $this->SetFont('Arial', 'I', 7);
        $this->Cell(0, 5, 'Página ' . $this->PageNo(), 0, 0, 'C');
    }
}

// Ampliamos el ancho de página a 130mm para evitar cortes
$pdf = new PDF('P', 'mm', array(130, 200)); 
$pdf->AddPage();

// Título y fecha
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 6, 'Factura # ' . $factura_id, 0, 1, 'C');
$pdf->SetFont('Arial', '', 9);
$pdf->Cell(0, 5, 'Fecha: ' . ($factura['fecha'] ?? date('d/m/Y H:i')), 0, 1, 'C');
$pdf->Ln(3);

// Datos del cliente
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(0, 6, 'Cliente: ' . utf8_decode($factura['cliente']), 0, 1);
$pdf->Cell(0, 6, 'Correo: ' . $factura['CORREO'], 0, 1);
$pdf->Cell(0, 6, 'Domicilio: ' . utf8_decode($factura['DIRECCION']), 0, 1);
$pdf->Ln(2);

// Encabezado productos con fondo gris
$pdf->SetFont('Arial', 'B', 9);
$pdf->SetFillColor(230, 230, 230);
$pdf->Cell(40, 6, 'Producto', 1, 0, 'C', true);
$pdf->Cell(15, 6, 'Cant', 1, 0, 'C', true);
$pdf->Cell(25, 6, 'Precio', 1, 0, 'R', true);
$pdf->Cell(15, 6, 'Subtotal', 1, 1, 'R', true);

// Lista de productos
$pdf->SetFont('Arial', '', 9);
foreach ($detalles as $detalle) {
    $nombre = utf8_decode($detalle['NOMBRE']);
    $cantidad = $detalle['cantidad'];
    $precio = $detalle['precio_unitario'];
    $subtotal = $detalle['sub_total'];

    $pdf->Cell(40, 6, $nombre, 1);
    $pdf->Cell(15, 6, $cantidad, 1, 0, 'C');
    $pdf->Cell(25, 6, number_format($precio, 2, ',', '.'), 1, 0, 'R');
    $pdf->Cell(15, 6, number_format($subtotal, 2, ',', '.'), 1, 1, 'R');
}

// Total
$pdf->Ln(2);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 6, 'TOTAL: $' . number_format($total, 2, ',', '.'), 0, 1, 'R');

// Salida
$pdf->Output('I', 'Factura_' . $factura_id . '.pdf');
