<?php

namespace App\Repository;

use App\Entity\Certification;
use App\Entity\Question;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Question>
 */
class QuestionRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Question::class);
    }

    public function findRandomByCertification(Certification $certification, int $limit): array
    {
        $qb = $this->createQueryBuilder('q')
            ->where('q.certification = :certification')
            ->andWhere('q.valideParAdmin = true')
            ->setParameter('certification', $certification);

        // Récupérer tous les IDs
        $ids = array_column(
            $qb->select('q.id')->getQuery()->getArrayResult(),
            'id'
        );

        // Mélanger aléatoirement
        shuffle($ids);

        // Prendre les N premiers
        $selectedIds = array_slice($ids, 0, $limit);

        if (empty($selectedIds)) {
            return [];
        }

        // Récupérer les questions complètes
        return $this->createQueryBuilder('q')
            ->where('q.id IN (:ids)')
            ->setParameter('ids', $selectedIds)
            ->getQuery()
            ->getResult();
    }

    public function findValidatedByCertification(Certification $certification): array
    {
        return $this->createQueryBuilder('q')
            ->where('q.certification = :certification')
            ->andWhere('q.valideParAdmin = true')
            ->setParameter('certification', $certification)
            ->getQuery()
            ->getResult();
    }

    public function countByCertification(Certification $certification): int
    {
        return $this->count([
            'certification' => $certification,
            'valideParAdmin' => true
        ]);
    }
}
