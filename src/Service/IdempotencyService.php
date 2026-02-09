<?php

namespace App\Service;

use App\Entity\IdempotencyKey;
use App\Repository\IdempotencyKeyRepository;
use Doctrine\ORM\EntityManagerInterface;

class IdempotencyService
{
    public function __construct(
        private IdempotencyKeyRepository $repo,
        private EntityManagerInterface $em
    ) {}

    public function getSavedResponse(string $key): ?array
    {
        $record = $this->repo->findOneBy(['idempotencyKey' => $key]);

        if (!$record || !$record->getResponse()) {
            return null;
        }

        return json_decode($record->getResponse(), true);
    }

    public function saveResponse(string $key, array $response): void
    {
        $record = new IdempotencyKey();
        $record->setIdempotencyKey($key);
        $record->setResponse(json_encode($response));

        $this->em->persist($record);
        $this->em->flush();
    }
}
