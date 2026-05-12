<?php

namespace App\Controller;

use App\Entity\Professional;
use App\Repository\BookingRepository;
use App\Repository\CategoryRepository;
use App\Repository\ProfessionalRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ProfessionalController extends AbstractController
{
    #[Route('/professionnels', name: 'professional_list')]
    public function list(
        Request $request,
        ProfessionalRepository $repo,
        CategoryRepository $catRepo
    ): Response {
        $filters = [
            'query'    => $request->query->get('q'),
            'category' => $request->query->get('category'),
            'city'     => $request->query->get('city'),
            'rating'   => $request->query->get('rating'),
            'price'    => $request->query->get('price'),
            'sort'     => $request->query->get('sort', 'verified'),
        ];

        return $this->render('professional/list.html.twig', [
            'professionals' => $repo->findWithFilters($filters),
            'categories'    => $catRepo->findAll(),
            'filters'       => $filters,
        ]);
    }

    #[Route('/professionnel/{id}', name: 'professional_details', requirements: ['id' => '\d+'])]
    public function details(
        Professional $professional,
        BookingRepository $bookingRepo,
        Request $request
    ): Response {
        $availableSlots = [];
        $selectedDate   = $request->query->get('date');

        if ($selectedDate) {
            try {
                $date           = new \DateTime($selectedDate);
                $availableSlots = $bookingRepo->findAvailableSlots($professional, $date);
            } catch (\Exception $e) {
                // invalid date — silently ignore
            }
        }

        return $this->render('professional/details.html.twig', [
            'professional'    => $professional,
            'reviews'         => $professional->getReviews(),
            'services'        => $professional->getServices(),
            'available_slots' => $availableSlots,
            'selected_date'   => $selectedDate,
        ]);
    }

    #[Route('/professionnel/{id}/slots', name: 'professional_slots', requirements: ['id' => '\d+'])]
    public function slots(
        Professional $professional,
        Request $request,
        BookingRepository $bookingRepo
    ): JsonResponse {
        try {
            $date  = new \DateTime($request->query->get('date', 'now'));
            $slots = $bookingRepo->findAvailableSlots($professional, $date);
        } catch (\Exception $e) {
            return $this->json([]);
        }

        return $this->json($slots);
    }
}
