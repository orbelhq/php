<?php

declare(strict_types=1);

namespace App\Orders\Domain;

use DomainException;

/**
 * The order was paid or cancelled: it changes no more.
 */
final class OrderClosed extends DomainException {}
