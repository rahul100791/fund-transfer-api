<?php

namespace App\DTO;

use Symfony\Component\Validator\Constraints as Assert;

class TransferRequest
{
    #[Assert\NotBlank]
    #[Assert\Type('integer')]
    public int $fromAccount;

    #[Assert\NotBlank]
    #[Assert\Type('integer')]
    public int $toAccount;

    #[Assert\NotBlank]
    #[Assert\Regex('/^\d+(\.\d{1,2})?$/')]
    public string $amount;
}
