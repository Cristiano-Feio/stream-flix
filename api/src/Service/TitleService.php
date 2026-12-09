<?php

namespace App\Service;

use App\Entity\Title;
use App\Repository\TitleRepository;
use App\Repository\GenreRepository;
use Doctrine\ORM\EntityManagerInterface;

class TitleService
{
    public function __construct(
        private TitleRepository $titleRepository,
        private GenreRepository $genreRepository,
        private EntityManagerInterface $em
    ) {}

    /**
     * Get all titles with optional filters
     */
    public function getTitles(?int $genreId = null, ?string $type = null, ?int $minAge = null): array
    {
        $qb = $this->titleRepository->createQueryBuilder('t');

        if ($genreId) {
            $qb->andWhere('t.genre = :genreId')->setParameter('genreId', $genreId);
        }
        if ($type) {
            $qb->andWhere('t.titleType = :type')->setParameter('type', $type);
        }
        if ($minAge) {
            $qb->andWhere('t.minAge <= :minAge')->setParameter('minAge', $minAge);
        }

        return $qb->getQuery()->getResult();
    }

    /**
     * Get single title by ID
     */
    public function getTitle(int $id): ?Title
    {
        return $this->titleRepository->find($id);
    }

    /**
     * Create new title
     */
    public function createTitle(array $data): Title
    {
        $title = new Title();
        $title->setTitleName($data['name']);

        if (enum_exists('App\\Enum\\TitleType')) {
            $title->setTitleType(\App\Enum\TitleType::from($data['type']));
        } else {
            $title->setTitleType($data['type']);
        }

        $title->setDescription($data['description']);
        $title->setAvailableQuality($data['availableQuality'] ?? 'SD');
        $title->setMinAge($data['minAge']);

        if (isset($data['tmdbId'])) {
            $title->setTmdbId($data['tmdbId']);
        }

        if (isset($data['genreId'])) {
            $genre = $this->genreRepository->find($data['genreId']);
            if ($genre) {
                $title->setGenre($genre);
            }
        }

        $this->em->persist($title);
        $this->em->flush();

        return $title;
    }

    /**
     * Serialize title to array
     */
    public function serializeTitle(Title $title, bool $detailed = false): array
    {
        $titleType = $title->getTitleType();
        $data = [
            'id' => $title->getId(),
            'name' => $title->getTitleName(),
            'type' => is_object($titleType) ? $titleType->name : $titleType,
            'description' => $title->getDescription(),
            'minAge' => $title->getMinAge(),
            'availableQuality' => $title->getAvailableQuality(),
        ];

        if ($detailed) {
            $data['tmdbId'] = $title->getTmdbId();
        }

        $data['genre'] = $title->getGenre() ? [
            'id' => $title->getGenre()->getId(),
            'name' => $title->getGenre()->getName()
        ] : null;

        return $data;
    }
}
