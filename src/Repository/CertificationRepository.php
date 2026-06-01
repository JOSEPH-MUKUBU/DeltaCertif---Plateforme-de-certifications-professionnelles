<?php

namespace App\Repository;

use App\Entity\Certification;
use App\Enum\CategorieEnum;
use App\Enum\LangueEnum;
use App\Enum\NiveauEnum;
use App\Enum\OrganismeEnum;
use App\Enum\StatutEnum;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Certification>
 */
class CertificationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Certification::class);
    }

    public function findPublished(): array
    {
        return $this->createQueryBuilder('c')
            ->where('c.statut = :statut')
            ->setParameter('statut', StatutEnum::PUBLIE)
            ->orderBy('c.publishedAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function createFilteredQueryBuilder(
        ?OrganismeEnum $organisme = null,
        ?NiveauEnum $niveau = null,
        ?CategorieEnum $categorie = null,
        ?LangueEnum $langue = null,
        ?bool $examBlancDisponible = null,
        string $search = '',
        string $orderBy = 'recent'
    ): QueryBuilder {
        $qb = $this->createQueryBuilder('c')
            ->where('c.statut = :statut')
            ->setParameter('statut', StatutEnum::PUBLIE);

        if ($organisme) {
            $qb->andWhere('c.organisme = :organisme')
                ->setParameter('organisme', $organisme);
        }

        if ($niveau) {
            $qb->andWhere('c.niveau = :niveau')
                ->setParameter('niveau', $niveau);
        }

        if ($categorie) {
            $qb->andWhere('c.categorie = :categorie')
                ->setParameter('categorie', $categorie);
        }

        if ($langue) {
            $qb->andWhere('c.langue = :langue')
                ->setParameter('langue', $langue);
        }

        if ($examBlancDisponible === true) {
            $qb->leftJoin('c.questions', 'q')
                ->groupBy('c.id')
                ->having('COUNT(q.id) >= :minQuestions')
                ->setParameter('minQuestions', 10);
        }

        if ($search) {
            $qb->andWhere('c.nom LIKE :search OR c.description LIKE :search OR c.organisme LIKE :search')
                ->setParameter('search', '%' . $search . '%');
        }

        switch ($orderBy) {
            case 'popular':
                $qb->orderBy('c.nbVues', 'DESC');
                break;
            case 'rating':
                $qb->leftJoin('c.ratings', 'r')
                    ->groupBy('c.id')
                    ->orderBy('AVG(r.note)', 'DESC');
                break;
            case 'recent':
            default:
                $qb->orderBy('c.publishedAt', 'DESC');
                break;
        }

        return $qb;
    }

    public function findByFilters(
        ?OrganismeEnum $organisme = null,
        ?NiveauEnum $niveau = null,
        ?CategorieEnum $categorie = null,
        ?LangueEnum $langue = null,
        ?bool $examBlancDisponible = null,
        string $search = '',
        string $orderBy = 'recent'
    ): array {
        return $this->createFilteredQueryBuilder(
            $organisme,
            $niveau,
            $categorie,
            $langue,
            $examBlancDisponible,
            $search,
            $orderBy
        )
            ->getQuery()
            ->getResult();
    }

    public function findPopular(int $limit = 10): array
    {
        return $this->createQueryBuilder('c')
            ->where('c.statut = :statut')
            ->setParameter('statut', StatutEnum::PUBLIE)
            ->orderBy('c.nbVues', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    public function findRecent(int $limit = 10): array
    {
        return $this->createQueryBuilder('c')
            ->where('c.statut = :statut')
            ->setParameter('statut', StatutEnum::PUBLIE)
            ->orderBy('c.publishedAt', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    public function findBySlug(string $slug): ?Certification
    {
        return $this->createQueryBuilder('c')
            ->where('c.slug = :slug')
            ->andWhere('c.statut = :statut')
            ->setParameter('slug', $slug)
            ->setParameter('statut', StatutEnum::PUBLIE)
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function save(Certification $certification, bool $flush = false): void
    {
        $this->getEntityManager()->persist($certification);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }
}
