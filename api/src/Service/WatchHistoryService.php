<?php

namespace App\Service;

use App\Entity\Profile;
use App\Entity\Title;
use App\Entity\WatchHistory;
use App\Repository\WatchHistoryRepository;
use App\Repository\ProfileRepository;
use App\Repository\TitleRepository;
use Doctrine\ORM\EntityManagerInterface;

class WatchHistoryService
{
    public function __construct(
        private WatchHistoryRepository $historyRepo,
        private ProfileRepository $profileRepo,
        private TitleRepository $titleRepo,
        private EntityManagerInterface $em
    ) {}

    public function startWatching(Profile $profile, Title $title): WatchHistory
    {
        $history = new WatchHistory();
        $history->setProfile($profile);
        $history->setTitle($title);
        $history->setWatchedAt(new \DateTime());
        $history->setLastKnownPosition(0);
        $history->setIsFinished(false);

        $this->em->persist($history);
        $this->em->flush();

        return $history;
    }

    public function updateProgress(WatchHistory $history, int $position, bool $finished = false): void
    {
        $history->setLastKnownPosition($position);
        $history->setIsFinished($finished);

        if ($finished) {
            $this->removeFromWatchlistWhenFinished($history);
        }

        $this->em->flush();
    }

    public function getHistory(Profile $profile): array
    {
        return $this->historyRepo->findBy(['profile' => $profile], ['startedAt' => 'DESC']);
    }

    public function isWatched(Profile $profile, Title $title): bool
    {
        $history = $this->historyRepo->findOneBy([
            'profile' => $profile,
            'title' => $title,
            'isFinished' => true
        ]);
        return $history !== null;
    }

    private function removeFromWatchlistWhenFinished(WatchHistory $history): void
    {
        $profile = $history->getProfile();
        $title = $history->getTitle();

        foreach ($profile->getWatchlistItems() as $item) {
            if ($item->getTitle()->getId() === $title->getId()) {
                $this->em->remove($item);
                break;
            }
        }
    }

    public function startWatchingById(int $profileId, int $titleId): WatchHistory
    {
        $profile = $this->profileRepo->find($profileId);
        if (!$profile) {
            throw new \InvalidArgumentException('Profile not found');
        }

        $title = $this->titleRepo->find($titleId);
        if (!$title) {
            throw new \InvalidArgumentException('Title not found');
        }

        return $this->startWatching($profile, $title);
    }

    public function updateProgressById(int $watchHistoryId, ?int $position = null, ?bool $finished = null): WatchHistory
    {
        $watchHistory = $this->historyRepo->find($watchHistoryId);

        if (!$watchHistory) {
            throw new \InvalidArgumentException('Watch history not found');
        }

        if ($position !== null) {
            $watchHistory->setLastKnownPosition($position);
        }

        if ($finished !== null) {
            $watchHistory->setIsFinished($finished);

            if ($finished === true) {
                $this->removeFromWatchlistWhenFinished($watchHistory);
            }
        }

        $this->em->flush();

        return $watchHistory;
    }

    public function getHistoryForProfile(int $profileId): array
    {
        $profile = $this->profileRepo->find($profileId);
        if (!$profile) {
            throw new \InvalidArgumentException('Profile not found');
        }

        $histories = $profile->getWatchHistories();
        $data = [];

        foreach ($histories as $history) {
            $title = $history->getTitle();
            $data[] = [
                'id' => $history->getId(),
                'title' => [
                    'id' => $title->getId(),
                    'name' => $title->getTitleName(),
                    'type' => is_object($title->getTitleType()) ? $title->getTitleType()->name : $title->getTitleType()
                ],
                'startedAt' => $history->getWatchedAt()->format('Y-m-d H:i:s'),
                'lastPosition' => $history->getLastKnownPosition(),
                'finished' => $history->isFinished()
            ];
        }

        return $data;
    }
}
