<?php

namespace App\Entity;

use App\Repository\PasswordRecoveryRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PasswordRecoveryRepository::class)]
class PasswordRecovery
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'passwordRecoveries')]
    #[ORM\JoinColumn(nullable: false)]
    private ?UserAccount $UserAccount = null;

    #[ORM\Column(type: Types::TEXT, unique: true)]
    private ?string $recovery_token = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $requested_at = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $expired_at = null;

    #[ORM\Column]
    private ?bool $is_used = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUserAccount(): ?UserAccount
    {
        return $this->UserAccount;
    }

    public function setUserAccount(?UserAccount $UserAccount): static
    {
        $this->UserAccount = $UserAccount;

        return $this;
    }

    public function getRecoveryToken(): ?string
    {
        return $this->recovery_token;
    }

    public function setRecoveryToken(string $recovery_token): static
    {
        $this->recovery_token = $recovery_token;

        return $this;
    }

    public function getRequestedAt(): ?\DateTimeImmutable
    {
        return $this->requested_at;
    }

    public function setRequestedAt(\DateTimeImmutable $requested_at): static
    {
        $this->requested_at = $requested_at;

        return $this;
    }

    public function getExpiredAt(): ?\DateTimeImmutable
    {
        return $this->expired_at;
    }

    public function setExpiredAt(\DateTimeImmutable $expired_at): static
    {
        $this->expired_at = $expired_at;

        return $this;
    }

    public function isUsed(): ?bool
    {
        return $this->is_used;
    }

    public function setIsUsed(bool $is_used): static
    {
        $this->is_used = $is_used;

        return $this;
    }
}
