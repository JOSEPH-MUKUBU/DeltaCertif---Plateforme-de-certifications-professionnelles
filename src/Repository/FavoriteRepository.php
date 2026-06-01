<?php

namespace App\Repository;

use App\Entity\Favorite;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Favorite>
 */
class FavoriteRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Favorite::class);
    }

    public function isFavorite(User $user, int $certificationId): bool
    {
        return (bool) $this->createQueryBuilder('f')
            ->where('f.user = :user')
            ->andWhere('f.certification = :certificationId')
            ->setParameter('user', $user)
            ->setParameter('certificationId', $certificationId)
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function countByUser(User $user): int
    {
        return $this->count(['user' => $user]);
    }
}
