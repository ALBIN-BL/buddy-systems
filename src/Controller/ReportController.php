<?php

namespace App\Controller;

use App\Entity\Reporting;
use App\Form\ReportReviewType;
use App\Form\ReportSomeoneType;
use App\Repository\ChatRepository;
use App\Repository\ReportingRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class ReportController extends AbstractController
{
    #[Route('/report', name: 'app_report')]
    #[IsGranted('ROLE_ADMIN')]
    public function index(): Response
    {
        return $this->render('report/index.html.twig');
    }

    #[Route('/report/todo/{page}', name: 'app_report_todo', defaults: ['page' => 1])]
    #[IsGranted('ROLE_ADMIN')]
    public function todo(ReportingRepository $reportingRepository, int $page): Response
    {
        if ($page < 1) {
            return $this->redirectToRoute('app_report_todo', ['page' => 1]);
        }

        return $this->render('report/contexte.html.twig', [
            'page' => $page,
            'reports' => $reportingRepository->getPage($page, PageType::TODO, null),
            'maxpage' => $reportingRepository->getNumberOfPage(PageType::TODO, null),
        ]);
    }

    #[Route('/report/personnal/{page}', name: 'app_report_personnal', defaults: ['page' => 1])]
    #[IsGranted('ROLE_ADMIN')]
    public function personnal(ReportingRepository $reportingRepository, int $page): Response
    {
        if ($page < 1) {
            return $this->redirectToRoute('app_report_personnal', ['page' => 1]);
        }

        return $this->render('report/contexte.html.twig', [
            'page' => $page,
            'reports' => $reportingRepository->getPage($page, PageType::PERSONNAL, $this->getUser()),
            'maxpage' => $reportingRepository->getNumberOfPage(PageType::PERSONNAL, $this->getUser()),
        ]);
    }

    #[Route('/report/done/{page}', name: 'app_report_done', defaults: ['page' => 1])]
    #[IsGranted('ROLE_ADMIN')]
    public function done(ReportingRepository $reportingRepository, int $page): Response
    {
        if ($page < 1) {
            return $this->redirectToRoute('app_report_done', ['page' => 1]);
        }

        return $this->render('report/contexte.html.twig', [
            'page' => $page,
            'reports' => $reportingRepository->getPage($page, PageType::DONE, null),
            'maxpage' => $reportingRepository->getNumberOfPage(PageType::DONE, null),
        ]);
    }

    #[Route('/report/someone/{id_chat}', name: 'app_report_someone', defaults: ['id_chat' => -1])]
    #[IsGranted('IS_AUTHENTICATED_FULLY')]
    public function reportSomeone(
        Request $request,
        ChatRepository $chatRepository,
        EntityManagerInterface $entityManager,
        int $id_chat,
    ): Response {
        if (-1 === $id_chat) {
            return $this->redirectToRoute('app_chat');
        }

        $reportedChat = $chatRepository->find($id_chat);

        if (null === $reportedChat) {
            return $this->redirectToRoute('app_chat');
        }

        $report = new Reporting();
        $report
            ->setAuthor($this->getUser())
            ->setChat($reportedChat);

        $form = $this->createForm(ReportSomeoneType::class, $report);

        // When the form is send
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $reporting = $form->getData();
            $entityManager->persist($reporting);
            $entityManager->flush();

            return $this->redirectToRoute('app_chat');
        }

        return $this->render('report/someone.html.twig', [
            'chat' => $reportedChat,
            'form' => $form,
        ]);
    }

    #[Route('/report/{id}', name: 'app_report_show', )]
    #[IsGranted('ROLE_ADMIN')]
    public function show(
        #[MapEntity(expr: 'repository.findWithRelations(id)', mapping: ['id' => 'id'])]
        Reporting $reporting,
        Request $request,
        EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ReportReviewType::class, $reporting);
        if (null !== $reporting->getChat()->getSender()) {
            $form->add('delete', SubmitType::class, [
                'label' => 'Delete',
                'attr' => [
                    'style' => 'float: right',
                ],
            ]);
        }

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $reporting = $form->getData();
            $reporting->setModerator($this->getUser());

            $entityManager->persist($reporting);

            // If the delete button is clicked, delete the user and email him
            if ($form->get('delete')->isClicked()) {
                // delete
                $entityManager->remove($reporting->getChat()->getSender());
                $entityManager->flush();

                // TODO send email
            }
            $entityManager->flush();

            return $this->redirectToRoute('app_report');
        }

        return $this->render('report/show.html.twig', [
            'report' => $reporting,
            'form' => $form,
        ]);
    }
}

enum PageType
{
    case TODO;
    case PERSONNAL;
    case DONE;
}
