<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\ChangePasswordFormType;
use App\Form\ResetPasswordRequestFormType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Address;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\Translation\TranslatorInterface;
use SymfonyCasts\Bundle\ResetPassword\Exception\ResetPasswordExceptionInterface;
use SymfonyCasts\Bundle\ResetPassword\Model\ResetPasswordToken;
use SymfonyCasts\Bundle\ResetPassword\ResetPasswordHelperInterface;

#[Route('/reset-password')]
class ResetPasswordController extends AbstractController
{
    private const SESSION_TOKEN_KEY = 'reset_password_token';

    public function __construct(
        private ResetPasswordHelperInterface $resetPasswordHelper,
        private EntityManagerInterface $entityManager,
    ) {
    }

    /** Étape 1 : demande de réinitialisation (/reset-password). */
    #[Route('', name: 'app_forgot_password_request')]
    public function request(Request $request, MailerInterface $mailer): Response
    {
        $form = $this->createForm(ResetPasswordRequestFormType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            return $this->processSendingPasswordResetEmail($form->get('email')->getData(), $mailer);
        }

        return $this->render('reset_password/request.html.twig', [
            'requestForm' => $form->createView(),
        ]);
    }

    /** Étape 2 : page « consultez vos e-mails » (/reset-password/check-email). */
    #[Route('/check-email', name: 'app_check_email')]
    public function checkEmail(): Response
    {
        $lifetime = $this->getSession()->get('reset_password_token_lifetime');

        // Si l'utilisateur n'a pas fait de demande récemment, on génère un faux
        // token pour ne pas révéler si un compte existe ou non.
        if (null === $lifetime) {
            $lifetime = $this->getTokenLifetimeSeconds($this->resetPasswordHelper->generateFakeResetToken());
        }

        return $this->render('reset_password/check_email.html.twig', [
            'tokenLifetime' => $lifetime,
        ]);
    }

    /** Étape 3 : définition du nouveau mot de passe (/reset-password/reset/<token>). */
    #[Route('/reset/{token}', name: 'app_reset_password', requirements: ['token' => '.+'])]
    public function reset(Request $request, UserPasswordHasherInterface $passwordHasher, TranslatorInterface $translator, ?string $token = null): Response
    {
        if (null !== $token) {
            // On stocke le token en session et on le retire de l'URL pour
            // éviter qu'il n'apparaisse dans les referers / logs.
            $this->getSession()->set(self::SESSION_TOKEN_KEY, $token);

            return $this->redirectToRoute('app_reset_password');
        }

        $token = $this->getSession()->get(self::SESSION_TOKEN_KEY);
        if (null === $token) {
            return $this->redirectToRoute('app_forgot_password_request');
        }

        try {
            $user = $this->resetPasswordHelper->validateTokenAndFetchUser($token);
        } catch (ResetPasswordExceptionInterface $e) {
            $this->addFlash('reset_password_error', sprintf(
                '%s (%s)',
                $translator->trans($e->getReason(), [], 'ResetPasswordBundle'),
                $e->getReason()
            ));

            return $this->redirectToRoute('app_forgot_password_request');
        }

        // Le token est valide ; on laisse l'utilisateur modifier son mot de passe.
        $form = $this->createForm(ChangePasswordFormType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->resetPasswordHelper->removeResetRequest($token);

            /** @var User $user */
            $user->setPassword(
                $passwordHasher->hashPassword($user, $form->get('plainPassword')->getData())
            );
            $this->entityManager->flush();

            // Nettoyage de la session après le reset.
            $this->getSession()->remove(self::SESSION_TOKEN_KEY);
            $this->getSession()->remove('reset_password_token_lifetime');

            return $this->redirectToRoute('app_home');
        }

        return $this->render('reset_password/reset.html.twig', [
            'resetForm' => $form->createView(),
        ]);
    }

    private function processSendingPasswordResetEmail(string $emailFormData, MailerInterface $mailer): RedirectResponse
    {
        /** @var User|null $user */
        $user = $this->entityManager->getRepository(User::class)->findOneBy([
            'email' => $emailFormData,
        ]);

        // Ne révèle pas si un compte existe : même comportement dans tous les cas.
        if (!$user) {
            return $this->redirectToRoute('app_check_email');
        }

        try {
            $resetToken = $this->resetPasswordHelper->generateResetToken($user);
        } catch (ResetPasswordExceptionInterface) {
            // Limite de demandes dépassée (throttle) : même comportement.
            return $this->redirectToRoute('app_check_email');
        }

        $email = (new TemplatedEmail())
            ->from(new Address('no-reply@conventio.local', 'Conventio'))
            ->to($user->getEmail())
            ->subject('Votre demande de réinitialisation de mot de passe')
            ->htmlTemplate('reset_password/reset_password_email.html.twig')
            ->context([
                'resetToken' => $resetToken,
            ])
        ;

        $mailer->send($email);

        // Pour la page « consultez vos e-mails ».
        $this->getSession()->set(self::SESSION_TOKEN_KEY, $resetToken->getToken());
        $this->getSession()->set('reset_password_token_lifetime', $this->getTokenLifetimeSeconds($resetToken));

        return $this->redirectToRoute('app_check_email');
    }

    private function getSession(): SessionInterface
    {
        return $this->container->get('request_stack')->getSession();
    }

    /** Durée de validité du token en secondes (pour la page « consultez vos e-mails »). */
    private function getTokenLifetimeSeconds(ResetPasswordToken $token): int
    {
        $interval = $token->getExpiresAtIntervalInstance();

        return ($interval->d * 86_400) + ($interval->h * 3_600) + ($interval->i * 60);
    }
}
