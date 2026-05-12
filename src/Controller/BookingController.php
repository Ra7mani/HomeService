<?php

namespace App\Controller;

use App\Entity\Booking;
use App\Repository\BookingRepository;
use App\Repository\ProfessionalRepository;
use App\Repository\ServiceRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class BookingController extends AbstractController
{
    #[Route('/booking/create', name: 'booking_create', methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function create(
        Request $request,
        ProfessionalRepository $proRepo,
        ServiceRepository $serviceRepo,
        EntityManagerInterface $em
    ): Response {
        $professional = $proRepo->find($request->request->get('professional_id'));
        $service      = $serviceRepo->find($request->request->get('service_id'));

        if (!$professional || !$service) {
            $this->addFlash('error', 'Professionnel ou service introuvable.');
            return $this->redirectToRoute('professional_list');
        }

        $booking = new Booking();
        $booking->setUser($this->getUser());
        $booking->setProfessional($professional);
        $booking->setService($service);
        $booking->setBookingDate(new \DateTime($request->request->get('date')));
        $booking->setBookingTime(new \DateTime($request->request->get('time')));
        $booking->setNotes($request->request->get('notes'));
        $booking->setTotalPrice($service->getPrice());
        $booking->setStatus('pending');

        $em->persist($booking);
        $em->flush();

        $this->addFlash('success', 'Réservation envoyée ! Le professionnel vous contactera bientôt.');
        return $this->redirectToRoute('user_bookings');
    }

    #[Route('/booking/{id}/cancel', name: 'booking_cancel', methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function cancel(
        Booking $booking,
        EntityManagerInterface $em
    ): Response {
        if ($booking->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        $booking->setStatus('cancelled');
        $booking->setUpdatedAt(new \DateTimeImmutable());
        $em->flush();

        $this->addFlash('success', 'Réservation annulée avec succès.');
        return $this->redirectToRoute('user_bookings');
    }
}
