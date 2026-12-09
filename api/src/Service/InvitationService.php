<?php

namespace App\Service;

use App\Entity\Invitation;
use App\Entity\UserAccount;
use App\Repository\InvitationRepository;
use App\Service\EmailService;
use Doctrine\ORM\EntityManagerInterface;

class InvitationService
{
    public function __construct(
        private InvitationRepository $invitationRepo,
        private EmailService $emailService,
        private EntityManagerInterface $em
    ) {}

    public function createInvitation(UserAccount $inviter, string $inviteeEmail): Invitation
    {
        $invitation = new Invitation();
        $invitation->setInvitor($inviter);
        $invitation->setInviterEmail($inviter->getEmail());
        $invitation->setInviteeEmail($inviteeEmail);
        $invitation->setStatus('PENDING');
        $invitation->setDiscountValidUntil((new \DateTime())->modify('+30 days'));

        $this->em->persist($invitation);
        $this->em->flush();

        $this->emailService->sendInvitationEmail($inviteeEmail, $inviter->getEmail(), $invitation->getId());

        return $invitation;
    }

    public function acceptInvitation(Invitation $invitation, UserAccount $inviteeAccount): void
    {
        if ($invitation->getStatus() !== 'PENDING') {
            throw new \RuntimeException('Invitation already ' . strtolower($invitation->getStatus()));
        }

        $invitation->setStatus('ACCEPTED');
        $invitation->setInvitee($inviteeAccount);
        $this->em->flush();
    }

    public function getDiscountForAccount(UserAccount $account): float
    {
        $receivedInvitations = $this->invitationRepo->findBy(['inviteeEmail' => $account->getEmail(), 'status' => 'ACCEPTED']);
        foreach ($receivedInvitations as $invitation) {
            if ($invitation->getDiscountValidUntil() > new \DateTime()) {
                return 10.0;
            }
        }
        $sentInvitations = $this->invitationRepo->findBy(['invitor' => $account, 'status' => 'ACCEPTED']);
        foreach ($sentInvitations as $invitation) {
            if ($invitation->getDiscountValidUntil() > new \DateTime()) {
                return 10.0;
            }
        }
        return 0.0;
    }

    public function isInvitationValid(Invitation $invitation): bool
    {
        return $invitation->getStatus() === 'PENDING' && $invitation->getDiscountValidUntil() > new \DateTime();
    }
}
