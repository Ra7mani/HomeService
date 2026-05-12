<?php

namespace App\Repository;

use App\Entity\Professional;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class ProfessionalRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Professional::class);
    }

    public function findWithFilters(array $filters): array
    {
        $qb = $this->createQueryBuilder('p')
            ->leftJoin('p.category', 'c')
            ->leftJoin('p.reviews', 'r')
            ->addSelect('c')
            ->groupBy('p.id');

        if (!empty($filters['category'])) {
            $qb->andWhere('c.slug = :category')
               ->setParameter('category', $filters['category']);
        }

        if (!empty($filters['city'])) {
            $qb->andWhere('p.city LIKE :city')
               ->setParameter('city', '%' . $filters['city'] . '%');
        }

        if (!empty($filters['rating'])) {
            $qb->having('AVG(r.rating) >= :rating OR (COUNT(r.id) = 0 AND :rating <= 0)')
               ->setParameter('rating', $filters['rating']);
        }

        if (!empty($filters['query'])) {
            $qb->andWhere(
                $qb->expr()->orX(
                    'p.firstName LIKE :q',
                    'p.lastName LIKE :q',
                    'p.bio LIKE :q',
                    'c.name LIKE :q'
                )
            )->setParameter('q', '%' . $filters['query'] . '%');
        }

        if (!empty($filters['price'])) {
            $qb->andWhere('p.priceMin <= :price')
               ->setParameter('price', $filters['price']);
        }

        $sort = $filters['sort'] ?? 'verified';
        match ($sort) {
            'rating'     => $qb->orderBy('AVG(r.rating)', 'DESC'),
            'price_asc'  => $qb->orderBy('p.priceMin', 'ASC'),
            'price_desc' => $qb->orderBy('p.priceMin', 'DESC'),
            'newest'     => $qb->orderBy('p.createdAt', 'DESC'),
            default      => $qb->orderBy('p.isVerified', 'DESC'),
        };

        return $qb->getQuery()->getResult();
    }

    public function findFeatured(int $limit = 6): array
    {
        return $this->createQueryBuilder('p')
            ->leftJoin('p.category', 'c')
            ->addSelect('c')
            ->where('p.isVerified = true')
            ->orderBy('p.createdAt', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }
}
