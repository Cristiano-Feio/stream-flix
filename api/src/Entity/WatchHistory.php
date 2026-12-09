<?php

namespace App\Entity;

use App\Repository\WatchHistoryRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: WatchHistoryRepository::class)]
class WatchHistory
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?\DateTime $watchedAt = null;

    #[ORM\Column]
    private ?int $lastKnownPosition = null;

    #[ORM\Column]
    private ?bool $isFinished = null;

    #[ORM\Column]
    private ?bool $hasUserStopped = null;

    #[ORM\ManyToOne(inversedBy: 'watchHistories')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Profile $profile = null;

    #[ORM\ManyToOne(inversedBy: 'watchHistories')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Title $title = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getWatchedAt(): ?\DateTime
    {
        return $this->watchedAt;
    }

    public function setWatchedAt(\DateTime $watchedAt): static
    {
        $this->watchedAt = $watchedAt;

        return $this;
    }

    public function getLastKnownPosition(): ?int
    {
        return $this->lastKnownPosition;
    }

    public function setLastKnownPosition(int $lastKnownPosition): static
    {
        $this->lastKnownPosition = $lastKnownPosition;

        return $this;
    }

    public function isFinished(): ?bool
    {
        return $this->isFinished;
    }

    public function setIsFinished(bool $isFinished): static
    {
        $this->isFinished = $isFinished;

        return $this;
    }

    public function hasUserStopped(): ?bool
    {
        return $this->hasUserStopped;
    }

    public function setHasUserStopped(bool $hasUserStopped): static
    {
        $this->hasUserStopped = $hasUserStopped;

        return $this;
    }

    public function getProfile(): ?Profile
    {
        return $this->profile;
    }

    public function setProfile(?Profile $profile): static
    {
        $this->profile = $profile;

        return $this;
    }

    public function getTitle(): ?Title
    {
        return $this->title;
    }

    public function setTitle(?Title $title): static
    {
        $this->title = $title;

        return $this;
    }
}
