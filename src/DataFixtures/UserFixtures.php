<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Faker\Factory as FakerFactory;

class UserFixtures extends Fixture
{
    private UserPasswordHasherInterface $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager): void
    {
        $faker = FakerFactory::create('fr_FR');

        for ($u = 0; $u < 5; $u++) {

            $user = new User();

            $user->setEmail($faker->email());

            $hashePassword = $this->passwordHasher->hashPassword($user, 'Admin123!');

            $user->setPassword($hashePassword);
            $user->setRoles(['ROLE_USER']);
            $user->setUsername($faker->firstName());

            $manager->persist($user);
            $this->addReference('user_' . $u, $user);
        }

        $manager->flush();
    }
}
