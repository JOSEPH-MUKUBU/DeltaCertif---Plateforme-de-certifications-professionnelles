<?php

namespace App\Controller\Security;

use Scheb\TwoFactorBundle\Security\TwoFactor\Provider\Totp\TotpAuthenticatorInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/2fa')]
#[IsGranted('ROLE_USER')]
class TwoFactorController extends AbstractController
{
    #[Route('/enable', name: 'app_2fa_enable')]
    public function enable(
        TotpAuthenticatorInterface $totpAuthenticator,
        EntityManagerInterface $entityManager
    ): Response
    {
        $user = $this->getUser();

        if (!$user->isTotpAuthenticationEnabled()) {
            $user->setTotpSecret($totpAuthenticator->generateSecret());
            $user->setTwoFactorEnabled(true);
            $entityManager->flush();
        }

        return $this->render('security/2fa/enable.html.twig', [
            'qrCode' => $totpAuthenticator->getQRContent($user),
        ]);
    }
}
