<?php

namespace App\Controller;

use App\Repository\CategoryRepository;
use App\Repository\ProfessionalRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'home')]
    public function index(
        ProfessionalRepository $proRepo,
        CategoryRepository $catRepo
    ): Response {
        return $this->render('home/index.html.twig', [
            'categories'             => $catRepo->findAll(),
            'featured_professionals' => $proRepo->findFeatured(3),
            'stats' => [
                'professionals' => $proRepo->count([]),
                'categories'    => $catRepo->count([]),
            ],
        ]);
    }
}
