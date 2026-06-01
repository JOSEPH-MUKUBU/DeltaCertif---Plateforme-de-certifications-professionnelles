<?php

namespace App\Controller\Public;

use App\Repository\EvenementRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/events')]
class EventController extends AbstractController
{
    #[Route('', name: 'events_list')]
    public function list(EvenementRepository $evenementRepository): Response
    {
        return $this->render('events/list.html.twig', [
            'events' => $evenementRepository->findUpcoming(),
        ]);
    }
}
