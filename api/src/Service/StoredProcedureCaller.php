<?php

namespace App\Service;

use App\Service\Exception\ProcedureRefusedException;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Exception\DriverException;
use Doctrine\DBAL\Result;

/**
 * The one place where the API calls a stored procedure.
 *
 * The API's database account may not touch passwords or payment data directly,
 * so it uses procedures for those (see database/api_grants.sql). This class:
 *  - builds the CALL with placeholders (values are never put into the SQL text);
 *  - frees the result, because MariaDB sends an extra status result after a CALL and
 *    the connection refuses the next query until it is read;
 *  - turns a business-rule refusal (SIGNAL SQLSTATE '45000') into a ProcedureRefusedException
 *    whose message is the procedure's own reason.
 */
final class StoredProcedureCaller
{
    public function __construct(private readonly Connection $connection) {}

    /** Calls a procedure that returns no rows. */
    public function execute(string $procedure, array $params = []): void
    {
        $this->run($procedure, $params, static fn (Result $r) => null);
    }

    /** Calls a procedure and returns its first row (or null when it returned none). */
    public function fetchRow(string $procedure, array $params = []): ?array
    {
        return $this->run($procedure, $params, static fn (Result $r) => $r->fetchAssociative() ?: null);
    }

    /** Calls a procedure and returns the first column of its first row. */
    public function fetchValue(string $procedure, array $params = []): mixed
    {
        return $this->run($procedure, $params, static function (Result $r) {
            $value = $r->fetchOne();
            return $value === false ? null : $value;
        });
    }

    private function run(string $procedure, array $params, callable $read): mixed
    {
        // The name comes from our own code, but it is the only part not sent as a parameter: check it anyway.
        if (!preg_match('/^sp_[a-z_]+$/', $procedure)) {
            throw new \InvalidArgumentException('Invalid procedure name: ' . $procedure);
        }

        $sql = sprintf('CALL %s(%s)', $procedure, implode(', ', array_fill(0, count($params), '?')));

        try {
            $result = $this->connection->executeQuery($sql, array_values($params));
            try {
                return $read($result);
            } finally {
                $result->free();
            }
        } catch (DriverException $e) {
            // SQLSTATE 45000 + error 1644 = SIGNAL in the procedure: a business rule refused.
            if ($e->getSQLState() === '45000' && preg_match('/1644 (.+)$/s', $e->getMessage(), $m)) {
                throw new ProcedureRefusedException(trim($m[1]), 0, $e);
            }
            throw $e;
        }
    }
}
