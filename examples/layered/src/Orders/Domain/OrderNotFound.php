<?php

declare(strict_types=1);

namespace App\Orders\Domain;

use DomainException;

/**
 * No order has this id.
 */
final class OrderNotFound extends DomainException {}
