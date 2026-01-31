<?php
/**
 * Contrôleur de base
 * Edusphere - Plateforme E-Learning
 */

namespace App\Controllers;

abstract class Controller {
    
    protected function view(string $view, array $data = []): void {
        extract($data);
        $viewPath = VIEWS_PATH . '/' . str_replace('.', '/', $view) . '.php';
        
        if (file_exists($viewPath)) {
            include $viewPath;
        } else {
            throw new \Exception("Vue non trouvée: {$view}");
        }
    }

    protected function json(array $data, int $statusCode = 200): void {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    protected function redirect(string $path, array $flash = []): void {
        foreach ($flash as $key => $message) {
            flash($key, $message);
        }
        redirect($path);
    }

    protected function validate(array $data, array $rules): array {
        $errors = [];
        
        foreach ($rules as $field => $ruleSet) {
            $value = $data[$field] ?? null;
            $fieldRules = explode('|', $ruleSet);
            
            foreach ($fieldRules as $rule) {
                if ($rule === 'required' && empty($value)) {
                    $errors[$field] = "Ce champ est requis.";
                    break;
                }
                
                if ($rule === 'email' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $errors[$field] = "Email invalide.";
                    break;
                }
                
                if (strpos($rule, 'min:') === 0) {
                    $min = (int) substr($rule, 4);
                    if (strlen($value) < $min) {
                        $errors[$field] = "Minimum {$min} caractères.";
                        break;
                    }
                }
                
                if (strpos($rule, 'max:') === 0) {
                    $max = (int) substr($rule, 4);
                    if (strlen($value) > $max) {
                        $errors[$field] = "Maximum {$max} caractères.";
                        break;
                    }
                }
            }
        }
        
        return $errors;
    }

    protected function uploadFile(array $file, string $directory, array $allowedTypes = ['image/jpeg', 'image/png', 'image/webp']): ?string {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }
        
        if (!in_array($file['type'], $allowedTypes)) {
            throw new \Exception('Type de fichier non autorisé.');
        }
        
        $uploadDir = UPLOADS_PATH . '/' . $directory;
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid() . '.' . $extension;
        $filepath = $uploadDir . '/' . $filename;
        
        if (move_uploaded_file($file['tmp_name'], $filepath)) {
           return 'uploads/' . $directory . '/' . $filename;
        }
        
        return null;
    }
}
