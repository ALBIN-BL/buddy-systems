<?php

namespace App\Controller;

use App\Entity\Adress;
use App\Entity\Chat;
use App\Entity\Group;
use App\Entity\Interest;
use App\Entity\User;
use App\Form\UserInterestType;
use App\Form\UserType;
use App\Repository\ChatRepository;
use App\Repository\GroupRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class ProfileController extends AbstractController
{
    #[Route('/profile/{id}', name: 'app_profile_show', requirements: ['id' => '\d+'], defaults: ['id' => null])]
    #[IsGranted('ROLE_USER')]
    public function show(?User $user, Request $request, EntityManagerInterface $entityManager): Response
    {
        // If there is no ID in the URL, we take the logged-in user
        if (!$user) {
            /** @var User $user */
            $user = $this->getUser();
        }

        $interestForm = null;

        // If we are on my profile, we create the interest form
        if ($user === $this->getUser()) {
            $interestForm = $this->createForm(UserInterestType::class, $user);
            $interestForm->handleRequest($request);

            // Processing of the interest form
            if ($interestForm->isSubmitted() && $interestForm->isValid()) {
                $newInterestsString = $interestForm->get('newInterests')->getData();

                if ($newInterestsString) {
                    $interestNames = explode(',', $newInterestsString);

                    foreach ($interestNames as $name) {
                        $cleanName = ucfirst(trim($name));

                        if (!empty($cleanName)) {
                            // We check if the interest already exists in the database to avoid duplicates
                            $existingInterest = $entityManager->getRepository(Interest::class)->findOneBy(['name' => $cleanName]);

                            if ($existingInterest) {
                                // It exists -> we just connect it to the user
                                $user->addInterest($existingInterest);
                            } else {
                                // It doesn’t exist -> we create it, we persist it, then we link
                                $newInterest = new Interest();
                                $newInterest->setName($cleanName);
                                $entityManager->persist($newInterest);
                                $user->addInterest($newInterest);
                            }
                        }
                    }
                }

                $entityManager->flush();
                $this->addFlash('success', 'Vos centres d\'intérêt ont été mis à jour !');

                return $this->redirectToRoute('app_profile_show', ['id' => $user->getId()]);
            }
        }

        // Rendering of the view
        return $this->render('profile/index.html.twig', [
            'user' => $user,
            'photoBase64' => $user->getAvatarBase64(),
            'interestForm' => $interestForm?->createView(),
        ]);
    }

    #[Route('/profile/edit', name: 'app_profile_edit')]
    #[IsGranted('ROLE_USER')]
    public function edit(Request $request, EntityManagerInterface $entityManager): Response
    {
        /** @var User $user */
        $user = $this->getUser();

        if ($user->getAddresses()->isEmpty()) {
            $address = new Adress();
            $user->addAddress($address);
        }

        $form = $this->createForm(UserType::class, $user);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_profile_show');
        }

        return $this->render('profile/edit.html.twig', [
            'userForm' => $form->createView(),
            'user' => $user,
        ]);
    }

    #[Route('/profile/delete', name: 'app_profile_delete', methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function delete(Request $request, EntityManagerInterface $entityManager, TokenStorageInterface $tokenStorage): Response
    {
        /** @var User $user */
        $user = $this->getUser();

        // CSRF Check
        if ($this->isCsrfTokenValid('delete'.$user->getId(), $request->request->get('_token'))) {
            $tokenStorage->setToken(null);

            // We disconnect the user manually before deleting
            $entityManager->remove($user);
            $entityManager->flush();

            // We invalidate the session
            $request->getSession()->invalidate();
        }

        return $this->redirectToRoute('app_login');
    }

    #[Route('/profile/revoke/{id}', name: 'app_profile_revoke')]
    #[IsGranted('ROLE_USER')]
    public function revoke(User $user, EntityManagerInterface $entityManager): Response
    {
        /** @var User $currentUser */
        $currentUser = $this->getUser();

        // I am the GODFATHER and I want to fire a godson
        if ($user->getSponsor() === $currentUser) {
            $user->setSponsor(null);
            $this->addFlash('success', 'Le parrainage a été révoqué.');
        }

        // I am the GODCHILD and I want to leave my godfather
        if ($currentUser->getSponsor() === $user) {
            $currentUser->setSponsor(null);
            $this->addFlash('success', 'Vous avez révoqué votre parrain.');
        }

        $entityManager->flush();

        return $this->redirectToRoute('app_profile_show', ['id' => $user->getId()]);
    }

    #[Route('/profile/ask-sponsorship/{id}', name: 'app_profile_ask_sponsorship')]
    #[IsGranted('ROLE_USER')]
    public function askSponsorship(User $user, EntityManagerInterface $entityManager, GroupRepository $groupRepository): Response
    {
        /** @var User $currentUser */
        $currentUser = $this->getUser();

        // Security: You cannot sponsor yourself
        if ($user === $currentUser) {
            return $this->redirectToRoute('app_profile_show', ['id' => $user->getId()]);
        }

        // Check: Do I already have a sponsor?
        if ($currentUser->getSponsor()) {
            $this->addFlash('warning', 'Vous avez déjà un parrain. Vous devez d\'abord révoquer le parrainage actuel.');

            return $this->redirectToRoute('app_profile_show', ['id' => $user->getId()]);
        }

        // Check: Does the potential sponsor already have too many referrals?
        if ($user->getSponsoredStudents()->count() >= 3) {
            $this->addFlash('warning', 'Désolé, cet étudiant a déjà atteint sa limite de 3 filleuls.');

            return $this->redirectToRoute('app_profile_show', ['id' => $user->getId()]);
        }

        // Everything is good, we save the link
        $currentUser->setSponsor($user);
        $entityManager->flush();

        // Add chat to buddy
        $buddyGroups = $groupRepository->findByUser($user);
        $group = null;
        foreach ($buddyGroups as $value) {
            if (2 === $value->getUsers()->count() && $value->getUsers()->contains($currentUser)) {
                $group = $value;
            }
        }
        if (!isset($group)) {
            $group = new Group();
            $currentUser->addGroup($group);
            $user->addGroup($group);
            $entityManager->persist($group);
        }

        $request = new Chat();
        $request->setSender($currentUser);
        $request->setMessage('~!~ SPONSORSHHIP REQUEST ~!~');
        $request->setDatecreation(new \DateTime());
        $request->addGroup($group);

        $entityManager->persist($request);

        $entityManager->flush();

        return $this->redirectToRoute('app_profile_show', ['id' => $user->getId()]);
    }

    #[Route('/profile/ask-sponsorship/accept/{id}', name: 'app_profile_ask_sponsorship_accept')]
    #[IsGranted('ROLE_BUDDY')]
    public function askSponsporshipAccept(User $user, GroupRepository $groupRepository, EntityManagerInterface $entityManager, ChatRepository $chatRepository): Response
    {
        $currentUser = $this->getUser();
        $user->setSponsored(true);
        $groups = $groupRepository->findByUser($user);
        foreach ($groups as $chat) {
            if (2 === $chat->getUsers()->count() && $chat->getUsers()->contains($currentUser)) {
                $group = $chat;
            }
        }

        $allRequest = $chatRepository->findBy([
            'sender' => $user,
            'message' => '~!~ SPONSORSHHIP REQUEST ~!~',
        ]);

        foreach ($allRequest as $message) {
            if ($message->getGroups()->contains($group)) {
                $entityManager->remove($message);
            }
        }

        $request = new Chat();
        $request->setSender($currentUser);
        $request->setMessage('Message automatique : J\'accepte d\'être ton buddy');
        $request->setDatecreation(new \DateTime());
        $request->addGroup($group);

        $entityManager->persist($request);
        $entityManager->flush();

        return $this->redirectToRoute('app_chat', ['id' => $group->getId()]);
    }

    #[Route('/profile/ask-sponsorship/deny/{id}', name: 'app_profile_ask_sponsorship_deny')]
    #[IsGranted('ROLE_BUDDY')]
    public function askSponsporshipDeny(User $user, GroupRepository $groupRepository, EntityManagerInterface $entityManager, ChatRepository $chatRepository): Response
    {
        $currentUser = $this->getUser();
        $user->setSponsored(null);
        $user->setSponsor(null);
        $groups = $groupRepository->findByUser($user);
        foreach ($groups as $chat) {
            if (2 === $chat->getUsers()->count() && $chat->getUsers()->contains($currentUser)) {
                $group = $chat;
            }
        }

        $allRequest = $chatRepository->findBy([
            'sender' => $user,
            'message' => '~!~ SPONSORSHHIP REQUEST ~!~',
        ]);

        foreach ($allRequest as $message) {
            if ($message->getGroups()->contains($group)) {
                $entityManager->remove($message);
            }
        }

        $request = new Chat();
        $request->setSender($currentUser);
        $request->setMessage('Message automatique : Désolé mais je ne souhaite pas être ton buddy');
        $request->setDatecreation(new \DateTime());
        $request->addGroup($group);

        $entityManager->persist($request);

        $entityManager->flush();

        return $this->redirectToRoute('app_chat', ['id' => $group->getId()]);
    }
}
