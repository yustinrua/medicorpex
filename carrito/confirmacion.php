<?php
session_start();
$facturaId = isset($_GET['factura_id']) ? $_GET['factura_id'] : '';
$mensaje = isset($_SESSION['mensaje']) ? $_SESSION['mensaje'] : '';

$factura = null;
$detalles = [];
$totalFactura = 0;

if ($facturaId !== '') {
    try {
        $conn = new PDO("mysql:host=localhost;dbname=medicorpex", 'root', '');
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Obtener datos de factura + cliente + método de pago
        $stmt = $conn->prepare("SELECT f.factura_id, f.fecha, f.total, f.metodo_pago_id,
                                       u.usuario_id, u.NOMBRE AS cliente_nombre, u.Correo AS cliente_correo, u.DIRECCION AS cliente_direccion,
                                       mp.nombre AS metodo_pago
                                FROM factura f
                                INNER JOIN usuario u ON u.usuario_id = f.usuario_id
                                INNER JOIN metodo_pago mp ON mp.metodo_pago_id = f.metodo_pago_id
                                WHERE f.factura_id = :fid");
        $stmt->bindValue(':fid', $facturaId, PDO::PARAM_INT);
        $stmt->execute();
        $factura = $stmt->fetch(PDO::FETCH_ASSOC);

        // Obtener detalles de la factura
        $stmtDet = $conn->prepare("SELECT fd.ID_PRODUCTO, fd.cantidad, fd.precio_unitario, fd.sub_total, fd.total,
                                          p.NOMBRE AS producto_nombre, p.foto AS producto_foto
                                   FROM factura_detalle fd
                                   INNER JOIN producto p ON p.ID_PRODUCTO = fd.ID_PRODUCTO
                                   WHERE fd.factura_id = :fid
                                   ORDER BY fd.id ASC");
        $stmtDet->bindValue(':fid', $facturaId, PDO::PARAM_INT);
        $stmtDet->execute();
        $detalles = $stmtDet->fetchAll(PDO::FETCH_ASSOC);

        foreach ($detalles as $d) {
            $totalFactura += (float)$d['total'];
        }
    } catch (PDOException $e) {
        // En caso de error, dejamos $factura como null para mostrar mensaje genérico
        $factura = null;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmación de Compra - MediCorpEx</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to right, #0B6E4F, #2E8B57, #50C878, #FFC0CB);
            margin: 0; padding: 0;
        }
        .confirm-box {
            background: rgba(0,0,0,0.85);
            color: #fff;
            border-radius: 12px;
            padding: 30px;
            margin-top: 40px;
            box-shadow: 0px 0px 15px rgba(0,0,0,0.5);
        }
        .title { color: #fff; font-weight: 700; }
        .highlight { color: #FFC0CB; }
        .section-title { color: #e6fff3; font-weight: 600; margin-bottom: 8px; }
        .badge-soft { background: #50C878; color: #000; border-radius: 16px; padding: 4px 10px; font-weight: 700; }
        .table-dark-soft { background: rgba(0,0,0,0.65); color: #fff; border-radius: 8px; overflow: hidden; }
        .table-dark-soft thead { background: linear-gradient(to right, #00da91, #50C878); color: #000; }
        .product-img { width: 50px; height: 50px; object-fit: cover; border-radius: 6px; }
        .actions { display: flex; gap: 10px; flex-wrap: wrap; }
        .btn-primary-soft { background-color: #50C878; border: none; border-radius: 25px; padding: 10px 20px; font-weight: bold; }
        .btn-primary-soft:hover { background-color: #FFC0CB; color: #000; }
        .btn-secondary-soft { background-color: #6c757d; border: none; border-radius: 25px; padding: 10px 20px; font-weight: bold; }
        .btn-secondary-soft:hover { background-color: #5a6268; }
    </style>
</head>
<body>
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div id="invoice" class="confirm-box">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="title mb-0">Comprobante de compra</h2>
                        <?php if ($facturaId): ?>
                            <span class="badge-soft">Factura #<?= htmlspecialchars($facturaId) ?></span>
                        <?php endif; ?>
                    </div>

                    <?php if ($mensaje): ?>
                        <p class="mb-3"><?= htmlspecialchars($mensaje) ?></p>
                    <?php endif; ?>

                    <?php if ($factura): ?>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <div class="section-title">Datos del cliente</div>
                                <div><strong>Nombre:</strong> <?= htmlspecialchars($factura['cliente_nombre'] ?? '—') ?></div>
                                <div><strong>Documento (ID):</strong> <?= htmlspecialchars($factura['usuario_id'] ?? '—') ?></div>
                                <div><strong>Correo:</strong> <?= htmlspecialchars($factura['cliente_correo'] ?? '—') ?></div>
                                <div><strong>Dirección:</strong> <?= htmlspecialchars($factura['cliente_direccion'] ?? '—') ?></div>
                            </div>
                            <div class="col-md-6">
                                <div class="section-title">Datos de la factura</div>
                                <div><strong>Fecha:</strong> <?= htmlspecialchars($factura['fecha']) ?></div>
                                <div><strong>Método de pago:</strong> <?= htmlspecialchars($factura['metodo_pago'] ?? '—') ?></div>
                                <div><strong>Total registrado:</strong> $<?= number_format((float)$factura['total'], 0, ',', '.') ?></div>
                            </div>
                        </div>

                        <div class="table-responsive table-dark-soft mb-3">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Imagen</th>
                                        <th>Código</th>
                                        <th>Producto</th>
                                        <th>Precio</th>
                                        <th>Cantidad</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($detalles)): ?>
                                        <?php foreach ($detalles as $item): ?>
                                            <tr>
                                                <td><?php if (!empty($item['producto_foto'])): ?><img class="product-img" src="<?= htmlspecialchars($item['producto_foto']) ?>" alt="<?= htmlspecialchars($item['producto_nombre']) ?>"><?php endif; ?></td>
                                                <td><?= htmlspecialchars($item['ID_PRODUCTO']) ?></td>
                                                <td><?= htmlspecialchars($item['producto_nombre']) ?></td>
                                                <td>$<?= number_format((float)$item['precio_unitario'], 0, ',', '.') ?></td>
                                                <td><?= (int)$item['cantidad'] ?></td>
                                                <td>$<?= number_format((float)$item['sub_total'], 0, ',', '.') ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="6" class="text-center">No hay detalles registrados para esta factura.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="4"></td>
                                        <td class="text-end"><strong>Total</strong></td>
                                        <td><strong>$<?= number_format((float)$totalFactura, 0, ',', '.') ?></strong></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    <?php else: ?>
                        <p>No se pudo cargar la factura. Verifica el número de factura o intenta más tarde.</p>
                    <?php endif; ?>

                    <div class="actions mt-3">
                        <a href="inicio.php" class="btn btn-secondary-soft">Inicio</a>
                        <a href="carrito_cata.php" class="btn btn-primary-soft">Ver más productos</a>
                        <?php if ($factura): ?>
                            <button id="btnPdf" class="btn btn-primary-soft">Descargar PDF</button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jspdf@2.5.1/dist/jspdf.umd.min.js"></script>
    <script>
        (function(){
            const btn = document.getElementById('btnPdf');
            if (!btn) return;
            btn.addEventListener('click', async function(){
                const { jsPDF } = window.jspdf;
                const invoice = document.getElementById('invoice');
                // Ajustar estilos para mejor captura
                const originalScroll = document.documentElement.scrollTop;
                window.scrollTo(0, 0);
                const canvas = await html2canvas(invoice, { scale: 2, useCORS: true });
                const imgData = canvas.toDataURL('image/png');
                const pdf = new jsPDF('p', 'pt', 'a4');
                const pageWidth = pdf.internal.pageSize.getWidth();
                const pageHeight = pdf.internal.pageSize.getHeight();
                const imgWidth = pageWidth - 40; // márgenes
                const imgHeight = (canvas.height * imgWidth) / canvas.width;

                let position = 20;
                if (imgHeight < pageHeight - 40) {
                    pdf.addImage(imgData, 'PNG', 20, position, imgWidth, imgHeight);
                } else {
                    // Paginación
                    let heightLeft = imgHeight;
                    let y = 20;
                    while (heightLeft > 0) {
                        pdf.addImage(imgData, 'PNG', 20, y, imgWidth, imgHeight);
                        heightLeft -= pageHeight;
                        if (heightLeft > 0) {
                            pdf.addPage();
                            y = 20 - (imgHeight - heightLeft);
                        }
                    }
                }

                const fileName = 'factura_<?= htmlspecialchars($facturaId) ?>.pdf';
                pdf.save(fileName);
                window.scrollTo(0, originalScroll);
            });
        })();
    </script>
</body>
</html> 