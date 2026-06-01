<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\RegistrationFormType;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use KnpU\OAuth2ClientBundle\Client\ClientRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

class SecurityController extends AbstractController
{
    #[Route('/login', name: 'app_login')]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        if ($this->getUser()) {
            return $this->redirectToRoute('user_dashboard');
        }

        $error = $authenticationUtils->getLastAuthenticationError();
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('security/login.html.twig', [
            'last_username' => $lastUsername,
            'error' => $error,
        ]);
    }

    #[Route('/logout', name: 'app_logout')]
    public function logout(): void
    {
        throw new \LogicException('This method can be blank - it will be intercepted by the logout key on your firewall.');
    }

    #[Route('/register', name: 'app_register')]
    public function register(
        Request $request,
        UserPasswordHasherInterface $passwordHasher,
        EntityManagerInterface $entityManager
    ): Response {
        if ($this->getUser()) {
            return $this->redirectToRoute('user_dashboard');
        }

        $user = new User();
        $form = $this->createForm(RegistrationFormType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $email = (string) $user->getEmail();
            $domain = substr(strrchr($email, '@') ?: '', 1);
            if ($domain === '' || !checkdnsrr($domain, 'MX')) {
                $form->get('email')->addError(new FormError('Le domaine email ne dispose pas d enregistrement MX valide.'));
            }
        }

        if ($form->isSubmitted() && $form->isValid()) {
            $user->setPassword(
                $passwordHasher->hashPassword(
                    $user,
                    $form->get('plainPassword')->getData()
                )
            );
            $user->setRoles(['ROLE_USER']);

            $entityManager->persist($user);
            $entityManager->flush();

            $this->addFlash('success', 'Votre compte a ete cree avec succes. Vous pouvez maintenant vous connecter.');

            return $this->redirectToRoute('app_login');
        }

        return $this->render('security/register.html.twig', [
            'registrationForm' => $form->createView(),
        ]);
    }

    #[Route('/oauth/google', name: 'oauth_google_start')]
    public function connectGoogle(ClientRegistry $clientRegistry): Response
    {
        return $clientRegistry
            ->getClient('google')
            ->redirect(['email', 'profile']);
    }

    #[Route('/oauth/google/check', name: 'oauth_google_check')]
    public function connectGoogleCheck(
        ClientRegistry $clientRegistry,
        UserRepository $userRepository,
        EntityManagerInterface $entityManager,
        UserPasswordHasherInterface $passwordHasher,
        Security $security
    ): Response {
        try {
            $googleUser = $clientRegistry->getClient('google')->fetchUser();
        } catch (\Throwable) {
            $this->addFlash('error', 'Connexion Google impossible. Veuillez reessayer.');
            return $this->redirectToRoute('app_login');
        }

        $email = $googleUser->getEmail();
        $googleId = $googleUser->getId();

        if (!$email) {
            $this->addFlash('error', 'Google ne fournit pas d email pour ce compte.');
            return $this->redirectToRoute('app_login');
        }

        $user = $userRepository->findByGoogleId($googleId) ?? $userRepository->findOneBy(['email' => $email]);

        if (!$user) {
            $user = new User();
            $user->setEmail($email);
            $user->setNom((string) ($googleUser->getLastName() ?? ''));
            $user->setPrenom((string) ($googleUser->getFirstName() ?? ''));
            $user->setGoogleId($googleId);
            $user->setRoles(['ROLE_USER']);
            $user->setEmailVerifiedAt(new \DateTime());
            $user->setPassword($passwordHasher->hashPassword($user, bin2hex(random_bytes(32))));
            $entityManager->persist($user);
        } else {
            if (!$user->getGoogleId()) {
                $user->setGoogleId($googleId);
            }
            if (!$user->isEmailVerified()) {
                $user->setEmailVerifiedAt(new \DateTime());
            }
        }

        $entityManager->flush();
        $security->login($user, null, 'main');

        return $this->redirectToRoute('user_dashboard');
    }
}
