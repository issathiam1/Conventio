<?php

namespace App\Controller;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use OTPHP\TOTP;

class TwoFactorController extends AbstractController
{
    public function __construct(private EntityManagerInterface $entityManager)
    {
    }

    #[Route('/2fa/enable', name: 'app_enable2_f_a')]
    public function enable(): Response
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        // Génère un secret TOTP (compatible Google Authenticator, base32)
        $totp = TOTP::create();
        $secret = $totp->getSecret();
        $totp->setLabel($user->getUserIdentifier());
        $totp->setIssuer('Conventio');

        $user->setGoogleAuthenticatorSecret($secret);
        $this->entityManager->flush();

        return $this->render('security/2fa_setup.html.twig', [
            'secret' => $secret,
            'otpauth_uri' => $totp->getProvisioningUri(),
        ]);
    }

    #[Route('/2fa/disable', name: 'app_disable_2fa')]
    public function disable(): Response
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        $user->setGoogleAuthenticatorSecret(null);
        $this->entityManager->flush();

        $this->addFlash('success', 'La 2FA a été désactivée.');

        return $this->redirectToRoute('app_home');
    }
}
