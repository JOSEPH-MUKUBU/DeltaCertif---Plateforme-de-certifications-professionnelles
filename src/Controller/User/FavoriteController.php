<?php

namespace App\Controller\User;

use App\Entity\Favorite;
use App\Repository\CertificationRepository;
use App\Repository\FavoriteRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Csrf\CsrfToken;
use Symfony\Component\Security\Csrf\CsrfTokenManagerInterface;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/user/favorites')]
#[IsGranted('ROLE_USER')]
class FavoriteController extends AbstractController
{
    #[Route('', name: 'user_favorites_list')]
    public function list(FavoriteRepository $favoriteRepository): Response
    {
        $favorites = $favoriteRepository->findBy(
            ['user' => $this->getUser()],
            ['createdAt' => 'DESC']
        );

        return $this->render('user/favorites.html.twig', [
            'favorites' => $favorites,
        ]);
    }

    #[Route('/toggle/{id}', name: 'favorite_toggle', methods: ['POST'])]
    public function toggle(
        int $id,
        CertificationRepository $certificationRepository,
        FavoriteRepository $favoriteRepository,
        EntityManagerInterface $entityManager,
        Request $request,
        CsrfTokenManagerInterface $csrfTokenManager
    ): JsonResponse {
        $csrfToken = (string) $request->headers->get('X-CSRF-Token', '');
        if (!$csrfTokenManager->isTokenValid(new CsrfToken('favorite_' . $id, $csrfToken))) {
            return new JsonResponse(['success' => false, 'message' => 'Token CSRF invalide'], 403);
        }

        $certification = $certificationRepository->find($id);

        if (!$certification) {
            return new JsonResponse(['success' => false, 'message' => 'Certification non trouvée'], 404);
        }

        $user = $this->getUser();

        // Vérifier si déjà en favori
        $existingFavorite = $favoriteRepository->findOneBy([
            'user' => $user,
            'certification' => $certification
        ]);

        if ($existingFavorite) {
            // Retirer des favoris
            $entityManager->remove($existingFavorite);
            $entityManager->flush();

            return new JsonResponse([
                'success' => true,
                'action' => 'removed',
                'message' => 'Retiré des favoris'
            ]);
        } else {
            // Ajouter aux favoris
            $favorite = new Favorite();
            $favorite->setUser($user);
            $favorite->setCertification($certification);

            $entityManager->persist($favorite);
            $entityManager->flush();

            return new JsonResponse([
                'success' => true,
                'action' => 'added',
                'message' => 'Ajouté aux favoris'
            ]);
        }
    }

    #[Route('/check/{id}', name: 'favorite_check', methods: ['GET'])]
    public function check(
        int $id,
        FavoriteRepository $favoriteRepository
    ): JsonResponse {
        $isFavorite = $favoriteRepository->isFavorite($this->getUser(), $id);

        return new JsonResponse([
            'isFavorite' => $isFavorite
        ]);
    }
}
