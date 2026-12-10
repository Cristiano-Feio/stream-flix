<?php

namespace App\Controller;

use App\Entity\Invitation;
use App\Entity\UserAccount;
use App\Repository\UserAccountRepository;
use App\Service\InvitationService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class InvitationController extends AbstractController
{
    #[Route('/api/accounts/{accountId}/invitations', name: 'api_invitations_send', methods: ['POST'])]
    public function send(int $accountId, Request $request, UserAccountRepository $accountRepo, InvitationService $invitationService): JsonResponse
    {
        $currentUser = $this->getAuthenticatedUser();

        if (!$currentUser || $currentUser->getId() !== $accountId) {
            return $this->json(['error' => 'Unauthorized'], 403);
        }

        $inviter = $accountRepo->find($accountId);

        if (!$inviter) {
            return $this->json(['error' => 'Account not found'], 404);
        }
        $data = json_decode($request->getContent(), true);
        if (empty($data['email'])) {
            return $this->json(['error' => 'Invitee email is required'], 400);
        }
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            return $this->json(['error' => 'Invalid email format'], 400);
        }
        $existingAccount = $accountRepo->findOneBy(['email' => $data['email']]);
        if ($existingAccount) {
            return $this->json(['error' => 'User already has an account'], 409);
        }
        $invitation = $invitationService->createInvitation($inviter, $data['email']);
        return $this->json(['id' => $invitation->getId(), 'inviteeEmail' => $invitation->getInviteeEmail(), 'status' => $invitation->getStatus(), 'discountValidUntil' => $invitation->getDiscountValidUntil()->format('Y-m-d'), 'message' => 'Invitation sent'], 201);
    }

    #[Route('/api/invitations/{id}/accept', name: 'api_invitations_accept', methods: ['POST'])]
    public function accept(int $id, Request $request, UserAccountRepository $accountRepo, InvitationService $invitationService, EntityManagerInterface $em): JsonResponse
    {
        $invitation = $em->getRepository(Invitation::class)->find($id);
        if (!$invitation) {
            return $this->json(['error' => 'Invitation not found'], 404);
        }
        if (!$invitationService->isInvitationValid($invitation)) {
            return $this->json(['error' => 'Invitation expired or already used'], 400);
        }
        $data = json_decode($request->getContent(), true);
        if (empty($data['email']) || $data['email'] !== $invitation->getInviteeEmail()) {
            return $this->json(['error' => 'Email does not match invitation'], 403);
        }
        $inviteeAccount = $accountRepo->findOneBy(['email' => $data['email']]);
        if (!$inviteeAccount) {
            return $this->json(['error' => 'Please create an account first with this email'], 400);
        }
        try {
            $invitationService->acceptInvitation($invitation, $inviteeAccount);
        } catch (\RuntimeException $e) {
            // e.g. accepted a moment ago from another device: the procedure refuses the second accept
            return $this->json(['error' => $e->getMessage()], 409);
        }
        return $this->json(['message' => 'Invitation accepted. You both get 10% off!', 'discount' => '10% for 2 months', 'validUntil' => $invitation->getDiscountValidUntil()->format('d-m-Y')]);
    }

    private function getAuthenticatedUser(): ?UserAccount {
        $user = $this->getUser();

        if (!$user instanceof UserAccount) {
            return null;
        }

        return $user;
    }
}
