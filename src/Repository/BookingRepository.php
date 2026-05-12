<?php

namespace App\Repository;

use App\Entity\Booking;
use App\Entity\Professional;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class BookingRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Booking::class);
    }

    public function findByUser(User $user): array
    {
        return $this->createQueryBuilder('b')
            ->leftJoin('b.professional', 'p')
            ->leftJoin('b.service', 's')
            ->leftJoin('p.category', 'c')
            ->addSelect('p', 's', 'c')
            ->where('b.user = :user')
            ->setParameter('user', $user)
            ->orderBy('b.bookingDate', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findAvailableSlots(Professional $pro, \DateTimeInterface $date): array
    {
        $booked = $this->createQueryBuilder('b')
            ->select('b.bookingTime')
            ->where('b.professional = :pro')
            ->andWhere('b.bookingDate = :date')
            ->andWhere('b.status != :cancelled')
            ->setParameter('pro', $pro)
            ->setParameter('date', $date)
            ->setParameter('cancelled', 'cancelled')
            ->getQuery()
            ->getResult();

        $bookedTimes = array_map(
            fn($row) => ($row['bookingTime'] instanceof \DateTimeInterface)
                ? $row['bookingTime']->format('H:i')
                : substr((string) $row['bookingTime'], 0, 5),
            $booked
        );

        $slots = [];
        $start = new \DateTime('08:00');
        $end   = new \DateTime('18:00');

        while ($start < $end) {
            $time = $start->format('H:i');
            $slots[] = ['time' => $time, 'available' => !in_array($time, $bookedTimes)];
            $start->modify('+60 minutes');
        }

        return $slots;
    }
}
