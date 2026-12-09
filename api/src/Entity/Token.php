<?php

namespace App\Entity;

use App\Enum\TokenType;
use App\Repository\TokenRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TokenRepository::class)]
class Token
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 150)]
    private ?string $tokenValue = null;

    #[ORM\Column(type: 'string', enumType: TokenType::class)]
    private ?TokenType $tokenType = null;

    #[ORM\Column(nullable: false)]
    private ?\DateTimeImmutable $issuedAt = null;

    #[ORM\Column(nullable: false)]
    private ?\DateTimeImmutable $expiresAt = null;

    #[ORM\Column(nullable: false)]
    private ?bool $isUsed = null;

    #[ORM\ManyToOne(inversedBy: 'tokens')]
    private ?UserAccount $userAccount = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTokenValue(): ?string
    {
        return $this->tokenValue;
    }

    public function setTokenValue(string $tokenValue): static
    {
        $this->tokenValue = $tokenValue;

        return $this;
    }

    public function getTokenType(): ?TokenType
    {
        return $this->tokenType;
    }

    public function setTokenType(TokenType $tokenType): static
    {
        $this->tokenType = $tokenType;

        return $this;
    }

    public function getIssuedAt(): ?\DateTimeImmutable
    {
        return $this->issuedAt;
    }

    public function setIssuedAt(\DateTimeImmutable $issuedAt): static
    {
        $this->issuedAt = $issuedAt;

        return $this;
    }

    public function getExpiresAt(): ?\DateTimeImmutable
    {
        return $this->expiresAt;
    }

    public function setExpiresAt(\DateTimeImmutable $expiresAt): static
    {
        $this->expiresAt = $expiresAt;

        return $this;
    }

    public function isUsed(): ?bool
    {
        return $this->isUsed;
    }

    public function setIsUsed(bool $isUsed): static
    {
        $this->isUsed = $isUsed;

        return $this;
    }

    public function getUserAccount(): ?UserAccount
    {
        return $this->userAccount;
    }

    public function setUserAccount(?UserAccount $userAccount): static
    {
        $this->userAccount = $userAccount;

        return $this;
    }
}
