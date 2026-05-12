<?php

namespace App\Controller;

use App\Repository\ProfessionalRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

class SearchController extends AbstractController
{
    #[Route('/search', name: 'search_ajax')]
    public function search(
        Request $request,
        ProfessionalRepository $repo
    ): JsonResponse {
        $q = trim($request->query->get('q', ''));

        if (strlen($q) < 2) {
            return $this->json([]);
        }

        $results = $repo->findWithFilters(['query' => $q]);

        $data = array_map(fn($p) => [
            'id'       => $p->getId(),
            'name'     => $p->getFirstName() . ' ' . $p->getLastName(),
            'category' => $p->getCategory()->getName(),
            'city'     => $p->getCity(),
            'photo'    => $p->getPhoto(),
            'url'      => $this->generateUrl('professional_details', ['id' => $p->getId()]),
        ], $results);

        return $this->json(array_slice($data, 0, 8));
    }
}
