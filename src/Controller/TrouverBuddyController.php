<?php

namespace App\Controller;

use App\Form\TrouveBuddyType;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class TrouverBuddyController extends AbstractController
{
    #[Route('/trouver-buddy', name: 'app_trouver_buddy')]
    public function index(UserRepository $userRepository, Request $request): Response
    {
        $form = $this->createForm(TrouveBuddyType::class);
        $data = $form->handleRequest($request);

        if ($data->isSubmitted() && $data->isValid()) {
            $data = $data->getData();
            $buddys = $userRepository->findAllBuddyByOptions($data);
        } else {
            $buddys = $userRepository->findAllBuddyOrderedByFirstname();
        }

        return $this->render('trouver_buddy/index.html.twig', [
            'controller_name' => 'TrouverBuddyController',
            'buddys' => $buddys,
            'form' => $form,
        ]);
    }
}
