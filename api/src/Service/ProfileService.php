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
        private readonly EntityManagerInterface $entityManager,
        private readonly StoredProcedureCaller $procedures
    ) {}

    public function getProfilesByAccount(UserAccount $account): array
    {
        // "Has a PIN" comes from a view: the API's database account cannot read the PIN hash.
        $hasPin = $this->entityManager->getConnection()->fetchAllKeyValue(
            'SELECT profile_id, has_pin FROM vw_api_profile_pin_status WHERE account_id = ?',
            [$account->getId()]
        );

        $profiles = $account->getProfiles();
        $data = [];

        foreach ($profiles as $profile) {
            $data[] = [
                'id' => $profile->getId(),
                'name' => $profile->getProfileName(),
                'ageCategory' => $profile->getAgeCategory(),
                'imageUrl' => $profile->getImageUrl(),
                'hasPin' => (bool) ($hasPin[$profile->getId()] ?? false)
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

        $pin = $data['pin'] ?? null;
        if (!empty($pin)) {
            $this->validatePin($pin);
        }

        // Profile and PIN together, or neither.
        $this->entityManager->wrapInTransaction(function () use ($profile, $pin): void {
            $this->entityManager->persist($profile);
            $this->entityManager->flush();   // the profile needs its id before the PIN can be set

            if (!empty($pin)) {
                $this->setPin($profile, $pin);
            }
        });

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
        }

        // Name/picture changes and PIN together, or neither.
        $this->entityManager->wrapInTransaction(function () use ($profile, $data): void {
            $this->entityManager->flush();

            if (isset($data['pin'])) {
                $this->setPin($profile, $data['pin']);
            }
        });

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

    // Through the procedure: the API's database account cannot write profile.password_hash itself.
    private function setPin(Profile $profile, string $pin): void
    {
        $this->procedures->execute('sp_set_profile_pin', [$profile->getId(), password_hash($pin, PASSWORD_BCRYPT)]);
    }

    private function validatePin(string $pin): void
    {
        if (strlen($pin) !== 4 || !ctype_digit($pin)) {
            throw new \InvalidArgumentException('PIN must be exactly 4 digits');
        }
    }
}
