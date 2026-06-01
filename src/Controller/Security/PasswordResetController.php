<?php

namespace App\Controller\Security;

use App\Entity\PasswordResetToken;
use App\Repository\PasswordResetTokenRepository;
use App\Repository\UserRepository;
use App\Service\NotificationService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

class PasswordResetController extends AbstractController
{
    #[Route('/forgot-password', name: 'app_forgot_password')]
    public function requestReset(
        Request $request,
        UserRepository $userRepository,
        EntityManagerInterface $entityManager,
        NotificationService $notificationService
    ): Response {
        if ($request->isMethod('POST')) {
            $email = trim((string) $request->request->get('email', ''));
            $user = $email ? $userRepository->findOneBy(['email' => $email]) : null;

            if ($user) {
                $resetToken = new PasswordResetToken();
                $resetToken->setUser($user);
                $resetToken->setToken(bin2hex(random_bytes(32)));
                $resetToken->setExpiresAt((new \DateTime())->modify('+24 hours'));

                $entityManager->persist($resetToken);
                $entityManager->flush();

                $resetUrl = $this->generateUrl('app_reset_password', [
                    'token' => $resetToken->getToken(),
                ], UrlGeneratorInterface::ABSOLUTE_URL);

                $notificationService->sendPasswordResetEmail($user->getEmail(), $user->getFullName(), $resetUrl);
            }

            $this->addFlash('success', 'Si un compte existe pour cet email, un lien de reinitialisation a ete envoye.');
            return $this->redirectToRoute('app_login');
        }

        return $this->render('security/forgot_password.html.twig');
    }

    #[Route('/reset-password/{token}', name: 'app_reset_password')]
    public function resetPassword(
        string $token,
        Request $request,
        PasswordResetTokenRepository $passwordResetTokenRepository,
        EntityManagerInterface $entityManager,
        UserPasswordHasherInterface $passwordHasher
    ): Response {
        $resetToken = $passwordResetTokenRepository->findUsableToken($token);

        if (!$resetToken) {
            $this->addFlash('error', 'Lien invalide ou expire.');
            return $this->redirectToRoute('app_forgot_password');
        }

        if ($request->isMethod('POST')) {
            $plainPassword = (string) $request->request->get('password', '');
            $confirmPassword = (string) $request->request->get('password_confirm', '');

            if ($plainPassword === '' || $plainPassword !== $confirmPassword) {
                $this->addFlash('error', 'Les mots de passe ne correspondent pas.');
                return $this->redirectToRoute('app_reset_password', ['token' => $token]);
            }

            $user = $resetToken->getUser();
            $user->setPassword($passwordHasher->hashPassword($user, $plainPassword));
            $resetToken->setUsedAt(new \DateTime());
            $entityManager->flush();

            $this->addFlash('success', 'Votre mot de passe a ete mis a jour.');
            return $this->redirectToRoute('app_login');
        }

        return $this->render('security/reset_password.html.twig', [
            'token' => $token,
        ]);
    }
}
