<?php

namespace App\Repository;

use App\Controller\GroupInfo;
use App\Entity\Group;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Group>
 */
class GroupRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Group::class);
    }

    public function findByUser(User $user): array
    {
        return $this->createQueryBuilder('g')
            ->innerJoin('g.users', 'u')
            ->where('u.id = :user')
            ->setParameter('user', $user)
            ->getQuery()
            ->getResult();
    }

    public function getInfosForChats(int $groupId, int $userId): GroupInfo
    {
        // get last chat
        $lastChat = $this->createQueryBuilder('g')
            ->select('c.datecreation', ' c.message')
            ->innerJoin('g.chats', 'c')
            ->where('g.id = :groupId')
            ->setParameter('groupId', $groupId)
            ->orderBy('c.datecreation', 'DESC')
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();

        // Get User from the group (array usersid)
        $users = $this->createQueryBuilder('g')
            ->select('u.firstname', 'u.lastname')
            ->innerJoin('g.users', 'u')
            ->where('g.id = :groupId')
            ->AndWhere('u.id != :userId')
            ->setParameter('groupId', $groupId)
            ->setParameter('userId', $userId)
            ->getQuery()
            ->getResult();

        $profile_pic = null;

        // If only 1 user, get the profile pic
        if (1 === count($users)) {
            $profile_pic = $this->createQueryBuilder('g')
                ->select('u.profilePicture')
                ->innerJoin('g.users', 'u')
                ->where('g.id = :groupId')
                ->AndWhere('u.id != :userId')
                ->setParameter('groupId', $groupId)
                ->setParameter('userId', $userId)
                ->getQuery()
                ->getOneOrNullResult()['profilePicture'];

            // Need to encode the image for twig
            if (null !== $profile_pic) {
                $profile_pic = stream_get_contents($profile_pic);
            }
        }

        // We check if the query found a last message
        if ($lastChat) {
            $date = $lastChat['datecreation'];
            $message = $lastChat['message'];
        } else {
            $date = new \DateTime();
            $message = 'Nouvelle conversation';
        }

        return new GroupInfo($groupId, $users, $date, $message, $profile_pic);
    }

    public function isuserInGroup(User $user, int $id): bool
    {
        return !empty($this->createQueryBuilder('g')
            ->join('g.users', 'u')
            ->where('g.id = :groupId')
            ->andWhere('u.id = :userId')
            ->setParameter('groupId', $id)
            ->setParameter('userId', $user->getId())
            ->getQuery()
            ->getOneOrNullResult());
    }

    //    /**
    //     * @return Group[] Returns an array of Group objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('g')
    //            ->andWhere('g.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('g.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Group
    //    {
    //        return $this->createQueryBuilder('g')
    //            ->andWhere('g.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
