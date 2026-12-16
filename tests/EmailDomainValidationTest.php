<?php

namespace App\Tests;

use App\Entity\Etudiant;
use App\Entity\Professeur;
use App\Entity\User;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class EmailDomainValidationTest extends KernelTestCase
{
    public function testEmailDomains(): void
    {
        self::bootKernel();
        $validator = self::getContainer()->get('validator');

        $cases = [
            'Etudiant @gmail.com' => [new Etudiant(), 'test@gmail.com', false],
            'Etudiant @lycee-faure.fr (casse mixte)' => [new Etudiant(), 'Test@Lycee-Faure.fr', true],
            'Etudiant @ac-grenoble.fr' => [new Etudiant(), 'x@ac-grenoble.fr', false],
            'Professeur @gmail.com' => [new Professeur(), 'prof@gmail.com', false],
            'Professeur @ac-grenoble.fr' => [new Professeur(), 'prof@ac-grenoble.fr', true],
            'Professeur @AC-Grenoble.FR (majuscules)' => [new Professeur(), 'prof@AC-Grenoble.FR', true],
            'User autre domaine (pas de contrainte)' => [new User(), 'autre@exemple.fr', true],
        ];

        foreach ($cases as $label => [$entity, $email, $expectedValid]) {
            $entity->setEmail($email);
            $valid = count($validator->validate($entity)) === 0;
            $this->assertSame($expectedValid, $valid, $label);
        }
    }
}
