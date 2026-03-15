<?php

namespace App\Repository;

use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Security\Core\Exception\UnsupportedUserException;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\PasswordUpgraderInterface;

/**
 * @extends ServiceEntityRepository<User>
 */
class UserRepository extends ServiceEntityRepository implements PasswordUpgraderInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, User::class);
    }

    //    /**
    //     * @return User[] Returns an array of User objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('u')
    //            ->andWhere('u.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('u.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?User
    //    {
    //        return $this->createQueryBuilder('u')
    //            ->andWhere('u.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
    public function upgradePassword(PasswordAuthenticatedUserInterface $user, string $newHashedPassword): void
    {
        if (!$user instanceof User) {
            throw new UnsupportedUserException(sprintf('Instances of "%s" are not supported.', $user::class));
        }

        $user->setPassword($newHashedPassword);
        $this->getEntityManager()->persist($user);
        $this->getEntityManager()->flush();
    }

    /** Gives all users of a role.
     *
     * @param $role string the role to search. Can be "ROLE_USER", "ROLE_BUDDY" or "ROLE_ADMIN"
     *
     * @return User[] all users founded
     */
    public function findAllByRole(string $role): array
    {
        $role = strtoupper($role);

        return $this->createQueryBuilder('u')
            ->where('u.roles LIKE :role')
            ->setParameter('role', "%{$role}%")
            ->getQuery()
            ->getResult();
    }

    /**
     * @return User[] all buddy ordered by their firstname
     */
    public function findAllBuddyOrderedByFirstname(): array
    {
        return $this->createQueryBuilder('u')
            ->addSelect('l', 'i')
            ->leftJoin('u.languages', 'l')
            ->leftJoin('u.interests', 'i')
            ->where('u.roles LIKE :role')
            ->setParameter(':role', '%ROLE_BUDDY%')
            ->orderBy('u.firstname', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @param array $langID id of every language to search
     *
     * @return User[] every buddies that speak the language ordered by firstname
     */
    public function findAllBuddyByLanguage(array $langID): array
    {
        $qb = $this->createQueryBuilder('u')
            ->join('speak', 's')
            ->where('u.roles LIKE :role')
            ->setParameter(':role', '%ROLE_BUDDY%');

        foreach ($langID as $value) {
            $qb = $qb->andWhere('s.language_id = :langId')
                ->setParameter(':langId', $value);
        }
        $qb = $qb->orderBy('u.firstname', 'ASC')
            ->getQuery()
            ->execute();

        return $qb;
    }

    /**
     * @param array $interest_id id of every interest to search
     *
     * @return User[] every buddies interested in interests ordered by firstname
     */
    public function findAllBuddyByInterests(array $interest_id): array
    {
        $qb = $this->createQueryBuilder('u')
            ->join('have', 'h')
            ->where('u.roles LIKE :role')
            ->setParameter(':role', '%ROLE_BUDDY%');

        foreach ($interest_id as $value) {
            $qb->andWhere('h.interest_id = :interest')
                ->andWhere(':interest', $interest_id);
        }

        return $qb->orderBy('u.firstname', 'ASC')
            ->getQuery()
            ->execute();
    }

    /**
     * @param string $name the name to search
     *
     * @return User[] Every buddy that contains a specific field in his firstname or lastname ordered by firstname
     */
    public function findAllBuddyByName(string $name): array
    {
        return $this->createQueryBuilder('u')
            ->where('u.firstname LIKE UPPER(:name)')
            ->orWhere('u.lastname LIKE UPPER(:name)')
            ->andWhere('u.roles LIKE :role')
            ->setParameter(':name', "%$name%")
            ->setParameter(':role', '%ROLE_BUDDY%')
            ->orderBy('u.firstname', 'ASC')
            ->getQuery()
            ->execute();
    }

    /**
     * @param string $study the study to search
     *
     * @return User[] every buddy of the study ordered by firstname
     */
    public function findAllBuddyByStudy(string $study): array
    {
        return $this->createQueryBuilder('u')
            ->where('u.roles LIKE :role')
            ->andWhere('u.study = :study')
            ->setParameter(':u.studdy', $study)
            ->orderBy('u.firstname', 'ASC')
            ->getQuery()
            ->execute();
    }

    /**
     * @param array $options array of the differents options.
     *                       This array must have 4 keys :
     *                       **language key**, an Array of languages ;
     *                       **interest key**, an Array of interests ;
     *                       **name key**, a string to search by firstname or lastname
     *                       **study key**.
     *
     * @return User[] list of buddys ordered by firstname
     */
    public function findAllBuddyByOptions(array $options): array
    {
        $qb = $this->createQueryBuilder('u')
                    ->addSelect('l', 'i')
                    ->leftJoin('u.languages', 'l')
                    ->leftJoin('u.interests', 'i')
                    ->where('u.roles LIKE :role')
                    ->setParameter(':role', '%ROLE_BUDDY%');

        if (isset($options['name']) && '' !== $options['name']) {
            $qb = $qb->andWhere('UPPER(u.firstname) LIKE UPPER(:name1) OR UPPER(u.lastname) LIKE UPPER(:name2)')
                ->setParameter(':name1', "%{$options['name']}%")
                ->setParameter(':name2', "%{$options['name']}%");
        }

        if (isset($options['language'][0])) {
            $qb = $qb->andWhere('l.id IN (:language)')
                ->setParameter(':language', $options['language']);
        }

        if (isset($options['interest'][0])) {
            $qb = $qb->andWhere('i.id IN (:interest)')
                ->setParameter(':interest', $options['interest']);
        }

        if (isset($options['study'])) {
            $qb = $qb->andWhere('u.study = :study')
                    ->setParameter(':study', $options['study']->getStudy());
        }

        return $qb->orderBy('u.lastname', 'ASC')
                ->getQuery()
                ->execute();
    }
}
