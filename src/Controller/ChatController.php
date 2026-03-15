<?php

namespace App\Controller;

use App\Entity\Chat;
use App\Entity\Group;
use App\Entity\User;
use App\Repository\ChatRepository;
use App\Repository\GroupRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ChatController extends AbstractController
{
    #[Route('/chat', name: 'app_chat')]
    public function index(UserRepository $userRepository, GroupRepository $groupRepository): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');

        $user = $userRepository->findOneBy(['email' => $this->getUser()->getUserIdentifier()]);

        $groups = $groupRepository->findByUser($user);

        // Redirect to the page with the conversation
        if (count($groups) > 0) {
            return $this->redirectToRoute('app_chat_show', ['id' => $groups[0]->getId()]);
        } else {
            return $this->redirectToRoute('app_chat_show', ['id' => -1]);
        }
    }

    #[Route('/chat/{id}')]
    public function show(UserRepository $userRepository, GroupRepository $groupRepository, int $id): Response
    {
        // Only connected user can chat
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        $user = $userRepository->findOneBy(['email' => $this->getUser()->getUserIdentifier()]);

        /*if (!$groupRepository->isuserInGroup($user, $id)) {
            return $this->redirectToRoute('app_accueil');
        }*/

        // Get all the info to display the page (except the conversation)
        $groups = $groupRepository->findByUser($user);
        $groupsInfo = [];
        foreach ($groups as $group) {
            $groupsInfo[$group->getId()] = $groupRepository->getInfosForChats($group->getId(), $user->getId());
        }

        return $this->render('chat/index.html.twig', [
            'controller_name' => 'ChatController',
            'groupsInfo' => $groupsInfo,
            'id' => $id,
        ]);
    }

    #[Route('/chat/{id}/message', name: 'app_chat_message')]
    public function getMessages(ChatRepository $chatRepository, int $id): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        $chats = $chatRepository->getChatByGroupId($id);

        return $this->render('chat/_conversation.html.twig', [
            'chats' => $chats,
        ]);
    }

    #[Route('/chat/{id}/register', name: 'app_chat_register', methods: ['POST', 'GET'])]
    public function registerMessage(EntityManagerInterface $entityManagerinterface, GroupRepository $groupRepository, Request $request, int $id): JsonResponse|Response
    {
        if ($request->isMethod('GET')) {
            // Redirect to the chat homepage for example
            return $this->redirectToRoute('app_accueil', ['id' => $id]);
        }
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED_FULLY');
        // Get all the data
        /** @var User $user */
        $user = $this->getUser();
        if (!$user) {
            return $this->json(['error' => 'Vous devez être connecté'], 403);
        }

        if (!$groupRepository->isuserInGroup($user, $id)) {
            $this->redirectToRoute('app_accueil');
        }

        $data = json_decode($request->getContent(), true);

        if (!isset($data['content']) || !isset($data['groupId'])) {
            return $this->json(['error' => 'Message ou id du groupe vide'], 400);
        }

        // put the new chat into the db

        $chat = new Chat();
        $group = $groupRepository->findOneBy(['id' => $data['groupId']]);
        $chat->setDatecreation(new \DateTime())->setMessage($data['content'])->setSender($user)->addGroup($group);

        $entityManagerinterface->persist($chat);

        $entityManagerinterface->flush();

        return $this->json([
            'status' => 'success',
        ]);
    }

    #[Route('/chat/start/{id}', name: 'app_chat_start')]
    #[IsGranted('ROLE_USER')]
    public function startChat(User $targetUser, EntityManagerInterface $entityManager): Response
    {
        /** @var User $currentUser */
        $currentUser = $this->getUser();

        // We prevent ourselves from talking to oneself
        if ($currentUser === $targetUser) {
            return $this->redirectToRoute('app_chat');
        }

        // We check if a conversation already exists between these 2 people
        foreach ($currentUser->getGroups() as $group) {
            if (2 === $group->getUsers()->count() && $group->getUsers()->contains($targetUser)) {
                return $this->redirectToRoute('app_chat_show', ['id' => $group->getId()]);
            }
        }

        // Creation of the new group
        $newGroup = new Group();

        $currentUser->addGroup($newGroup);
        $targetUser->addGroup($newGroup);

        $entityManager->persist($newGroup);
        $entityManager->flush();

        return $this->redirectToRoute('app_chat_show', ['id' => $newGroup->getId()]);
    }
}

class GroupInfo
{
    private int $id;
    private array $users;
    private int $timeSince;
    private string $lastMessages;
    private ?string $profilePicture = null;

    public function __construct(int $id, array $users, \DateTime $timeSince, string $lastMessages, ?string $profilePicture = null)
    {
        $this->id = $id;
        $this->users = $users;
        $this->timeSince = (new \DateTime())->diff($timeSince)->h;
        $this->lastMessages = $lastMessages;
        if (null !== $profilePicture) {
            $this->profilePicture = base64_encode($profilePicture);
        }
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getUsers(): array
    {
        return $this->users;
    }

    public function getProfilePicture(): ?string
    {
        return $this->profilePicture;
    }

    public function getLastMessages(): string
    {
        return $this->lastMessages;
    }

    public function getTimeSince(): int
    {
        return $this->timeSince;
    }
}
