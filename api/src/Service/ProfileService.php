<?php

namespace App\Service;

use App\Entity\Profile;
use App\Entity\UserAccount;
use App\Repository\ProfileRepository;
use Doctrine\ORM\EntityManagerInterface;

final class ProfileService
{
    public function __construct(
        private readonly ProfileRepository $profileRepository,
        private readonly EntityManagerInterface $entityManager
    ) {}

    public function getProfilesByAccount(UserAccount $account): array
    {
        $profiles = $account->getProfiles();
        $data = [];

        foreach ($profiles as $profile) {
            $data[] = [
                'id' => $profile->getId(),
                'name' => $profile->getProfileName(),
                'ageCategory' => $profile->getAgeCategory(),
                'imageUrl' => $profile->getImageUrl(),
                'hasPin' => !empty($profile->getPasswordHash())
            ];
        }

        return $data;
    }

    public function createProfile(UserAccount $account, array $data): Profile
    {
        if (empty($data['profileName'])) {
            throw new \InvalidArgumentException('Profile name is required');
        }

        if (count($account->getProfiles()) >= 5) {
            throw new \InvalidArgumentException('Maximum 5 profiles allowed per account');
        }

        $profile = new Profile();
        $profile->setProfileName($data['profileName']);
        $profile->setAgeCategory($data['ageCategory'] ?? 'ADULTS');
        $profile->setImageUrl($data['imageUrl'] ?? null);
        $profile->setAccount($account);

        if (!empty($data['pin'])) {
            $this->validatePin($data['pin']);
            $profile->setPasswordHash(password_hash($data['pin'], PASSWORD_BCRYPT));
        }

        $this->entityManager->persist($profile);
        $this->entityManager->flush();

        return $profile;
    }

    public function updateProfile(Profile $profile, array $data): Profile
    {
        if (isset($data['profileName'])) {
            $profile->setProfileName($data['profileName']);
        }

        if (isset($data['ageCategory'])) {
            $profile->setAgeCategory($data['ageCategory']);
        }

        if (isset($data['imageUrl'])) {
            $profile->setImageUrl($data['imageUrl']);
        }

        if (isset($data['pin'])) {
            $this->validatePin($data['pin']);
            $profile->setPasswordHash(password_hash($data['pin'], PASSWORD_BCRYPT));
        }

        $this->entityManager->flush();

        return $profile;
    }

    public function deleteProfile(Profile $profile): void
    {
        $account = $profile->getAccount();

        if (count($account->getProfiles()) <= 1) {
            throw new \InvalidArgumentException('Cannot delete the last profile');
        }

        $this->entityManager->remove($profile);
        $this->entityManager->flush();
    }

    public function findById(int $id): ?Profile
    {
        return $this->profileRepository->find($id);
    }

    public function verifyOwnership(Profile $profile, UserAccount $user): bool
    {
        return $profile->getAccount()->getId() === $user->getId();
    }

    private function validatePin(string $pin): void
    {
        if (strlen($pin) !== 4 || !ctype_digit($pin)) {
            throw new \InvalidArgumentException('PIN must be exactly 4 digits');
        }
    }
}
