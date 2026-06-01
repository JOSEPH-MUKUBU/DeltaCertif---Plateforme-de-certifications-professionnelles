<?php

namespace App\Service;

use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;

class NotificationService
{
    public function __construct(
        private MailerInterface $mailer,
        private string $adminEmail = 'admin@deltacertif.com'
    ) {
    }

    public function sendWelcomeEmail(string $userEmail, string $userName): void
    {
        $email = (new TemplatedEmail())
            ->from($this->adminEmail)
            ->to($userEmail)
            ->subject('Bienvenue sur DeltaCertif !')
            ->htmlTemplate('emails/welcome.html.twig')
            ->context([
                'userName' => $userName,
            ]);

        $this->mailer->send($email);
    }

    public function sendExamResultEmail(string $userEmail, string $userName, string $examName, float $score, bool $isPassed): void
    {
        $email = (new TemplatedEmail())
            ->from($this->adminEmail)
            ->to($userEmail)
            ->subject($isPassed ? 'Félicitations, nouveau badge !' : 'Résultat de votre examen')
            ->htmlTemplate('emails/exam_result.html.twig')
            ->context([
                'userName' => $userName,
                'examName' => $examName,
                'score' => $score,
                'isPassed' => $isPassed,
            ]);

        $this->mailer->send($email);
    }

    public function sendPasswordResetEmail(string $userEmail, string $userName, string $resetUrl): void
    {
        $email = (new TemplatedEmail())
            ->from($this->adminEmail)
            ->to($userEmail)
            ->subject('Reinitialisation de votre mot de passe DeltaCertif')
            ->htmlTemplate('emails/password_reset.html.twig')
            ->context([
                'userName' => $userName,
                'resetUrl' => $resetUrl,
            ]);

        $this->mailer->send($email);
    }
}
