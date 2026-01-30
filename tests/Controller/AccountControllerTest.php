<?php

namespace App\Tests\Controller;

use App\Entity\User;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class AccountControllerTest extends WebTestCase
{
    public function testIndex(): void
    {
        $client = static::createClient();

        $client->request('GET', '/account');


        $this->assertResponseRedirects('/login');
    }

    public function testConnexion(): void
    {
        $client = static::createClient();

        // Récupérer un utilisateur existant de la base de données
        $userRepository = static::getContainer()
            ->get('doctrine')
            ->getRepository(User::class);

        $testUser = $userRepository->findOneBy([]); // Premier user trouvé

        // Si aucun user n'existe, en créer un
        if (!$testUser) {
            $entityManager = static::getContainer()->get('doctrine')->getManager();
            $passwordHasher = static::getContainer()->get('security.user_password_hasher');

            $testUser = new User();
            $testUser->setEmail('test@example.com');
            $testUser->setUsername('testuser');
            $testUser->setPassword(
                $passwordHasher->hashPassword($testUser, 'testpassword')
            );
            $testUser->setRoles(['ROLE_USER']);

            $entityManager->persist($testUser);
            $entityManager->flush();
        }

        // Connecter l'utilisateur
        $client->loginUser($testUser);

        // Tester la route
        $client->request('GET', '/account');

        self::assertResponseIsSuccessful();
    }
}
