<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\Category;
use App\Entity\Movies;
use  Faker\Factory;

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
            $film = new Movies();
            $film->setName(ucfirst($faker->words(3, true)))
                ->setCategories($faker->randomElement($categories));
            $manager->persist($film);
        }
        $manager->flush();
    }
}
