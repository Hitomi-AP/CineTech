<?php

namespace App\Tests\Controller;

use App\Entity\User;
use App\Entity\Location;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class LocationControllerTest extends WebTestCase
{

    public function testDeleteNonExistentLocationReturns404(): void
    {
        $client = static::createClient();

        $admin = new User();
        $admin->setEmail('admin@test.fr');
        $admin->setRoles(['ROLE_ADMIN']);
        $admin->setPassword('admin123');

        $client->loginUser($admin);

        $client->request('POST', '/location/999999/delete');

        $this->assertResponseStatusCodeSame(404);
    }

    public function testDeleteAsNonAdminReturns403(): void
    {
        $client = static::createClient();


        // L'id n'a même pas besoin d'exister : IsGranted bloque avant
        // que Symfony ne tente de résoudre {id} en entité.
        $client->request('POST', '/location/1/delete');

        $this->assertResponseStatusCodeSame(403);
    }
}
