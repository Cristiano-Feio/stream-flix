<?php

namespace App\Entity;

use App\Repository\EpisodeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EpisodeRepository::class)]
class Episode
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?int $seasonId = null;

    #[ORM\Column]
    private ?int $titleID = null;

    #[ORM\Column]
    private ?int $episodeDuration = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $episodeDescription = null;

    #[ORM\Column(length: 150)]
    private ?string $episodeName = null;

    #[ORM\Column]
    private ?int $episodeNumber = null;

    #[ORM\ManyToOne(inversedBy: 'episodes')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Season $season = null;

    #[ORM\ManyToOne(inversedBy: 'episodes')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Title $title = null;

    /**
     * @var Collection<int, Subtitles>
     */
    #[ORM\OneToMany(targetEntity: Subtitles::class, mappedBy: 'episode')]
    private Collection $subtitles;

    public function __construct()
    {
        $this->subtitles = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSeasonId(): ?int
    {
        return $this->seasonId;
    }

    public function setSeasonId(int $seasonId): static
    {
        $this->seasonId = $seasonId;

        return $this;
    }

    public function getTitleID(): ?int
    {
        return $this->titleID;
    }

    public function setTitleID(int $titleID): static
    {
        $this->titleID = $titleID;

        return $this;
    }

    public function getEpisodeDuration(): ?int
    {
        return $this->episodeDuration;
    }

    public function setEpisodeDuration(int $episodeDuration): static
    {
        $this->episodeDuration = $episodeDuration;

        return $this;
    }

    public function getEpisodeDescription(): ?string
    {
        return $this->episodeDescription;
    }

    public function setEpisodeDescription(string $episodeDescription): static
    {
        $this->episodeDescription = $episodeDescription;

        return $this;
    }

    public function getEpisodeName(): ?string
    {
        return $this->episodeName;
    }

    public function setEpisodeName(string $episodeName): static
    {
        $this->episodeName = $episodeName;

        return $this;
    }

    public function getEpisodeNumber(): ?int
    {
        return $this->episodeNumber;
    }

    public function setEpisodeNumber(int $episodeNumber): static
    {
        $this->episodeNumber = $episodeNumber;

        return $this;
    }

    public function getSeason(): ?Season
    {
        return $this->season;
    }

    public function setSeason(?Season $season): static
    {
        $this->season = $season;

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

    /**
     * @return Collection<int, Subtitles>
     */
    public function getSubtitles(): Collection
    {
        return $this->subtitles;
    }

    public function addSubtitle(Subtitles $subtitle): static
    {
        if (!$this->subtitles->contains($subtitle)) {
            $this->subtitles->add($subtitle);
            $subtitle->setEpisode($this);
        }

        return $this;
    }

    public function removeSubtitle(Subtitles $subtitle): static
    {
        if ($this->subtitles->removeElement($subtitle)) {
            // set the owning side to null (unless already changed)
            if ($subtitle->getEpisode() === $this) {
                $subtitle->setEpisode(null);
            }
        }

        return $this;
    }
}
