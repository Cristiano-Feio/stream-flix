<?php

namespace App\Entity;

use App\Entity\UserAccount;
use App\Repository\ProfileRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProfileRepository::class)]
class Profile
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 128)]
    private ?string $profileName = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $passwordHash = null;

    #[ORM\ManyToOne(inversedBy: 'profiles')]
    #[ORM\JoinColumn(nullable: false)]
    private ?UserAccount $owner = null;

    /**
     * @var Collection<int, Watchlist>
     */
    #[ORM\OneToMany(targetEntity: Watchlist::class, mappedBy: 'profile', orphanRemoval: true, cascade: ['persist'])]
    private Collection $watchlistItems;

    /**
     * @var Collection<int, WatchHistory>
     */
    #[ORM\OneToMany(targetEntity: WatchHistory::class, mappedBy: 'profile')]
    private Collection $watchHistories;

    #[ORM\ManyToOne(targetEntity: UserAccount::class, inversedBy: 'profiles')]
    #[ORM\JoinColumn(nullable: false)]
    private ?UserAccount $account = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $imageUrl = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $ageCategory = null;

    public function __construct()
    {
        $this->watchlistItems = new ArrayCollection();
        $this->watchHistories = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getProfileName(): ?string
    {
        return $this->profileName;
    }

    public function setProfileName(string $profileName): static
    {
        $this->profileName = $profileName;

        return $this;
    }

    public function getPasswordHash(): ?string
    {
        return $this->passwordHash;
    }

    public function setPasswordHash(string $passwordHash): static
    {
        $this->passwordHash = $passwordHash;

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
            $watchlistItem->setProfile($this);
        }

        return $this;
    }

    public function removeWatchlistItem(Watchlist $watchlistItem): static
    {
        if ($this->watchlistItems->removeElement($watchlistItem)) {
            // set the owning side to null (unless already changed)
            if ($watchlistItem->getProfile() === $this) {
                $watchlistItem->setProfile(null);
            }
        }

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
            $watchHistory->setProfile($this);
        }

        return $this;
    }

    public function removeWatchHistory(WatchHistory $watchHistory): static
    {
        if ($this->watchHistories->removeElement($watchHistory)) {
            // set the owning side to null (unless already changed)
            if ($watchHistory->getProfile() === $this) {
                $watchHistory->setProfile(null);
            }
        }

        return $this;
    }

    public function getImageUrl(): ?string
    {
        return $this->imageUrl;
    }

    public function setImageUrl(?string $imageUrl): static
    {
        $this->imageUrl = $imageUrl;
        return $this;
    }

    public function getAgeCategory(): ?string
    {
        return $this->ageCategory;
    }

    public function setAgeCategory(?string $ageCategory): static
    {
        $this->ageCategory = $ageCategory;
        return $this;
    }

    public function getAccount(): ?UserAccount
    {
        return $this->account;
    }

    public function setAccount(?UserAccount $account): static
    {
        $this->account = $account;
        return $this;
    }
}
