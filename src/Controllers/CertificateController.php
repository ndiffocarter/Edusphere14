<?php
/**
 * Contrôleur Certificats - Version Corrigée
 * Edusphere - Plateforme E-Learning
 */

namespace App\Controllers;

use App\Models\Course;
use App\Services\PdfService;

class CertificateController extends Controller {

    public function index(): void {
        require_auth();
        $db = \Database::getInstance();
        $userId = $_SESSION['user_id'];

        // Correction SQL : On utilise cert.course_id et cert.student_id selon votre table
        $certificates = $db->fetchAll("
            SELECT 
                cert.id,
                cert.certificate_number,
                cert.issued_at,
                c.title as course_title, 
                c.thumbnail_url,
                p.full_name as professor_name
            FROM certificates cert
            JOIN courses c ON cert.course_id = c.id
            LEFT JOIN profiles p ON c.professor_id = p.user_id
            WHERE cert.student_id = :student_id
            ORDER BY cert.issued_at DESC
        ", ['student_id' => $userId]);

        $this->view('certificate.index', ['certificates' => $certificates]);
    }

    public function download(string $id): void {
        require_auth();
        $db = \Database::getInstance();
        $userId = $_SESSION['user_id'];

        // Récupération sécurisée du certificat
        $cert = $db->fetchOne("
            SELECT cert.*, c.title as course_title, 
                   p_student.full_name as student_name, 
                   p_prof.full_name as professor_name
            FROM certificates cert
            JOIN courses c ON cert.course_id = c.id
            LEFT JOIN profiles p_student ON cert.student_id = p_student.user_id
            LEFT JOIN profiles p_prof ON c.professor_id = p_prof.user_id
            WHERE cert.id = :id AND cert.student_id = :student_id
        ", [
            'id' => $id,
            'student_id' => $userId
        ]);

        if (!$cert) {
            flash('error', 'Certificat non trouvé ou accès refusé.');
            redirect('/certificates');
        }

        $pdfService = new \App\Services\PdfService();
        
        // On génère le contenu (le PdfService actuel génère un HTML/PDF simulé)
        $pdfContent = $pdfService->generateCertificate([
            'student_name' => $cert['student_name'] ?? 'Étudiant',
            'course_title' => $cert['course_title'],
            'professor_name' => $cert['professor_name'] ?? 'Professeur',
            'issued_at' => $cert['issued_at'],
            'certificate_number' => $cert['certificate_number']
        ]);

        // Forcer le téléchargement
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="certificat-' . $cert['certificate_number'] . '.pdf"');
        echo $pdfContent;
        exit;
    }

    public function verify(string $number): void {
        $db = \Database::getInstance();
        $certificate = $db->fetchOne("
            SELECT cert.*, c.title as course_title, p.full_name as student_name
            FROM certificates cert
            JOIN courses c ON cert.course_id = c.id
            JOIN profiles p ON cert.student_id = p.user_id
            WHERE cert.certificate_number = :number
        ", ['number' => $number]);

        $this->view('certificate.verify', [
            'certificate' => $certificate,
            'valid' => $certificate !== null
        ]);
    }
}