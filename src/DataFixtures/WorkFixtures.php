<?php

namespace App\DataFixtures;

use App\Entity\Work;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory as FakerFactory;

class WorkFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = FakerFactory::create('fr_FR');

        for($w = 0; $w < 5; $w++){
            $work = new Work();

            $work->setTitle($faker->word());
            $work->setType($faker->randomElement(['Film', 'Serie TV']));
            $work->setReleaseYear($faker->randomNumber(4));
            $work->setDescription($faker->text(150));
            $work->setPosteUrl($faker->imageUrl(640, 480,'cats'));

            $manager->persist($work);
            $this->addReference('work_' . $w, $work);
        }

        $manager->flush();
    }
}
