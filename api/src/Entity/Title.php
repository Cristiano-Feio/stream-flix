<?php

namespace App\Entity;

use App\Enum\TitleType;
use App\Repository\TitleRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TitleRepository::class)]
class Title
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 200)]
    private ?string $titleName = null;

    #[ORM\Column(type: 'string', enumType: TitleType::class)]
    private TitleType $titleType;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $description = null;

    #[ORM\Column(type: 'json')]
    private array $availableQuality = [];

    #[ORM\Column]
    private ?int $min_age = null;

    #[ORM\Column(nullable: true)]
    private ?int $tmdbId = null;

    /**
     * @var Collection<int, Watchlist>
     */
    #[ORM\OneToMany(targetEntity: Watchlist::class, mappedBy: 'title')]
    private Collection $watchlistItems;

    /**
     * @var Collection<int, Episode>
     */
    #[ORM\OneToMany(targetEntity: Episode::class, mappedBy: 'title')]
    private Collection $episodes;

    #[ORM\ManyToOne(inversedBy: 'titles')]
    #[ORM\JoinColumn(nullable: true)]
    private ?Genre $genre = null;

    /**
     * @var Collection<int, Series>
     */
    #[ORM\OneToMany(targetEntity: Series::class, mappedBy: 'title')]
    private Collection $seriesList;

    #[ORM\OneToOne(mappedBy: 'title', cascade: ['persist', 'remove'])]
    private ?Film $film = null;

    /**
     * @var Collection<int, WatchHistory>
     */
    #[ORM\OneToMany(targetEntity: WatchHistory::class, mappedBy: 'title')]
    private Collection $watchHistories;

    /**
     * @var Collection<int, TitleGenre>
     */
    #[ORM\OneToMany(targetEntity: TitleGenre::class, mappedBy: 'title')]
    private Collection $titleGenres;

    public function __construct()
    {
        $this->watchlistItems = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitleName(): ?string
    {
        return $this->titleName;
    }

    public function setTitleName(string $titleName): static
    {
        $this->titleName = $titleName;

        return $this;
    }

    public function getTitleType(): ?TitleType
    {
        return $this->titleType;
    }

    public function setTitleType(TitleType $titleType): static
    {
        $this->titleType = $titleType;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getAvailableQuality(): array
    {
        return $this->availableQuality;
    }

    public function setAvailableQuality(array $availableQuality): static
    {
        $this->availableQuality = $availableQuality;

        return $this;
    }

    public function getMinAge(): ?int
    {
        return $this->min_age;
    }

    public function setMinAge(int $min_age): static
    {
        $this->min_age = $min_age;

        return $this;
    }

    public function getTmdbId(): ?int
    {
        return $this->tmdbId;
    }

    public function setTmdbId(?int $tmdbId): static
    {
        $this->tmdbId = $tmdbId;

        return $this;
    }

    /**
     * @return Collection<int, Watchlist>
     */
    public function getWatchlistItems(): Collection
    {
        return $this->watchlistItems;
    }

    public function addWatchlistItem(Watchlist $watchlistItem): static
    {
        if (!$this->watchlistItems->contains($watchlistItem)) {
            $this->watchlistItems->add($watchlistItem);
            $watchlistItem->setTitle($this);
        }

        return $this;
    }

    public function removeWatchlistItem(Watchlist $watchlistItem): static
    {
        if ($this->watchlistItems->removeElement($watchlistItem)) {
            // set the owning side to null (unless already changed)
            if ($watchlistItem->getTitle() === $this) {
                $watchlistItem->setTitle(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Episode>
     */
    public function getEpisodes(): Collection
    {
        return $this->episodes;
    }

    public function addEpisode(Episode $episode): static
    {
        if (!$this->episodes->contains($episode)) {
            $this->episodes->add($episode);
            $episode->setTitle($this);
        }

        return $this;
    }

    public function removeEpisode(Episode $episode): static
    {
        if ($this->episodes->removeElement($episode)) {
            // set the owning side to null (unless already changed)
            if ($episode->getTitle() === $this) {
                $episode->setTitle(null);
            }
        }

        return $this;
    }

    public function getGenre(): ?Genre
    {
        return $this->genre;
    }

    public function setGenre(?Genre $genre): static
    {
        $this->genre = $genre;

        return $this;
    }

    /**
     * @return Collection<int, Series>
     */
    public function getSeriesList(): Collection
    {
        return $this->seriesList;
    }

    public function addSeriesList(Series $seriesList): static
    {
        if (!$this->seriesList->contains($seriesList)) {
            $this->seriesList->add($seriesList);
            $seriesList->setTitle($this);
        }

        return $this;
    }

    public function removeSeriesList(Series $seriesList): static
    {
        if ($this->seriesList->removeElement($seriesList)) {
            // set the owning side to null (unless already changed)
            if ($seriesList->getTitle() === $this) {
                $seriesList->setTitle(null);
            }
        }

        return $this;
    }

    public function getFilm(): ?Film
    {
        return $this->film;
    }

    public function setFilm(Film $film): static
    {
        // set the owning side of the relation if necessary
        if ($film->getTitle() !== $this) {
            $film->setTitle($this);
        }

        $this->film = $film;

        return $this;
    }

    /**
     * @return Collection<int, WatchHistory>
     */
    public function getWatchHistories(): Collection
    {
        return $this->watchHistories;
    }

    public function addWatchHistory(WatchHistory $watchHistory): static
    {
        if (!$this->watchHistories->contains($watchHistory)) {
            $this->watchHistories->add($watchHistory);
            $watchHistory->setTitle($this);
        }

        return $this;
    }

    public function removeWatchHistory(WatchHistory $watchHistory): static
    {
        if ($this->watchHistories->removeElement($watchHistory)) {
            // set the owning side to null (unless already changed)
            if ($watchHistory->getTitle() === $this) {
                $watchHistory->setTitle(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, TitleGenre>
     */
    public function getTitleGenres(): Collection
    {
        return $this->titleGenres;
    }

    public function addTitleGenre(TitleGenre $titleGenre): static
    {
        if (!$this->titleGenres->contains($titleGenre)) {
            $this->titleGenres->add($titleGenre);
            $titleGenre->setTitle($this);
        }

        return $this;
    }

    public function removeTitleGenre(TitleGenre $titleGenre): static
    {
        if ($this->titleGenres->removeElement($titleGenre)) {
            // set the owning side to null (unless already changed)
            if ($titleGenre->getTitle() === $this) {
                $titleGenre->setTitle(null);
            }
        }

        return $this;
    }
}
