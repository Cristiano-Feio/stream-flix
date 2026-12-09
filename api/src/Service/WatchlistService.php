<?php

namespace App\Service;

use App\Entity\Watchlist;
use App\Entity\UserAccount;
use App\Repository\ProfileRepository;
use App\Repository\TitleRepository;
use Doctrine\ORM\EntityManagerInterface;

final class WatchlistService
{
    public function __construct(
        private readonly ProfileRepository $profileRepository,
        private readonly TitleRepository $titleRepository,
        private readonly EntityManagerInterface $entityManager
    ) {}

    public function getWatchlistForProfile(int $profileId, ?UserAccount $currentUser = null): array
    {
        $profile = $this->profileRepository->find($profileId);
        if (!$profile) {
            throw new \InvalidArgumentException('Profile not found');
        }

        if ($currentUser && $profile->getAccount()->getId() !== $currentUser->getId()) {
            throw new \RuntimeException('Unauthorized');
        }

        $watchlistItems = $profile->getWatchlistItems();
        $data = [];

        foreach ($watchlistItems as $item) {
            $title = $item->getTitle();
            $data[] = [
                'id' => $item->getId(),
                'title' => [
                    'id' => $title->getId(),
                    'name' => $title->getTitleName(),
                    'type' => is_object($title->getTitleType()) ? $title->getTitleType()->name : $title->getTitleType(),
                    'description' => $title->getDescription(),
                    'minAge' => $title->getMinAge()
                ],
                'addedAt' => $item->getAddedAt() ? $item->getAddedAt()->format('Y-m-d H:i:s') : null
            ];
        }

        return $data;
    }

    public function addToWatchlist(int $profileId, int $titleId): Watchlist
    {
        $profile = $this->profileRepository->find($profileId);
        if (!$profile) {
            throw new \InvalidArgumentException('Profile not found');
        }

        $title = $this->titleRepository->find($titleId);
        if (!$title) {
            throw new \InvalidArgumentException('Title not found');
        }

        // Check if already in watchlist
        foreach ($profile->getWatchlistItems() as $item) {
            if ($item->getTitle()->getId() === $title->getId()) {
                throw new \InvalidArgumentException('Title already in watchlist');
            }
        }

        $watchlist = new Watchlist();
        $watchlist->setProfile($profile);
        $watchlist->setTitle($title);
        $watchlist->setAddedAt(new \DateTimeImmutable());

        $this->entityManager->persist($watchlist);
        $this->entityManager->flush();

        return $watchlist;
    }

    public function removeFromWatchlist(int $watchlistId): void
    {
        $watchlist = $this->entityManager->getRepository(Watchlist::class)->find($watchlistId);

        if (!$watchlist) {
            throw new \InvalidArgumentException('Watchlist item not found');
        }

        $this->entityManager->remove($watchlist);
        $this->entityManager->flush();
    }
}
