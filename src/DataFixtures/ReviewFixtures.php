<?php

namespace App\DataFixtures;

use App\Entity\Review;
use App\Entity\User;
use App\Entity\Work;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Faker\Factory as FakerFactory;

class ReviewFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $faker = FakerFactory::create('fr_FR');

        $works = [];
        for($w = 0; $w < 5; $w++){
            $works[] = $this->getReference('work_' . $w, Work::class);
        }

        $users = [];
        for($u = 0; $u < 5; $u++){
            $users[] = $this->getReference('user_' . $u, User::class);
        }

        for($r = 0; $r < 10; $r++){
            $review = new Review();

            $review->setRating($faker->numberBetween(1, 5));
            $review->setComment($faker->text(50));
            $review->setCreatedAt(new \DateTimeImmutable());

            $user = $users[array_rand($users)];
            $review->setUser($user);

            $work = $works[array_rand($works)];
            $review->setWork($work);

            $manager->persist($review);

        }


        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            UserFixtures::class,
            WorkFixtures::class
        ];
    }
}
