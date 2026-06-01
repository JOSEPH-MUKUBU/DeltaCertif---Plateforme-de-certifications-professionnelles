<?php

namespace App\Controller\Admin;

use App\Entity\Certification;
use App\Entity\Evenement;
use App\Entity\Examen;
use App\Entity\Payment;
use App\Entity\Question;
use App\Entity\Rating;
use App\Entity\User;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
class DashboardController extends AbstractDashboardController
{
    #[Route('/admin', name: 'admin')]
    public function index(): Response
    {
        return $this->render('admin/dashboard.html.twig');
    }

    #[Route('/admin/certifications/new', name: 'admin_certification_new')]
    public function newCertification(AdminUrlGenerator $adminUrlGenerator): Response
    {
        $url = $adminUrlGenerator
            ->setController(CertificationCrudController::class)
            ->setAction(Action::NEW)
            ->generateUrl();

        return $this->redirect($url);
    }

    #[Route('/admin/evenements/new', name: 'admin_evenement_new')]
    public function newEvenement(AdminUrlGenerator $adminUrlGenerator): Response
    {
        $url = $adminUrlGenerator
            ->setController(EvenementCrudController::class)
            ->setAction(Action::NEW)
            ->generateUrl();

        return $this->redirect($url);
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('DeltaCertif - Administration')
            ->setFaviconPath('favicon.ico')
            ->renderContentMaximized();
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard('Dashboard', 'fa fa-home');

        yield MenuItem::section('Contenu');
        yield MenuItem::linkToRoute('Creer certification', 'fa fa-plus-circle', 'admin_certification_new');
        yield MenuItem::linkToRoute('Creer evenement', 'fa fa-calendar-plus', 'admin_evenement_new');
        yield MenuItem::linkToCrud('Certifications', 'fa fa-certificate', Certification::class);
        yield MenuItem::linkToCrud('Questions', 'fa fa-question-circle', Question::class);
        yield MenuItem::linkToCrud('Evenements', 'fa fa-calendar', Evenement::class);

        yield MenuItem::section('Utilisateurs');
        yield MenuItem::linkToCrud('Utilisateurs', 'fa fa-users', User::class);
        yield MenuItem::linkToCrud('Examens', 'fa fa-file-alt', Examen::class);
        yield MenuItem::linkToCrud('Avis', 'fa fa-star', Rating::class);

        yield MenuItem::section('Finance');
        yield MenuItem::linkToCrud('Paiements', 'fa fa-credit-card', Payment::class);

        yield MenuItem::section('Site');
        yield MenuItem::linkToRoute('Retour au site', 'fa fa-arrow-left', 'home');
        yield MenuItem::linkToLogout('Deconnexion', 'fa fa-sign-out-alt');
    }
}
