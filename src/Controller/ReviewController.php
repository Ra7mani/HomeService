<?php

namespace App\Controller;

use App\Entity\Review;
use App\Repository\ProfessionalRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class ReviewController extends AbstractController
{
    #[Route('/review/create', name: 'review_create', methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function create(
        Request $request,
        ProfessionalRepository $proRepo,
        EntityManagerInterface $em
    ): Response {
        $professional = $proRepo->find($request->request->get('professional_id'));

        if (!$professional) {
            $this->addFlash('error', 'Professionnel introuvable.');
            return $this->redirectToRoute('professional_list');
        }

        $rating = (int) $request->request->get('rating', 5);
        $rating = max(1, min(5, $rating));

        $review = new Review();
        $review->setUser($this->getUser());
        $review->setProfessional($professional);
        $review->setRating($rating);
        $review->setComment($request->request->get('comment', ''));

        $em->persist($review);
        $em->flush();

        $this->addFlash('success', 'Votre avis a été publié avec succès !');
        return $this->redirectToRoute('professional_details', ['id' => $professional->getId()]);
    }
}
