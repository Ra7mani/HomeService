<?php

namespace App\Controller;

use App\Form\ProfileFormType;
use App\Repository\BookingRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserController extends AbstractController
{
    #[Route('/mon-profil', name: 'user_profile')]
    #[IsGranted('ROLE_USER')]
    public function profile(BookingRepository $bookingRepo): Response
    {
        $user     = $this->getUser();
        $bookings = $bookingRepo->findByUser($user);

        return $this->render('user/profile.html.twig', [
            'user'          => $user,
            'booking_count' => count($bookings),
            'confirmed_count' => count(array_filter($bookings, fn($b) => $b->getStatus() === 'confirmed')),
            'review_count'  => $user->getReviews()->count(),
        ]);
    }

    #[Route('/mon-profil/modifier', name: 'user_profile_edit', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_USER')]
    public function editProfile(
        Request $request,
        EntityManagerInterface $em
    ): Response {
        $user = $this->getUser();
        $form = $this->createForm(ProfileFormType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $photoFile = $form->get('profilePhotoFile')->getData();
            if ($photoFile) {
                $filename = uniqid() . '.' . $photoFile->guessExtension();
                $photoFile->move(
                    $this->getParameter('photos_directory'),
                    $filename
                );
                $user->setProfilePhoto($filename);
            }
            $user->setUpdatedAt(new \DateTimeImmutable());
            $em->flush();

            $this->addFlash('success', 'Profil mis à jour avec succès !');
            return $this->redirectToRoute('user_profile');
        }

        return $this->render('user/profile_edit.html.twig', [
            'form' => $form->createView(),
            'user' => $user,
        ]);
    }

    #[Route('/mes-reservations', name: 'user_bookings')]
    #[IsGranted('ROLE_USER')]
    public function bookings(BookingRepository $repo): Response
    {
        $bookings = $repo->findByUser($this->getUser());

        $grouped = [
            'all'       => $bookings,
            'pending'   => array_values(array_filter($bookings, fn($b) => $b->getStatus() === 'pending')),
            'confirmed' => array_values(array_filter($bookings, fn($b) => $b->getStatus() === 'confirmed')),
            'completed' => array_values(array_filter($bookings, fn($b) => $b->getStatus() === 'completed')),
            'cancelled' => array_values(array_filter($bookings, fn($b) => $b->getStatus() === 'cancelled')),
        ];

        return $this->render('user/bookings.html.twig', [
            'user'     => $this->getUser(),
            'bookings' => $bookings,
            'grouped'  => $grouped,
        ]);
    }

    #[Route('/parametres', name: 'user_settings', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_USER')]
    public function settings(
        Request $request,
        EntityManagerInterface $em,
        UserPasswordHasherInterface $hasher
    ): Response {
        $user = $this->getUser();

        if ($request->isMethod('POST')) {
            $action = $request->request->get('action');

            if ($action === 'change_password') {
                $current = $request->request->get('current_password');
                $new     = $request->request->get('new_password');
                $confirm = $request->request->get('confirm_password');

                if (!$hasher->isPasswordValid($user, $current)) {
                    $this->addFlash('error', 'Mot de passe actuel incorrect.');
                } elseif (strlen($new) < 8) {
                    $this->addFlash('error', 'Le nouveau mot de passe doit contenir au moins 8 caractères.');
                } elseif ($new !== $confirm) {
                    $this->addFlash('error', 'Les mots de passe ne correspondent pas.');
                } else {
                    $user->setPassword($hasher->hashPassword($user, $new));
                    $user->setUpdatedAt(new \DateTimeImmutable());
                    $em->flush();
                    $this->addFlash('success', 'Mot de passe modifié avec succès !');
                }
            }

            if ($action === 'delete_account') {
                $this->addFlash('info', 'Pour supprimer votre compte, veuillez contacter le support à support@homeservice.tn.');
            }

            return $this->redirectToRoute('user_settings');
        }

        return $this->render('user/settings.html.twig', [
            'user' => $user,
        ]);
    }
}
