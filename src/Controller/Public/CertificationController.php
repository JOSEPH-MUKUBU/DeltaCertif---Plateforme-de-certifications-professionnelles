<?php

namespace App\Controller\Public;

use App\Entity\Certification;
use App\Enum\CategorieEnum;
use App\Enum\LangueEnum;
use App\Enum\NiveauEnum;
use App\Enum\OrganismeEnum;
use App\Repository\CertificationRepository;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/certifications')]
class CertificationController extends AbstractController
{
    #[Route('', name: 'certifications_list')]
    public function list(
        Request $request,
        CertificationRepository $certificationRepository,
        PaginatorInterface $paginator
    ): Response {
        $search = $request->query->get('search', '');
        $organisme = $request->query->get('organisme');
        $niveau = $request->query->get('niveau');
        $categorie = $request->query->get('categorie');
        $langue = $request->query->get('langue');
        $examBlanc = $request->query->getBoolean('examBlanc', false);
        $orderBy = $request->query->get('orderBy', 'recent');
        $page = max(1, (int) $request->query->get('page', 1));

        // Convertir les strings en enums
        $organismeEnum = $organisme ? OrganismeEnum::tryFrom($organisme) : null;
        $niveauEnum = $niveau ? NiveauEnum::tryFrom($niveau) : null;
        $categorieEnum = $categorie ? CategorieEnum::tryFrom($categorie) : null;
        $langueEnum = $langue ? LangueEnum::tryFrom($langue) : null;

        $queryBuilder = $certificationRepository->createFilteredQueryBuilder(
            $organismeEnum,
            $niveauEnum,
            $categorieEnum,
            $langueEnum,
            $examBlanc,
            $search,
            $orderBy
        );

        $certifications = $paginator->paginate($queryBuilder, $page, 12);

        return $this->render('certification/list.html.twig', [
            'certifications' => $certifications,
            'search' => $search,
            'selectedOrganisme' => $organisme,
            'selectedNiveau' => $niveau,
            'selectedCategorie' => $categorie,
            'selectedLangue' => $langue,
            'selectedExamBlanc' => $examBlanc,
            'selectedOrderBy' => $orderBy,
            'organismes' => OrganismeEnum::cases(),
            'niveaux' => NiveauEnum::cases(),
            'categories' => CategorieEnum::cases(),
            'langues' => LangueEnum::cases(),
        ]);
    }

    #[Route('/{slug}', name: 'certification_show')]
    public function show(
        string $slug,
        Request $request,
        CertificationRepository $certificationRepository,
        \App\Repository\RatingRepository $ratingRepository
    ): Response {
        $certification = $certificationRepository->findBySlug($slug);

        if (!$certification) {
            throw $this->createNotFoundException('Certification non trouvée');
        }

        // Gestion du formulaire d'avis
        $rating = new \App\Entity\Rating();
        $form = $this->createForm(\App\Form\RatingType::class, $rating);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid() && $this->getUser()) {
            // Vérifier si l'utilisateur a déjà noté
            $existingRating = $ratingRepository->findOneBy([
                'user' => $this->getUser(),
                'certification' => $certification
            ]);

            if ($existingRating) {
                $this->addFlash('error', 'Vous avez déjà noté cette certification.');
                return $this->redirectToRoute('certification_show', ['slug' => $slug]);
            }

            $rating->setUser($this->getUser());
            $rating->setCertification($certification);
            $rating->setCreatedAt(new \DateTimeImmutable());
            $rating->setIsModerated(true);

            $ratingRepository->save($rating, true);

            $this->addFlash('success', 'Merci pour votre avis !');
            return $this->redirectToRoute('certification_show', ['slug' => $slug]);
        }

        // Incrémenter le compteur de vues (si pas POST)
        if (!$form->isSubmitted()) {
            $certification->incrementVues();
            $certificationRepository->save($certification, true);
        }

        return $this->render('certification/show.html.twig', [
            'certification' => $certification,
            'ratingForm' => $form->createView(),
        ]);
    }
}

