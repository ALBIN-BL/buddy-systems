<?php

namespace App\Repository;

use App\Controller\PageType;
use App\Entity\Reporting;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Reporting>
 */
class ReportingRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Reporting::class);
    }

    /**
     * @param User|null $moderator Only usefull if the Page type is PERSONNAL
     *
     * @return Reporting[]
     */
    public function getPage(int $pageNumber, PageType $type, ?User $moderator = null): array
    {
        $qb = $this->createQueryBuilder('r')
            // On "joint" les relations et on les "sélectionne" immédiatement
            ->leftJoin('r.author', 'a')
            ->addSelect('a')
            ->leftJoin('r.chat', 'c')
            ->addSelect('c')
            // Ajoutez d'autres jointures si vous affichez d'autres relations dans Twig
        ;

        match ($type) {
            PageType::DONE => $qb->andWhere('r.moderator IS NOT NULL'),
            PageType::TODO => $qb->andWhere('r.moderator IS NULL'),
            PageType::PERSONNAL => $qb->andWhere('r.moderator = :moderator')
                ->setParameter('moderator', $moderator),
        };

        return $qb
            ->setFirstResult(($pageNumber - 1) * 25)
            ->setMaxResults(25)
            ->getQuery()
            ->getResult();
    }

    public function getNumberOfPage(PageType $type, ?User $moderator = null): int
    {
        $qb = $this->createQueryBuilder('r')
            ->select('COUNT(r)');
        match ($type) {
            PageType::DONE => $qb->where('r.moderator IS NOT NULL'),
            PageType::TODO => $qb->where('r.moderator IS NULL'),
            PageType::PERSONNAL => $qb->where('r.moderator = :moderator')
                ->setParameter('moderator', $moderator),
        };

        return $qb
            ->getQuery()
            ->getResult()[0][1] / 25 + 1;
    }

    public function findWithRelations(int $id): ?Reporting
    {
        return $this->createQueryBuilder('r')
            ->leftJoin('r.chat', 'c')->addSelect('c')
            ->leftJoin('c.sender', 's')->addSelect('s')
            // Ajoutez d'autres jointures si nécessaire (ex: r.author)
            ->where('r.id = :id')
            ->setParameter('id', $id)
            ->getQuery()
            ->getOneOrNullResult();
    }

    //    /**
    //     * @return Reporting[] Returns an array of Reporting objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('r')
    //            ->andWhere('r.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('r.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Reporting
    //    {
    //        return $this->createQueryBuilder('r')
    //            ->andWhere('r.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
