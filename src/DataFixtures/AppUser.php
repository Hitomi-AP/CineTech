<?php

namespace App\DataFixtures;

use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Doctrine\Bundle\FixturesBundle\Fixture;
use App\Entity\User;

class AppUser extends Fixture
{
    public function __construct(
        private UserPasswordHasherInterface $hasher
    ) {}
    public function load(ObjectManager $manager): void
    {
        $admin = new User();
        $admin->setEmail('admin@cinetech.fr')
            ->setRoles(['ROLE_ADMIN']);
        // Ne jamais stocker un mot de passe en clair !
        $admin->setPassword($this->hasher->hashPassword($admin, 'admin123'));
        $user = new User();
        $user->setEmail('user@cinetech.fr')
            ->setRoles(['ROLE_USER']);
        $user->setPassword($this->hasher->hashPassword($user, 'user123'));
        $manager->persist($admin);
        $manager->persist($user);
        $manager->flush();
    }
}
