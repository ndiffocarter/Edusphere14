<?php
/**
 * Contrôleur page d'accueil et pages publiques
 * Edusphere - Plateforme E-Learning
 */

namespace App\Controllers;

use App\Models\Course;
use App\Models\User;
use App\Models\Category;

class HomeController extends Controller {
    
    public function index(): void {
        $courseModel = new Course();
        $userModel = new User();
        $categoryModel = new Category();

        $popularCourses = $courseModel->getPopular(8);
        $categories = $categoryModel->all();
        $topProfessors = $userModel->getProfessors();

        $stats = [
            'courses' => $courseModel->count(['status' => 'published']),
            'students' => $userModel->count(['role' => 'student']),
            'professors' => $userModel->count(['role' => 'professor'])
        ];

        $this->view('home.index', [
            'popularCourses' => $popularCourses,
            'categories' => $categories,
            'topProfessors' => array_slice($topProfessors, 0, 4),
            'stats' => $stats
        ]);
    }

    public function about(): void {
        $userModel = new User();
        $courseModel = new Course();

        $stats = [
            'students' => $userModel->count(['role' => 'student']),
            'professors' => $userModel->count(['role' => 'professor']),
            'courses' => $courseModel->count(['status' => 'published'])
        ];

        $this->view('pages.about', ['stats' => $stats]);
    }

    public function pricing(): void {
        $this->view('pages.pricing');
    }

    public function help(): void {
        $this->view('pages.help');
    }

    public function faq(): void {
        $this->view('pages.faq');
    }

    public function terms(): void {
        $this->view('pages.terms');
    }

    public function privacy(): void {
        $this->view('pages.privacy');
    }

    public function courses(): void {
        $courseModel = new Course();
        $categoryModel = new Category();

        $courses = $courseModel->getPublished();
        $categories = $categoryModel->all();

        $this->view('pages.courses', [
            'courses' => $courses,
            'categories' => $categories
        ]);
    }

    public function teachers(): void {
        $userModel = new User();
        $professors = $userModel->getProfessors();

        $this->view('pages.teachers', ['professors' => $professors]);
    }
}
