<?php

namespace App\Controller;

use App\Service\TransferService;
use App\Service\IdempotencyService;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

class TransferController
{
    #[Route('/api/transfers', methods: ['POST'])]
    public function transfer(
        Request $request,
        TransferService $service,
        IdempotencyService $idempotency
    ): JsonResponse {
        // 1️⃣ Require idempotency key
        $key = $request->headers->get('Idempotency-Key');

        if (!$key) {
            return new JsonResponse(['error' => 'Idempotency-Key header required'], 400);
        }

        // 2️⃣ If request already processed → return cached response
        if ($saved = $idempotency->getSavedResponse($key)) {
            return new JsonResponse($saved, 200);
        }

        // 3️⃣ Validate payload
        $data = json_decode($request->getContent(), true);

        if (!$data) {
            return new JsonResponse(['error' => 'Invalid JSON'], 400);
        }

        if (!isset($data['fromAccount'], $data['toAccount'], $data['amount'])) {
            return new JsonResponse(['error' => 'Missing fields'], 400);
        }

        if ($data['fromAccount'] === $data['toAccount']) {
            return new JsonResponse(['error' => 'Accounts must differ'], 400);
        }

        if (!is_numeric($data['amount']) || $data['amount'] <= 0) {
            return new JsonResponse(['error' => 'Invalid amount'], 400);
        }

        // 4️⃣ Call transfer service
        $service->transfer(
            (int)$data['fromAccount'],
            (int)$data['toAccount'],
            (string)$data['amount']
        );

        $response = ['status' => 'Transfer successful'];

        // 5️⃣ Save response for idempotency
        $idempotency->saveResponse($key, $response);

        return new JsonResponse($response, 201);
    }
}
