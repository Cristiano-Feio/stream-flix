<?php

namespace App\Service\Exception;

/**
 * A stored procedure refused because a business rule was not met (SIGNAL SQLSTATE '45000').
 * The message is the procedure's reason, safe to show to the user,
 * e.g. "Invitation is no longer pending".
 */
final class ProcedureRefusedException extends \RuntimeException
{
}
