<?php

declare(strict_types=1);

namespace App\Orders\Domain;

use DomainException;

/**
 * A change of an order that is confirmed.
 */
final class OrderConfirmed extends DomainException {}
