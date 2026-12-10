<?php

namespace App\Service;

use App\Entity\Invitation;
use App\Entity\UserAccount;
use App\Service\EmailService;
use App\Service\Exception\ProcedureRefusedException;
use Doctrine\ORM\EntityManagerInterface;

class InvitationService
{
    public function __construct(
        private EmailService $emailService,
        private EntityManagerInterface $em,
        private StoredProcedureCaller $procedures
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
     * @throws ProcedureRefusedException with the procedure's reason when the invitation cannot be accepted
     */
    public function acceptInvitation(Invitation $invitation, UserAccount $inviteeAccount): void
    {
        $this->procedures->execute('sp_activate_invitation_discount', [$invitation->getId(), $inviteeAccount->getId()]);

        // The procedure changed the invitation behind Doctrine's back: reload it.
        $this->em->refresh($invitation);
    }

    /** Active discount percentage of an account (0 when none), read through vw_api_account_discounts. */
    public function getDiscountForAccount(UserAccount $account): float
    {
        $percentage = $this->em->getConnection()->fetchOne(
            'SELECT active_discount_percentage FROM vw_api_account_discounts WHERE account_id = ?',
            [$account->getId()]
        );

        return $percentage === false ? 0.0 : (float) $percentage;
    }

    public function isInvitationValid(Invitation $invitation): bool
    {
        return $invitation->getStatus() === 'PENDING' && $invitation->getDiscountValidUntil() > new \DateTime();
    }
}
