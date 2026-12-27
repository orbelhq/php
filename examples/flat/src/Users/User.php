<?php

declare(strict_types=1);

namespace App\Users;

use Doctrine\ORM\Mapping\Column;
use Doctrine\ORM\Mapping\Entity;
use Doctrine\ORM\Mapping\GeneratedValue;
use Doctrine\ORM\Mapping\Id;
use Orbel\Data\Model;
use Orbel\Domain\RefusedException;

/**
 * What is stored of a user, in the table `users`.
 * The API shows it as a `UserResponse`, its public contract.
 */
#[Model]
#[Entity]
final class User
{
    #[Id, GeneratedValue, Column]
    public private(set) int $id;

    #[Column]
    public private(set) string $email;

    #[Column]
    public private(set) string $name;

    #[Column]
    public private(set) bool $active = true;

    /**
     * @throws RefusedException the second time
     */
    public function deactivate(): void
    {
        if (!$this->active) {
            throw new RefusedException('The user is already deactivated.');
        }

        $this->active = false;
    }
}
