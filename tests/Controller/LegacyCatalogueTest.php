<?php

declare(strict_types=1);

namespace App\Tests\Service;

use App\Repository\MovieRepository;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class LegacyCatalogueTest extends WebTestCase
{
    public function testvalidateroute()
    {
        $client = static::createClient();
        foreach (['/legacy/rapport', '/catalogue'] as $value) {
            $client->request('GET', $value);
            $this->assertContains(
                $client->getResponse()->getStatusCode(),
                [200, 302]
            );
        }
    }
    public function testMovieavalable()
    {
        $client = static::createClient();
        $order = static::getContainer()->get(MovieRepository::class)->findOneBy([]);

        $client->request('GET', '/catalogue/' . $order->getID());
        $this->assertResponseIsSuccessful();
    }
    public function testUnknowMovie()
    {
        $client = static::createClient();

        $client->request('GET', '/catalogue/648951845614865147815');
        $this->assertResponseStatusCodeSame(404);
    }
    public function testInvalideCreation()
    {
        $client = static::createClient();
        // Récupération du token CSRF
        $crawler = $client->request('GET', '/catalogue/nouveau');

        $token = $crawler->filter('input[name="product[_token]"]')->attr('value');

        // Envoi direct en POST avec des données invalides
        $client->request('POST', '/catalogue/nouveau', [
            'product' => [
                'Titre' => '',
                'Synopsis' => '',
                'Duree' => -10,
                'Date_de_sortie' => '2020-01-01',
                'Note_presse' => 'abc',
                'Affiche' => 'invalid-url',
                'slug' => '',
                'category' => '1',
                '_token' => $token,
            ]
        ]);
        $this->assertResponseStatusCodeSame(422);
    }
}
