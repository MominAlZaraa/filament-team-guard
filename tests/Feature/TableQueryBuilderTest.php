<?php

namespace Filament\Jetstream\Tests\Feature;

use Filament\Jetstream\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

class TableQueryBuilderTest extends TestCase
{
    /**
     * Filament 5.10+ Table::query() requires Eloquent Builder, not Relation.
     */
    #[DataProvider('tableQuerySources')]
    public function test_table_query_uses_get_query_before_latest(string $relativePath, string $relationCall): void
    {
        $source = file_get_contents(dirname(__DIR__, 2) . $relativePath);

        $this->assertStringContainsString(
            "{$relationCall}->getQuery()->latest()",
            $source,
            "{$relativePath} must pass an Eloquent Builder to Table::query()."
        );

        $this->assertStringNotContainsString(
            "{$relationCall}->latest()",
            $source,
            "{$relativePath} must not pass a Relation to Table::query()."
        );
    }

    /**
     * @return array<string, array{0: string, 1: string}>
     */
    public static function tableQuerySources(): array
    {
        return [
            'pending team invitations' => [
                '/src/Livewire/Teams/PendingTeamInvitations.php',
                'teamInvitations()',
            ],
            'manage api tokens' => [
                '/src/Livewire/ApiTokens/ManageApiTokens.php',
                'tokens()',
            ],
            'passkey authentication' => [
                '/src/TwoFactor/Livewire/PasskeyAuthentication.php',
                'passkeys()',
            ],
        ];
    }
}
