<?php

namespace App\DataFixtures;

use App\Entity\Booking;
use App\Entity\Category;
use App\Entity\Professional;
use App\Entity\ProfessionalSchedule;
use App\Entity\Review;
use App\Entity\Service;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(private UserPasswordHasherInterface $hasher) {}

    public function load(ObjectManager $manager): void
    {
        // ── Categories ────────────────────────────────────────────────
        $categories = [];
        $catData = [
            ['name' => 'Plomberie',    'icon' => '🔧', 'slug' => 'plomberie',    'color' => '#3b82f6', 'desc' => 'Réparation de fuites, installation sanitaire, débouchage.'],
            ['name' => 'Électricité',  'icon' => '⚡', 'slug' => 'electricite',  'color' => '#f59e0b', 'desc' => 'Installation, dépannage électrique, mise aux normes.'],
            ['name' => 'Climatisation','icon' => '❄️', 'slug' => 'climatisation','color' => '#06b6d4', 'desc' => 'Pose, entretien et réparation de climatiseurs.'],
            ['name' => 'Peinture',     'icon' => '🎨', 'slug' => 'peinture',     'color' => '#8b5cf6', 'desc' => 'Peinture intérieure et extérieure, décoration.'],
            ['name' => 'Jardinage',    'icon' => '🌿', 'slug' => 'jardinage',    'color' => '#22c55e', 'desc' => 'Aménagement paysager, taille, arrosage, plantation.'],
            ['name' => 'Déménagement', 'icon' => '📦', 'slug' => 'demenagement', 'color' => '#f97316', 'desc' => 'Transport de meubles, emballage et déménagement.'],
            ['name' => 'Nettoyage',    'icon' => '🧹', 'slug' => 'nettoyage',    'color' => '#ec4899', 'desc' => 'Ménage à domicile, nettoyage après travaux, désinfection.'],
            ['name' => 'Serrurerie',   'icon' => '🔑', 'slug' => 'serrurerie',   'color' => '#6366f1', 'desc' => 'Ouverture de portes, pose de serrures, blindage.'],
            ['name' => 'Mécanique',    'icon' => '🔩', 'slug' => 'mecanique',    'color' => '#64748b', 'desc' => 'Révision, freinage, vidange, diagnostic électronique.'],
            ['name' => 'Bricolage',    'icon' => '🪛', 'slug' => 'bricolage',    'color' => '#a16207', 'desc' => 'Montage de meubles, petites réparations, étagères.'],
        ];

        foreach ($catData as $d) {
            $cat = new Category();
            $cat->setName($d['name'])->setIcon($d['icon'])->setSlug($d['slug'])
                ->setColor($d['color'])->setDescription($d['desc']);
            $manager->persist($cat);
            $categories[$d['slug']] = $cat;
        }

        // ── Test users ────────────────────────────────────────────────
        $admin = new User();
        $admin->setEmail('admin@homeservice.tn')->setFirstName('Admin')->setLastName('HomeService')
              ->setRoles(['ROLE_USER', 'ROLE_ADMIN'])->setPhone('+216 71 000 000')->setCity('Tunis')
              ->setPassword($this->hasher->hashPassword($admin, 'Admin1234!'));
        $manager->persist($admin);

        $testUser = new User();
        $testUser->setEmail('user@homeservice.tn')->setFirstName('Abyr')->setLastName('Khemiri')
                 ->setPhone('+216 22 111 222')->setCity('Bizerte')
                 ->setPassword($this->hasher->hashPassword($testUser, 'User1234!'));
        $manager->persist($testUser);

        $user2 = new User();
        $user2->setEmail('malek@homeservice.tn')->setFirstName('Malek')->setLastName('Lassouad')
              ->setPhone('+216 22 333 444')->setCity('Sousse')
              ->setPassword($this->hasher->hashPassword($user2, 'User1234!'));
        $manager->persist($user2);

        $user3 = new User();
        $user3->setEmail('ahmed@homeservice.tn')->setFirstName('Ahmed')->setLastName('Jemai')
              ->setPhone('+216 22 555 666')->setCity('Monastir')
              ->setPassword($this->hasher->hashPassword($user3, 'User1234!'));
        $manager->persist($user3);

        // ── Professionals ─────────────────────────────────────────────
        $prosData = [
            [
                'firstName' => 'Ahmed', 'lastName' => 'Ben Salah',
                'email' => 'ahmed.bensalah@pro.tn', 'phone' => '+216 71 111 001',
                'city' => 'Tunis', 'bio' => "Plombier professionnel avec 10 ans d'expérience. Interventions rapides 24/7, garantie sur tous les travaux. Spécialisé dans la réparation de fuites, l'installation de chauffe-eau et la plomberie sanitaire.",
                'photo' => 'https://plus.unsplash.com/premium_photo-1664298589198-b15ff5382648?w=600&auto=format&fit=crop&q=60',
                'experience' => 10, 'priceMin' => '40', 'priceMax' => '55',
                'verified' => true, 'available' => true, 'category' => 'plomberie',
                'services' => [
                    ['name' => 'Réparation de fuite', 'desc' => "Détection et réparation de fuites d'eau.", 'price' => '45', 'duration' => 60],
                    ['name' => 'Installation chauffe-eau', 'desc' => 'Pose et remplacement de chauffe-eau.', 'price' => '150', 'duration' => 180],
                    ['name' => 'Débouchage canalisation', 'desc' => 'Débouchage et nettoyage de canalisations.', 'price' => '55', 'duration' => 90],
                    ['name' => 'Installation sanitaire', 'desc' => 'Pose de WC, lavabo, baignoire.', 'price' => '200', 'duration' => 240],
                ],
                'reviews' => [
                    ['author' => 0, 'rating' => 5, 'comment' => "Excellent travail, très professionnel. Fuite réparée en moins d'une heure. Je recommande vivement !", 'days' => 47],
                    ['author' => 1, 'rating' => 5, 'comment' => 'Très réactif et compétent. Prix juste pour la qualité du service. Reviendra sans hésiter.', 'days' => 60],
                    ['author' => 2, 'rating' => 4, 'comment' => 'Bon travail, ponctuel. Quelques petits détails à revoir mais globalement très satisfait.', 'days' => 70],
                ],
            ],
            [
                'firstName' => 'Ines', 'lastName' => 'Trabelsi',
                'email' => 'ines.trabelsi@pro.tn', 'phone' => '+216 73 111 002',
                'city' => 'Sousse', 'bio' => 'Électricienne qualifiée pour installations et dépannages résidentiels. Respect total des normes de sécurité. Spécialisée dans les tableaux électriques, la domotique et l\'éclairage LED.',
                'photo' => 'https://images.unsplash.com/photo-1657664066042-c59e5f84b7a8?q=80&w=400&auto=format&fit=crop',
                'experience' => 8, 'priceMin' => '50', 'priceMax' => '65',
                'verified' => true, 'available' => true, 'category' => 'electricite',
                'services' => [
                    ['name' => 'Remplacement tableau électrique', 'desc' => 'Mise aux normes du tableau.', 'price' => '300', 'duration' => 240],
                    ['name' => 'Dépannage électrique', 'desc' => 'Diagnostic et réparation panne électrique.', 'price' => '55', 'duration' => 60],
                    ['name' => 'Installation prise / interrupteur', 'desc' => 'Pose de prises et interrupteurs.', 'price' => '40', 'duration' => 45],
                    ['name' => 'Éclairage LED', 'desc' => 'Installation éclairage LED intérieur.', 'price' => '80', 'duration' => 120],
                ],
                'reviews' => [
                    ['author' => 0, 'rating' => 5, 'comment' => 'Ines est fantastique. Elle a refait tout mon tableau électrique avec soin et efficacité.', 'days' => 22],
                    ['author' => 1, 'rating' => 5, 'comment' => 'Professionnelle, rapide et très compétente. Tarif très raisonnable. Je la recommande à tous.', 'days' => 31],
                    ['author' => 2, 'rating' => 5, 'comment' => "Service impeccable du début à la fin. Ines explique bien ce qu'elle fait. Très appréciable.", 'days' => 42],
                ],
            ],
            [
                'firstName' => 'Salma', 'lastName' => 'Gharbi',
                'email' => 'salma.gharbi@pro.tn', 'phone' => '+216 74 111 003',
                'city' => 'Sfax', 'bio' => 'Service de ménage écologique avec produits naturels. Sérieuse, ponctuelle et très organisée. Spécialisée dans le nettoyage après travaux, la désinfection et le ménage régulier.',
                'photo' => 'https://media.istockphoto.com/id/2214454996/fr/photo/femme-de-m%C3%A9nage-passant-laspirateur-sur-le-tapis-dans-une-chambre-dh%C3%B4tel.webp?a=1&b=1&s=612x612&w=0&k=20',
                'experience' => 6, 'priceMin' => '20', 'priceMax' => '30',
                'verified' => true, 'available' => true, 'category' => 'nettoyage',
                'services' => [
                    ['name' => 'Ménage régulier', 'desc' => 'Entretien hebdomadaire ou bimensuel.', 'price' => '25', 'duration' => 120],
                    ['name' => 'Nettoyage après travaux', 'desc' => 'Nettoyage complet après rénovation.', 'price' => '80', 'duration' => 240],
                    ['name' => 'Désinfection complète', 'desc' => 'Désinfection totale des locaux.', 'price' => '60', 'duration' => 180],
                ],
                'reviews' => [
                    ['author' => 0, 'rating' => 4, 'comment' => 'Excellent ménage avec des produits écologiques. Très satisfaite du résultat.', 'days' => 27],
                    ['author' => 1, 'rating' => 5, 'comment' => 'Salma est très sérieuse et consciencieuse. Je fais appel à elle régulièrement.', 'days' => 44],
                ],
            ],
            [
                'firstName' => 'Karim', 'lastName' => 'Jaziri',
                'email' => 'karim.jaziri@pro.tn', 'phone' => '+216 72 111 004',
                'city' => 'Bizerte', 'bio' => "Mécanicien automobile expérimenté. Diagnostic électronique et réparations toutes marques. 15 ans d'expérience dans la mécanique auto et la climatisation automobile.",
                'photo' => 'https://images.unsplash.com/photo-1509255502519-c134189a24a9?q=80&w=400&auto=format&fit=crop',
                'experience' => 15, 'priceMin' => '55', 'priceMax' => '70',
                'verified' => true, 'available' => false, 'category' => 'mecanique',
                'services' => [
                    ['name' => 'Diagnostic électronique', 'desc' => 'Lecture des codes erreur OBD.', 'price' => '60', 'duration' => 60],
                    ['name' => 'Révision complète', 'desc' => 'Vidange, filtres, bougies.', 'price' => '120', 'duration' => 180],
                    ['name' => 'Freinage', 'desc' => 'Remplacement plaquettes et disques.', 'price' => '80', 'duration' => 120],
                    ['name' => 'Climatisation auto', 'desc' => 'Recharge et réparation clim auto.', 'price' => '70', 'duration' => 90],
                ],
                'reviews' => [
                    ['author' => 0, 'rating' => 5, 'comment' => 'Karim a diagnostiqué et réparé ma voiture en quelques heures. Vraiment impressionnant.', 'days' => 29],
                    ['author' => 1, 'rating' => 4, 'comment' => 'Très compétent. Bon rapport qualité-prix. Délai respecté.', 'days' => 50],
                    ['author' => 2, 'rating' => 5, 'comment' => 'Excellent mécanicien. Il explique bien les problèmes et donne des conseils utiles.', 'days' => 61],
                ],
            ],
            [
                'firstName' => 'Rim', 'lastName' => 'Ben Amor',
                'email' => 'rim.benamor@pro.tn', 'phone' => '+216 72 111 005',
                'city' => 'Nabeul', 'bio' => "Peintre décoratrice spécialisée en finitions modernes et peinture écologique. 7 ans d'expérience en décoration intérieure, façades et papier peint haut de gamme.",
                'photo' => 'https://images.unsplash.com/photo-1531796311868-83672cd144f3?q=80&w=400&auto=format&fit=crop',
                'experience' => 7, 'priceMin' => '35', 'priceMax' => '50',
                'verified' => true, 'available' => true, 'category' => 'peinture',
                'services' => [
                    ['name' => 'Peinture intérieure', 'desc' => 'Peinture murs et plafonds intérieur.', 'price' => '40', 'duration' => 480],
                    ['name' => 'Décoration murale', 'desc' => 'Papier peint, stickers, enduits décoratifs.', 'price' => '55', 'duration' => 360],
                    ['name' => 'Peinture façade', 'desc' => 'Ravalement et peinture extérieure.', 'price' => '50', 'duration' => 480],
                ],
                'reviews' => [
                    ['author' => 0, 'rating' => 5, 'comment' => 'Rim a transformé notre salon. Travail soigné et couleurs parfaitement choisies.', 'days' => 24],
                    ['author' => 1, 'rating' => 4, 'comment' => 'Bonne qualité de travail, finitions impeccables. Légèrement en retard mais le résultat est top.', 'days' => 40],
                ],
            ],
            [
                'firstName' => 'Walid', 'lastName' => 'Saidi',
                'email' => 'walid.saidi@pro.tn', 'phone' => '+216 73 111 006',
                'city' => 'Monastir', 'bio' => "Création et entretien de jardins. Aménagement paysager et systèmes d'arrosage automatique. 12 ans d'expérience en horticulture et conception de jardins.",
                'photo' => 'https://media.istockphoto.com/id/2207150736/fr/photo/jardinier-professionnel-taillant-la-haie.webp?a=1&b=1&s=612x612&w=0&k=20',
                'experience' => 12, 'priceMin' => '30', 'priceMax' => '45',
                'verified' => true, 'available' => true, 'category' => 'jardinage',
                'services' => [
                    ['name' => 'Entretien jardin', 'desc' => 'Tonte, taille et désherbage.', 'price' => '35', 'duration' => 120],
                    ['name' => 'Aménagement paysager', 'desc' => 'Conception et création de jardin.', 'price' => '200', 'duration' => 480],
                    ['name' => "Système d'arrosage", 'desc' => 'Installation arrosage automatique.', 'price' => '150', 'duration' => 360],
                    ['name' => 'Plantation', 'desc' => 'Achat et plantation de végétaux.', 'price' => '40', 'duration' => 120],
                ],
                'reviews' => [
                    ['author' => 0, 'rating' => 5, 'comment' => 'Walid a complètement revu notre jardin. Créatif, compétent et passionné par son métier.', 'days' => 26],
                    ['author' => 1, 'rating' => 5, 'comment' => "Excellent jardinier, écoute bien les besoins. Notre jardin n'a jamais été aussi beau.", 'days' => 37],
                ],
            ],
        ];

        $reviewUsers = [$testUser, $user2, $user3];

        foreach ($prosData as $d) {
            $pro = new Professional();
            $pro->setFirstName($d['firstName'])->setLastName($d['lastName'])
                ->setEmail($d['email'])->setPhone($d['phone'])
                ->setCity($d['city'])->setBio($d['bio'])
                ->setPhoto($d['photo'])->setExperienceYears($d['experience'])
                ->setPriceMin($d['priceMin'])->setPriceMax($d['priceMax'])
                ->setIsVerified($d['verified'])->setIsAvailable($d['available'])
                ->setCategory($categories[$d['category']]);

            $manager->persist($pro);

            foreach ($d['services'] as $sData) {
                $svc = new Service();
                $svc->setName($sData['name'])->setDescription($sData['desc'])
                    ->setPrice($sData['price'])->setDuration($sData['duration'])
                    ->setProfessional($pro);
                $manager->persist($svc);
            }

            foreach ($d['reviews'] as $rData) {
                $rev = new Review();
                $rev->setProfessional($pro)
                    ->setUser($reviewUsers[$rData['author']])
                    ->setRating($rData['rating'])
                    ->setComment($rData['comment'])
                    ->setCreatedAt(new \DateTimeImmutable('-' . $rData['days'] . ' days'));
                $manager->persist($rev);
            }

            // Mon-Fri schedule
            for ($day = 0; $day <= 4; $day++) {
                $sch = new ProfessionalSchedule();
                $sch->setDayOfWeek($day)
                    ->setStartTime(new \DateTime('08:00'))
                    ->setEndTime(new \DateTime('18:00'))
                    ->setIsAvailable(true)
                    ->setProfessional($pro);
                $manager->persist($sch);
            }

            // Saturday for verified professionals
            if ($d['verified']) {
                $sat = new ProfessionalSchedule();
                $sat->setDayOfWeek(5)
                    ->setStartTime(new \DateTime('09:00'))
                    ->setEndTime(new \DateTime('13:00'))
                    ->setIsAvailable(true)
                    ->setProfessional($pro);
                $manager->persist($sat);
            }
        }

        $manager->flush();
    }
}
