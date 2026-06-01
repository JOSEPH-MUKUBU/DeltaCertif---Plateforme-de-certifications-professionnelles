<?php

namespace App\Controller\User;

use App\Repository\EvenementRepository;
use App\Repository\ExamenRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/user')]
#[IsGranted('ROLE_USER')]
class DashboardController extends AbstractController
{
    #[Route('/dashboard', name: 'user_dashboard')]
    public function index(ExamenRepository $examenRepository, EvenementRepository $evenementRepository): Response
    {
        $user = $this->getUser();

        return $this->render('user/dashboard.html.twig', [
            'user' => $user,
            'recentExamens' => $examenRepository->findRecentByUser($user, 5),
            'upcomingEvents' => $evenementRepository->findUpcoming(),
        ]);
    }
}
