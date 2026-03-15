<?php

namespace App\Controller;

use App\Repository\ChatRepository;
use App\Repository\EventRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home_connected')]
    public function index(EventRepository $eventRepository, ChatRepository $chatRepository): Response
    {
        $user = $this->getUser();

        if ($user) {
            $inscriptions = $user->getParticipatingEvents()->toArray();
            $organisations = $eventRepository->findBy(['organizer' => $user]);
            $toutesMesActivites = array_unique(array_merge($inscriptions, $organisations), SORT_REGULAR);
            $groups = $user->getGroups();
            $groupIds = [];
            foreach ($groups as $group) {
                $groupIds[] = $group->getId();
            }

            $messagesRecus = [];
            if (!empty($groupIds)) {
                $rawMessages = $chatRepository->createQueryBuilder('c')
                    ->leftJoin('c.sender', 's')
                    ->addSelect('s')
                    ->join('c.groups', 'g')
                    ->where('g.id IN (:groupIds)')
                    ->andWhere('c.sender != :user')
                    ->setParameter('groupIds', $groupIds)
                    ->setParameter('user', $user)
                    ->orderBy('c.datecreation', 'DESC')
                    ->getQuery()
                    ->getResult();

                $tempMessages = [];
                foreach ($rawMessages as $msg) {
                    $senderId = $msg->getSender()->getId();
                    if (!isset($tempMessages[$senderId])) {
                        $tempMessages[$senderId] = $msg;
                    }

                    if (count($tempMessages) >= 3) {
                        break;
                    }
                }
                $messagesRecus = array_values($tempMessages);
            }

            return $this->render('accueil/connected.html.twig', [
                'activites' => $toutesMesActivites,
                'messages' => $messagesRecus,
            ]);
        }

        return $this->redirect('/accueil', 307);
    }
}
