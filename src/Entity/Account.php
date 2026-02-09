<?php

namespace App\Entity;

use App\Repository\AccountRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AccountRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Account
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 180, unique: true)]
    private string $email;

    #[ORM\Column(type: "decimal", precision: 15, scale: 2)]
    private string $balance = '0.00';

    #[ORM\Column]
    private \DateTimeImmutable $createdAt;

    #[ORM\PrePersist]
    public function setCreatedAt(): void
    {
        $this->createdAt = new \DateTimeImmutable();
    }

    // getters & setters

    public function getId(): ?int { return $this->id; }

    public function getEmail(): string { return $this->email; }
    public function setEmail(string $email): self {
        $this->email = $email;
        return $this;
    }

    public function getBalance(): string { return $this->balance; }
    public function setBalance(string $balance): self {
        $this->balance = $balance;
        return $this;
    }

    public function increaseBalance(string $amount): void
    {
        $this->balance = bcadd($this->balance, $amount, 2);
    }

    public function decreaseBalance(string $amount): void
    {
        $this->balance = bcsub($this->balance, $amount, 2);
    }
}
