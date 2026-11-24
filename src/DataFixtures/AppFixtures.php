<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\Movie;
use  Faker\Factory;
use App\Entity\Category;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');


        $categories = [];
        foreach (['Science-Fiction', 'Action', 'Thriller', 'Comédie', 'Drame'] as $name) {
            $categorie = new Category();
            $categorie->setNom($name);
            $manager->persist($categorie);
            $categories[] = $categorie;
        }

        for ($i = 0; $i < 30; $i++) {
            $film = new Movie();
            $film->setTitre(ucfirst($faker->words(3, true)))
                ->setCategory($faker->randomElement($categories))
                ->setSynopsis($faker->paragraph(2, true))
                ->setDuree($faker->numberBetween(0, 180))
                ->setDateDeSortie($faker->dateTimeBetween('-30years', 'now'))
                ->setNotePresse($faker->randomFloat(1, 1, 5))
                ->setAffiche($faker->paragraph(2, true))
                ->setSlug(ucfirst($faker->words(3, true)));
            $manager->persist($film);
        }
        $manager->flush();
    }
}
