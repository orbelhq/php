<?php

declare(strict_types=1);

namespace App\Users;

use Orbel\Data\Model;
use Orbel\Data\Unique;
use Orbel\Domain\RefusedException;

/**
 * What is stored of a user.
 * The API shows it as a `UserResponse`, its public contract.
 */
#[Model]
final readonly class User
{
    public int $id;

    #[Unique]
    public string $email;

    public string $name;

    public bool $active;

    /**
     * What changes in a user that is deactivated, once.
     *
     * @return array{active: bool}
     *
     * @throws RefusedException the second time
     */
    public function deactivated(): array
    {
        return $this->active
            ? ['active' => false]
            : throw new RefusedException('The user is already deactivated.');
    }
}
