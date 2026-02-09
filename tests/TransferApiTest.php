<?php

namespace App\Tests;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class TransferApiTest extends WebTestCase
{
    public function testSuccessfulTransfer(): void
    {
        $client = static::createClient();

        $client->request('POST', '/api/transfers', [], [], [
            'CONTENT_TYPE' => 'application/json'
        ], json_encode([
            'fromAccount' => 1,
            'toAccount' => 2,
            'amount' => '50.00'
        ]));

        $this->assertResponseIsSuccessful();
    }

    public function testTransferValidationFails(): void
    {
        $client = static::createClient();

        $client->request('POST', '/api/transfers', [], [], [
            'CONTENT_TYPE' => 'application/json'
        ], json_encode([
            'fromAccount' => 1,
            'toAccount' => 2,
            'amount' => 'invalid'
        ]));

        $this->assertResponseStatusCodeSame(400);
    }
}
