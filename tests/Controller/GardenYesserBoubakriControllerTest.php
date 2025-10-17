<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class GardenYesserBoubakriControllerTest extends WebTestCase
{
    public function testIndex(): void
    {
        $client = static::createClient();
        $client->request('GET', '/garden/yesser/boubakri');

        self::assertResponseIsSuccessful();
    }
}
