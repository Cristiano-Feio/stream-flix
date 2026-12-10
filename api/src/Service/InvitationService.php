<?php

namespace App\Service;

use App\Entity\Invitation;
use App\Entity\UserAccount;
use App\Repository\InvitationRepository;
use App\Service\EmailService;
use Doctrine\DBAL\Exception\DriverException;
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

    /**
     * Accepts the invitation and gives inviter and invitee the discount.
     * The checks and all writes happen in the stored procedure, in one database transaction,
     * so a failure (or a second accept at the same moment) can never leave only one account discounted.
     *
     * @throws \RuntimeException with the procedure's reason when the invitation cannot be accepted
     */
    public function acceptInvitation(Invitation $invitation, UserAccount $inviteeAccount): void
    {
        try {
            $this->em->getConnection()->executeStatement(
                'CALL sp_activate_invitation_discount(?, ?)',
                [$invitation->getId(), $inviteeAccount->getId()]
            );
        } catch (DriverException $e) {
            // SQLSTATE 45000 = a business rule in the procedure refused (SIGNAL); its text is the reason.
            if ($e->getSQLState() === '45000' && preg_match('/1644 (.+)$/s', $e->getMessage(), $m)) {
                throw new \RuntimeException(trim($m[1]), 0, $e);
            }
            throw $e;
        }

        // The procedure changed these rows behind Doctrine's back: reload them.
        $this->em->refresh($invitation);
        $this->em->refresh($inviteeAccount);
        $this->em->refresh($invitation->getInvitor());
    }

    public function getDiscountForAccount(UserAccount $account): float
    {
        $validUntil = $account->getDiscountValidUntil();
        if ($validUntil !== null && $validUntil > new \DateTime()) {
            return $account->getDiscountPercentage();
        }
        return 0.0;
    }

    public function isInvitationValid(Invitation $invitation): bool
    {
        return $invitation->getStatus() === 'PENDING' && $invitation->getDiscountValidUntil() > new \DateTime();
    }
}
