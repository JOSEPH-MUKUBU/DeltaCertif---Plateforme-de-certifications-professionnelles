<?php

namespace App\Repository;

use App\Entity\Payment;
use App\Entity\Certification;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Payment>
 */
class PaymentRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Payment::class);
    }

    public function findByStripeSessionId(string $sessionId): ?Payment
    {
        return $this->findOneBy(['stripeSessionId' => $sessionId]);
    }

    public function findSuccessfulByUser(User $user): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.user = :user')
            ->andWhere('p.statut = :statut')
            ->setParameter('user', $user)
            ->setParameter('statut', 'succeeded')
            ->orderBy('p.paidAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function hasSuccessfulPaymentForCertification(User $user, Certification $certification): bool
    {
        $count = $this->createQueryBuilder('p')
            ->select('COUNT(p.id)')
            ->join('p.examen', 'e')
            ->where('p.user = :user')
            ->andWhere('p.statut = :status')
            ->andWhere('e.certification = :certification')
            ->setParameter('user', $user)
            ->setParameter('status', 'succeeded')
            ->setParameter('certification', $certification)
            ->getQuery()
            ->getSingleScalarResult();

        return (int) $count > 0;
    }
}
