<?php

namespace App\Entity;

use App\Repository\TransferRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TransferRepository::class)]
class Transfer
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_SUCCESS = 'success';
    public const STATUS_FAILED  = 'failed';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private int $fromAccountId;

    #[ORM\Column]
    private int $toAccountId;

    #[ORM\Column(length: 255)]
    private string $amount;

    #[ORM\Column(length: 50)]
    private string $status;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFromAccountId(): int
    {
        return $this->fromAccountId;
    }

    public function setFromAccountId(int $fromAccountId): self
    {
        $this->fromAccountId = $fromAccountId;
        return $this;
    }

    public function getToAccountId(): int
    {
        return $this->toAccountId;
    }

    public function setToAccountId(int $toAccountId): self
    {
        $this->toAccountId = $toAccountId;
        return $this;
    }

    public function getAmount(): string
    {
        return $this->amount;
    }

    public function setAmount(string $amount): self
    {
        $this->amount = $amount;
        return $this;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): self
    {
        $this->status = $status;
        return $this;
    }
}
