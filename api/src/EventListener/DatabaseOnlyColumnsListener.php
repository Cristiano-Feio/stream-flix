<?php

namespace App\EventListener;

use Doctrine\Bundle\DoctrineBundle\Attribute\AsDoctrineListener;
use Doctrine\ORM\Tools\Event\GenerateSchemaEventArgs;
use Doctrine\ORM\Tools\ToolEvents;

/**
 * Some columns exist in the database but are deliberately not mapped on an entity,
 * because the API's database account may not read them (passwords, discounts).
 * The API reaches them only through views and stored procedures.
 *
 * Without this listener Doctrine's schema tools (doctrine:schema:validate,
 * doctrine:migrations:diff, make:migration) would see those columns as "not in the
 * mapping" and generate a migration that drops them. This adds them to the schema
 * Doctrine builds from the entities, so mapping and database stay in sync.
 */
#[AsDoctrineListener(event: ToolEvents::postGenerateSchema)]
final class DatabaseOnlyColumnsListener
{
    public function postGenerateSchema(GenerateSchemaEventArgs $args): void
    {
        $schema = $args->getSchema();

        if ($schema->hasTable('user_account')) {
            $account = $schema->getTable('user_account');
            $account->addColumn('password_hash', 'string', ['length' => 255]);
            $account->addColumn('discount_percentage', 'decimal', ['precision' => 5, 'scale' => 2, 'default' => '0.00']);
            $account->addColumn('discount_valid_until', 'datetime', ['notnull' => false]);
        }

        if ($schema->hasTable('profile')) {
            $schema->getTable('profile')->addColumn('password_hash', 'text', ['notnull' => false]);
        }
    }
}
