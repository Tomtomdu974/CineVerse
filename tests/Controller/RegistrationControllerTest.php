<?php

namespace App\Tests;

use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class RegistrationControllerTest extends WebTestCase
{
    private KernelBrowser $client;
    private UserRepository $userRepository;

    protected function setUp(): void
    {
        $this->client = static::createClient();

        $container = static::getContainer();

        $em = $container->get(EntityManagerInterface::class);
        $this->userRepository = $container->get(UserRepository::class);

        // base propre
        foreach ($this->userRepository->findAll() as $user) {
            $em->remove($user);
        }
        $em->flush();
    }

    public function testRegister(): void
    {
        $this->assertCount(0, $this->userRepository->findAll());

        $this->client->request('GET', '/register');

        $this->client->submitForm('Register', [
            'registration_form[email]' => 'test@test.com',
            'registration_form[plainPassword]' => 'Password123!',
            'registration_form[agreeTerms]' => true,
        ]);

        $this->assertResponseRedirects('/work');

        $this->assertCount(1, $this->userRepository->findAll());
    }
}
