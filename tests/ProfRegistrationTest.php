<?php

namespace App\Tests;

use App\Entity\Professeur;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class ProfRegistrationTest extends WebTestCase
{
    public function testProfRegistrationRejectsWrongDomain(): void
    {
        $client = static::createClient();

        $client->request('GET', '/register_prof');
        $this->assertResponseIsSuccessful();

        $crawler = $client->getCrawler();
        $form = $crawler->selectButton('Register')->form([
            'registration_form[nom]' => 'Dupont',
            'registration_form[prenom]' => 'Jean',
            'registration_form[email]' => 'prof@gmail.com',
            'registration_form[plainPassword]' => 'password123',
            'registration_form[agreeTerms]' => true,
        ]);
        $client->submit($form);

        // le formulaire est re-rendu avec l'erreur de domaine (422 Unprocessable Content)
        $this->assertResponseStatusCodeSame(422);
        $this->assertSelectorTextContains('body', '@ac-grenoble.fr');
        $this->assertNull(
            static::getContainer()->get(UserRepository::class)->findOneBy(['email' => 'prof@gmail.com']),
            'Aucun compte ne doit être créé avec un email hors domaine'
        );
    }

    public function testProfRegistrationAcceptsCorrectDomain(): void
    {
        $client = static::createClient();

        $client->request('GET', '/register_prof');
        $crawler = $client->getCrawler();
        $form = $crawler->selectButton('Register')->form([
            'registration_form[nom]' => 'Dupont',
            'registration_form[prenom]' => 'Jean',
            'registration_form[email]' => 'jean.dupont@ac-grenoble.fr',
            'registration_form[plainPassword]' => 'password123',
            'registration_form[agreeTerms]' => true,
        ]);
        $client->submit($form);

        // compte créé
        $user = static::getContainer()->get(UserRepository::class)->findOneBy(['email' => 'jean.dupont@ac-grenoble.fr']);
        $this->assertNotNull($user, 'Le compte professeur doit être créé avec un email @ac-grenoble.fr');
        $this->assertInstanceOf(Professeur::class, $user);
        $this->assertSame('Dupont', $user->getNom());
    }

    public function testEtuRegistrationRejectsWrongDomain(): void
    {
        $client = static::createClient();

        $client->request('GET', '/register_etu');
        $crawler = $client->getCrawler();
        $form = $crawler->selectButton('Register')->form([
            'registration_form[nom]' => 'Martin',
            'registration_form[prenom]' => 'Lea',
            'registration_form[email]' => 'lea@gmail.com',
            'registration_form[plainPassword]' => 'password123',
            'registration_form[agreeTerms]' => true,
        ]);
        $client->submit($form);

        $this->assertResponseStatusCodeSame(422);
        $this->assertNull(
            static::getContainer()->get(UserRepository::class)->findOneBy(['email' => 'lea@gmail.com']),
            'Aucun compte ne doit être créé avec un email hors domaine'
        );
    }
}
