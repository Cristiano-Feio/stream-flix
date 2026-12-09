<?php

namespace App\Controller;

use App\Entity\Title;
use App\Repository\TitleRepository;
use App\Service\ResponseFormatterService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class TitleController extends AbstractController
{
    public function __construct(private ResponseFormatterService $formatter)
    {
    }

    #[Route('/api/titles', name: 'api_titles_index', methods: ['GET'])]
    public function index(Request $request, TitleRepository $repo): Response
    {
        try {
            $genreId = $request->query->get('genre');
            $type = $request->query->get('type');
            $minAge = $request->query->get('minAge');

            $qb = $repo->createQueryBuilder('t');

            if ($genreId && is_numeric($genreId)) {
                $qb->andWhere('t.genre = :genreId')->setParameter('genreId', (int)$genreId);
            }
            if ($type) {
                $qb->andWhere('t.titleType = :type')->setParameter('type', $type);
            }
            if ($minAge && is_numeric($minAge)) {
                $qb->andWhere('t.minAge <= :minAge')->setParameter('minAge', (int)$minAge);
            }

            $titles = $qb->getQuery()->getResult();

            $data = [];
            foreach ($titles as $title) {
                $titleType = $title->getTitleType();
                $titleTypeValue = is_object($titleType) ? $titleType->name : $titleType;

                $data[] = [
                    'id' => $title->getId(),
                    'name' => $title->getTitleName(),
                    'type' => $titleTypeValue,
                    'description' => $title->getDescription(),
                    'minAge' => $title->getMinAge(),
                    'availableQuality' => $title->getAvailableQuality(),
                    'genre' => $title->getGenre() ? [
                        'id' => $title->getGenre()->getId(),
                        'name' => $title->getGenre()->getName()
                    ] : null
                ];
            }

            return $this->formatter->format($request, $data, 200);

        } catch (\Exception $e) {
           return $this->formatter->format($request, [
                'error' => 'Failed to retrieve titles',
                'details' => $e->getMessage()
            ], 500);
        }
    }

    #[Route('/api/titles/{id}', name: 'api_titles_show', methods: ['GET'])]
    public function show(int $id, TitleRepository $repo, Request $request): Response
    {
        try {
            if ($id <= 0) {
                return $this->json(['error' => 'Invalid title ID'], 400);
            }

            $title = $repo->find($id);

            if (!$title) {
                return $this->json(['error' => 'Title not found'], 404);
            }

            $titleType = $title->getTitleType();
            $titleTypeValue = is_object($titleType) ? $titleType->name : $titleType;

            $data = [
                'id' => $title->getId(),
                'name' => $title->getTitleName(),
                'type' => $titleTypeValue,
                'description' => $title->getDescription(),
                'minAge' => $title->getMinAge(),
                'availableQuality' => $title->getAvailableQuality(),
                'tmdbId' => $title->getTmdbId(),
                'genre' => $title->getGenre() ? [
                    'id' => $title->getGenre()->getId(),
                    'name' => $title->getGenre()->getName()
                ] : null
            ];

            return $this->formatter->format($request, $data, 200);

        } catch (\Exception $e) {
            return $this->formatter->format($request, [
                'error' => 'Failed to retrieve titles',
                'details' => $e->getMessage()
            ], 500);;
        }
    }

    #[Route('/api/titles', name: 'api_titles_create', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $em): Response
    {
        try {
            $data = json_decode($request->getContent(), true);

            // Validate required fields
            $requiredFields = ['name', 'type', 'description', 'minAge'];
            foreach ($requiredFields as $field) {
                if (!isset($data[$field]) || empty($data[$field])) {
                    return $this->json(['error' => "Missing required field: $field"], 400);
                }
            }

            // Validate minAge is numeric
            if (!is_numeric($data['minAge']) || $data['minAge'] < 0) {
                return $this->json(['error' => 'minAge must be a positive number'], 400);
            }

            $title = new Title();
            $title->setTitleName($data['name']);

            // Handle enum type
            if (enum_exists('App\\Enum\\TitleType')) {
                try {
                    $title->setTitleType(\App\Enum\TitleType::from($data['type']));
                } catch (\ValueError $e) {
                    return $this->json(['error' => 'Invalid title type. Must be: FILM or SERIES'], 400);
                }
            } else {
                $title->setTitleType($data['type']);
            }

            $title->setDescription($data['description']);
            $title->setAvailableQuality($data['availableQuality'] ?? 'SD');
            $title->setMinAge((int)$data['minAge']);

            if (isset($data['tmdbId'])) {
                $title->setTmdbId($data['tmdbId']);
            }

            if (isset($data['genreId'])) {
                $genre = $em->getRepository(\App\Entity\Genre::class)->find($data['genreId']);
                if (!$genre) {
                    return $this->json(['error' => 'Genre not found'], 404);
                }
                $title->setGenre($genre);
            }

            $em->persist($title);
            $em->flush();

            $titleType = $title->getTitleType();
            $titleTypeValue = is_object($titleType) ? $titleType->name : $titleType;

            return $this->json([
                'id' => $title->getId(),
                'name' => $title->getTitleName(),
                'type' => $titleTypeValue,
                'description' => $title->getDescription(),
                'minAge' => $title->getMinAge(),
                'message' => 'Title created successfully'
            ], 201);
        } catch (\Exception $e) {
            return $this->formatter->format($request, [
                'error' => 'Failed to retrieve titles',
                'details' => $e->getMessage()
            ], 500);
        }
    }
}
