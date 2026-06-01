<?php

namespace App\EventSubscriber;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;

class SessionTimeoutSubscriber implements EventSubscriberInterface
{
    private const TIMEOUT_SECONDS = 1800;

    public function __construct(
        private readonly TokenStorageInterface $tokenStorage,
        private readonly UrlGeneratorInterface $urlGenerator
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::REQUEST => 'onKernelRequest',
        ];
    }

    public function onKernelRequest(RequestEvent $event): void
    {
        if (!$event->isMainRequest()) {
            return;
        }

        $request = $event->getRequest();
        $session = $request->getSession();

        if (!$session || !$this->tokenStorage->getToken() || !$this->tokenStorage->getToken()?->getUser()) {
            return;
        }

        $path = $request->getPathInfo();
        if (str_starts_with($path, '/_')) {
            return;
        }

        $lastActivity = (int) $session->get('_last_activity', 0);
        $now = time();

        if ($lastActivity > 0 && ($now - $lastActivity) > self::TIMEOUT_SECONDS) {
            $this->tokenStorage->setToken(null);
            $session->invalidate();

            if (!$request->attributes->getBoolean('_stateless') && !$request->isXmlHttpRequest()) {
                $event->setResponse(new RedirectResponse($this->urlGenerator->generate('app_login')));
            }
            return;
        }

        $session->set('_last_activity', $now);
    }
}
