<?php

namespace App\Entity;

use App\Repository\SubtitlesRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SubtitlesRepository::class)]
class Subtitles
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 8)]
    private ?string $languageCode = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $subtitleUrl = null;

    #[ORM\Column]
    private ?bool $isCaption = null;

    #[ORM\ManyToOne(inversedBy: 'subtitles')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Episode $episode = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getLanguageCode(): ?string
    {
        return $this->languageCode;
    }

    public function setLanguageCode(string $languageCode): static
    {
        $this->languageCode = $languageCode;

        return $this;
    }

    public function getSubtitleUrl(): ?string
    {
        return $this->subtitleUrl;
    }

    public function setSubtitleUrl(string $subtitleUrl): static
    {
        $this->subtitleUrl = $subtitleUrl;

        return $this;
    }

    public function isCaption(): ?bool
    {
        return $this->isCaption;
    }

    public function setIsCaption(bool $isCaption): static
    {
        $this->isCaption = $isCaption;

        return $this;
    }

    public function getEpisode(): ?Episode
    {
        return $this->episode;
    }

    public function setEpisode(?Episode $episode): static
    {
        $this->episode = $episode;

        return $this;
    }
}
