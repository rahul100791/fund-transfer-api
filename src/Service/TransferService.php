<?php

namespace App\Service;

use App\Entity\Account;
use App\Entity\Transfer;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Lock\LockFactory;
use Psr\Log\LoggerInterface;

class TransferService
{
    public function __construct(
        private EntityManagerInterface $em,
        private LockFactory $lockFactory,
        private LoggerInterface $logger,
    ) {}

    public function transfer(int $fromId, int $toId, string $amount): void
    {
        if ($fromId === $toId) {
            throw new \Exception('Cannot transfer to same account');
        }

        // 1️⃣ Redis distributed lock
        $lock = $this->lockFactory->createLock("transfer_$fromId");
        $lock->acquire(true);

        try {
            // 2️⃣ Start DB transaction
            $this->em->beginTransaction();

            // 3️⃣ Lock DB rows (SELECT FOR UPDATE)
            $fromAccount = $this->em->find(Account::class, $fromId, \Doctrine\DBAL\LockMode::PESSIMISTIC_WRITE);
            $toAccount   = $this->em->find(Account::class, $toId, \Doctrine\DBAL\LockMode::PESSIMISTIC_WRITE);

            if (!$fromAccount || !$toAccount) {
                throw new \Exception("Account not found");
            }

            // 4️⃣ Check balance safely
            if (bccomp($fromAccount->getBalance(), $amount, 2) < 0) {
                throw new \Exception("Insufficient balance");
            }

            // 5️⃣ Create transfer record
            $transfer = new Transfer();
            $transfer->setFromAccountId($fromId);
            $transfer->setToAccountId($toId);
            $transfer->setAmount($amount);
            $transfer->setStatus(Transfer::STATUS_PENDING);
            $this->em->persist($transfer);

            // 6️⃣ Move money
            $fromAccount->decreaseBalance($amount);
            $toAccount->increaseBalance($amount);

            // 7️⃣ Mark success
            $transfer->setStatus(Transfer::STATUS_SUCCESS);

            $this->em->flush();
            $this->em->commit();

        } catch (\Throwable $e) {
            $this->em->rollback();
            $this->logger->error('Transfer failed', [
                'from' => $fromId,
                'to' => $toId,
                'amount' => $amount,
                'error' => $e->getMessage()
            ]);
            throw $e;
        } finally {
            $lock->release();
        }
    }
}
