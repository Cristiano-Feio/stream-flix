<?php

namespace App\Entity;

use App\Repository\InvitationRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: InvitationRepository::class)]
class Invitation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 150)]
    private ?string $inviterEmail = null;

    #[ORM\Column(length: 150)]
    private ?string $inviteeEmail = null;

    #[ORM\Column(length: 50)]
    private ?string $status = null;

    #[ORM\Column]
    private ?\DateTime $discountValidUntil = null;

    #[ORM\ManyToOne(inversedBy: 'invitations')]
    #[ORM\JoinColumn(nullable: false)]
    private ?UserAccount $invitor = null;

    #[ORM\ManyToOne(inversedBy: 'invitationsRecieved')]
    #[ORM\JoinColumn(nullable: true)]
    private ?UserAccount $invitee = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getInviterEmail(): ?string
    {
        return $this->inviterEmail;
    }

    public function setInviterEmail(string $inviterEmail): static
    {
        $this->inviterEmail = $inviterEmail;
        return $this;
    }

    public function getInviteeEmail(): ?string
    {
        return $this->inviteeEmail;
    }

    public function setInviteeEmail(string $inviteeEmail): static
    {
        $this->inviteeEmail = $inviteeEmail;
        return $this;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(string $status): static
    {
        $this->status = $status;
        return $this;
    }

    public function getDiscountValidUntil(): ?\DateTime
    {
        return $this->discountValidUntil;
    }

    public function setDiscountValidUntil(\DateTime $discountValidUntil): static
    {
        $this->discountValidUntil = $discountValidUntil;
        return $this;
    }

    public function getInvitor(): ?UserAccount
    {
        return $this->invitor;
    }

    public function setInvitor(?UserAccount $invitor): static
    {
        $this->invitor = $invitor;
        return $this;
    }

    public function getInvitee(): ?UserAccount
    {
        return $this->invitee;
    }

    public function setInvitee(?UserAccount $invitee): static
    {
        $this->invitee = $invitee;
        return $this;
    }
}
