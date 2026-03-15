<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\UserRegisterType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

final class RegisterController extends AbstractController
{
    #[Route('/register', name: 'app_register')]
    public function index(EntityManagerInterface $entityManager, Request $request, ?UserPasswordHasherInterface $passwordHasher = null): Response
    {
        // If the user is already logged, he don't need to register
        if ($this->getUser()) {
            return $this->redirectToRoute('app_accueil');
        }

        $user = new User();
        $form = $this->createForm(UserRegisterType::class);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            // At this point the user has all the needed data BUT the password is not hashed
            $user = $form->getData();

            // Hash the password
            $hashedPassword = $passwordHasher->hashPassword(
                $user,
                $user->getPassword()
            );

            $user->setPassword($hashedPassword);

            // Set the role
            $role = $form->get('roles')->getData();
            $user->setRoles([$role]);

            // Now everything is done, we can insert into the db
            $entityManager->persist($user);
            $entityManager->flush();

            return $this->redirectToRoute('app_accueil');
        }

        return $this->render('register/index.html.twig', [
            'controller_name' => 'RegisterController',
            'form' => $form,
        ]);
    }
}
