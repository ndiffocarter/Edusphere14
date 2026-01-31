<?php
/**
 * Service de génération de PDF (Certificats & Factures)
 * Edusphere - Plateforme E-Learning
 */

namespace App\Services;

class PdfService {
    
    public function generateCertificate(array $data): string {
        $html = $this->getCertificateHtml($data);
        return $this->generatePdf($html, 'certificate_' . $data['certificate_number']);
    }

    public function generateInvoice(array $data): string {
        $html = $this->getInvoiceHtml($data);
        return $this->generatePdf($html, 'invoice_' . $data['invoice_number']);
    }

    private function generatePdf(string $html, string $filename): string {
        // Pour une implémentation complète, utilisez TCPDF ou Dompdf
        // Exemple avec Dompdf:
        // $dompdf = new \Dompdf\Dompdf();
        // $dompdf->loadHtml($html);
        // $dompdf->setPaper('A4', 'landscape');
        // $dompdf->render();
        // $output = $dompdf->output();
        
        // Pour l'instant, on retourne le HTML
        $filepath = UPLOADS_PATH . '/documents/' . $filename . '.html';
        $dir = dirname($filepath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        file_put_contents($filepath, $html);
        
        return '/uploads/documents/' . $filename . '.html';
    }

    private function getCertificateHtml(array $data): string {
        $date = date('d/m/Y', strtotime($data['issued_at']));
        $qrData = APP_URL . '/verify/' . $data['certificate_number'];
        
        return <<<HTML
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: 'Georgia', serif;
            text-align: center;
            padding: 50px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #333;
        }
        .certificate {
            background: white;
            padding: 60px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            max-width: 800px;
            margin: 0 auto;
        }
        .logo { font-size: 32px; color: #667eea; margin-bottom: 20px; }
        h1 { font-size: 48px; color: #333; margin: 20px 0; }
        .recipient { font-size: 36px; color: #667eea; margin: 30px 0; }
        .course { font-size: 24px; margin: 20px 0; }
        .details { font-size: 16px; color: #666; margin: 40px 0; }
        .certificate-number { font-size: 12px; color: #999; }
        .qr-placeholder {
            width: 100px; height: 100px;
            border: 2px dashed #ccc;
            margin: 20px auto;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            color: #999;
        }
    </style>
</head>
<body>
    <div class="certificate">
        <div class="logo">🎓 EDUSPHERE</div>
        <h1>Certificat de Réussite</h1>
        <p>Ce certificat est décerné à</p>
        <div class="recipient">{$data['student_name']}</div>
        <p>pour avoir complété avec succès le cours</p>
        <div class="course">« {$data['course_title']} »</div>
        <div class="details">
            <p>Instructeur: {$data['professor_name']}</p>
            <p>Date de délivrance: {$date}</p>
        </div>
        <div class="qr-placeholder">QR Code<br>{$qrData}</div>
        <div class="certificate-number">N° {$data['certificate_number']}</div>
    </div>
</body>
</html>
HTML;
    }

    private function getInvoiceHtml(array $data): string {
        $date = date('d/m/Y', strtotime($data['created_at']));
        $commission = $data['amount'] * (PLATFORM_COMMISSION / 100);
        
        return <<<HTML
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; padding: 40px; color: #333; }
        .header { display: flex; justify-content: space-between; margin-bottom: 40px; }
        .logo { font-size: 28px; font-weight: bold; color: #667eea; }
        h1 { color: #333; }
        table { width: 100%; border-collapse: collapse; margin: 30px 0; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #f8f9fa; }
        .total { font-size: 24px; font-weight: bold; text-align: right; }
        .footer { margin-top: 50px; font-size: 12px; color: #666; }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">🎓 EDUSPHERE</div>
        <div>
            <strong>Facture N° {$data['invoice_number']}</strong><br>
            Date: {$date}
        </div>
    </div>
    
    <h1>Facture</h1>
    
    <p><strong>Client:</strong> {$data['student_name']}<br>
    Email: {$data['student_email']}</p>
    
    <table>
        <thead>
            <tr>
                <th>Description</th>
                <th>Prix</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Cours: {$data['course_title']}</td>
                <td>{$data['amount']} €</td>
            </tr>
        </tbody>
    </table>
    
    <div class="total">Total: {$data['amount']} €</div>
    
    <div class="footer">
        <p>Edusphere - Plateforme E-Learning</p>
        <p>Paiement effectué via PayPal - Transaction: {$data['transaction_id']}</p>
    </div>
</body>
</html>
HTML;
    }
}
