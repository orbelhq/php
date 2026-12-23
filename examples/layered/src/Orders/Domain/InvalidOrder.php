<?php

declare(strict_types=1);

namespace App\Orders\Domain;

use DomainException;

/**
 * An order that breaks a rule that it always keeps.
 */
final class InvalidOrder extends DomainException {}
