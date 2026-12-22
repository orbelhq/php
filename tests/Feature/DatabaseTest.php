<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Users\Infrastructure\UserRepository;
use Orbel\Data\Storage;
use Orbel\Database\Database;
use Orbel\Database\Migrator;
use Orbel\Domain\RefusedException;
use PDO;
use Tests\TestCase;

final class DatabaseTest extends TestCase
{
    public function testTheMigrationsCreateTheTableOfTheUsers(): void
    {
        $users = $this->migrated();
        $ada = $users->create(['email' => 'ada@example.com', 'name' => 'Ada']);

        self::assertSame('Ada', $users->get($ada->id)->name);
    }

    public function testTheTableKeepsAnEmailOnce(): void
    {
        $users = $this->migrated();
        $users->create(['email' => 'ada@example.com', 'name' => 'Ada']);

        $this->expectException(RefusedException::class);
        $users->create(['email' => 'ada@example.com', 'name' => 'Other']);
    }

    /**
     * The users of a database in memory, to which the migrations were applied.
     */
    private function migrated(): UserRepository
    {
        $database = new Database(new PDO('sqlite::memory:'));
        new Migrator($database, $this->basePath() . '/database/migrations')->migrate();

        return new UserRepository(new Storage('unused', static fn(): Database => $database));
    }
}
