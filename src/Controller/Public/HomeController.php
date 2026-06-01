<?php

namespace App\Controller\Public;

use App\Repository\CertificationRepository;
use App\Repository\EvenementRepository;
use App\Repository\ExamenRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'home')]
    public function index(
        CertificationRepository $certificationRepository,
        ExamenRepository $examenRepository,
        EvenementRepository $evenementRepository
    ): Response
    {
        $recentCertifications = $certificationRepository->findRecent(6);
        $popularCertifications = $certificationRepository->findPopular(6);

        if ($this->getUser()) {
            return $this->render('home/authenticated.html.twig', [
                'recentCertifications' => $recentCertifications,
                'popularCertifications' => $popularCertifications,
                'recentExamens' => $examenRepository->findRecentByUser($this->getUser(), 5),
                'upcomingEvents' => array_slice($evenementRepository->findUpcoming(), 0, 5),
            ]);
        }

        return $this->render('home/index.html.twig', [
            'recentCertifications' => $recentCertifications,
            'popularCertifications' => $popularCertifications,
        ]);
    }
}
