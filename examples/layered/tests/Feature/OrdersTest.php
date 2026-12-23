<?php

declare(strict_types=1);

namespace Tests\Feature;

use Orbel\Testing\TestCase;
use Orbel\Testing\TestResponse;
use PHPUnit\Framework\Attributes\TestWith;

final class OrdersTest extends TestCase
{
    private const string PATH = '/v1/orders';

    private const array ORDER = [
        'customer' => 'Ada',
        'lines' => [['product' => 'Lamp', 'quantity' => 2, 'unit_price' => 3550]],
    ];

    public function testAnOrderIsPlacedThenShownWithItsVersion(): void
    {
        $order = $this->place()->assertHeader('ETag', '"1"')->header('Location');
        $id = substr($order, strlen('/v1/orders/'));

        $this->get($order)
            ->assertOk()
            ->assertHeader('ETag', '"1"')
            ->assertJson(['data' => ['id' => $id] + self::ORDER + ['status' => 'placed', 'total' => 7100]]);
        $this->get($order, ['If-None-Match' => '"1"'])->assertStatus(304)->assertHeader('ETag', '"1"');
    }

    public function testTheSameKeyPlacesOneOrder(): void
    {
        $first = $this->place();
        $again = $this->place();

        self::assertSame($first->header('Location'), $again->header('Location'));
        $this->post(self::PATH, ['customer' => 'Grace'] + self::ORDER, ['Idempotency-Key' => 'one'])->assertStatus(422);
        $this->post(self::PATH, self::ORDER)->assertStatus(400);
    }

    public function testEachOrderHasARandomUuid(): void
    {
        $order = $this->place()->header('Location');
        $other = $this->post(self::PATH, self::ORDER, ['Idempotency-Key' => 'two'])->assertCreated();

        self::assertMatchesRegularExpression('/-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}\z/', $order);
        self::assertNotSame($order, $other->header('Location'));
    }

    #[TestWith(['pay', 'paid'])]
    #[TestWith(['cancel', 'cancelled'])]
    public function testAnOrderIsClosedOnTheVersionThatTheClientRead(string $verb, string $status): void
    {
        $order = $this->place()->header('Location');
        $close = sprintf('%s/%s', $order, $verb);

        $this->post($close)->assertStatus(428);
        $this->post($close, [], ['If-Match' => 'W/"1"'])->assertStatus(412);
        $this->post($close, [], ['If-Match' => '"2"'])->assertStatus(412);
        $this->get($order)->assertHeader('ETag', '"1"')->assertJsonPath('data.status', 'placed');

        $this->post($close, [], ['If-Match' => '"1"'])
            ->assertOk()
            ->assertHeader('ETag', '"2"')
            ->assertJsonPath('data.status', $status);
        $this->get($order)->assertHeader('ETag', '"2"')->assertJsonPath('data.status', $status);
        $this->post($close, [], ['If-Match' => '"1"'])->assertStatus(412);
    }

    #[TestWith(['pay', 'cancel', 'The order is already paid.'])]
    #[TestWith(['cancel', 'pay', 'The order is already cancelled.'])]
    #[TestWith(['pay', 'pay', 'The order is already paid.'])]
    #[TestWith(['cancel', 'cancel', 'The order is already cancelled.'])]
    public function testAClosedOrderIsRefusedInItsOwnWords(string $first, string $second, string $detail): void
    {
        $order = $this->place()->header('Location');
        $this->post(sprintf('%s/%s', $order, $first), [], ['If-Match' => '*'])->assertOk();

        $this->post(sprintf('%s/%s', $order, $second), [], ['If-Match' => '"2"'])
            ->assertStatus(409)
            ->assertHeader('Content-Type', 'application/problem+json')
            ->assertJsonPath('type', 'https://example.com/problems/order-closed')
            ->assertJsonPath('title', 'The order is closed')
            ->assertJsonPath('detail', $detail);
        $this->get($order)->assertHeader('ETag', '"2"');
    }

    public function testAnUnknownOrderIsNotFound(): void
    {
        $unknown = '/v1/orders/00000000-0000-4000-8000-000000000000';

        $this->get($unknown)
            ->assertNotFound()
            ->assertHeader('Content-Type', 'application/problem+json')
            ->assertJsonPath('detail', 'No order has this id.');
        $this->post($unknown . '/pay', [], ['If-Match' => '"1"'])->assertNotFound();
        $this->post($unknown . '/cancel', [], ['If-Match' => '"1"'])->assertNotFound();
    }

    public function testAnOrderWithoutACustomerOrALineIsRefused(): void
    {
        $key = ['Idempotency-Key' => 'two'];
        $none = ['quantity' => 0] + self::ORDER['lines'][0];

        $this->post(self::PATH, ['customer' => ''] + self::ORDER, $key)->assertInvalid('customer');
        $this->post(self::PATH, ['lines' => []] + self::ORDER, $key)->assertInvalid('lines');
        $this->post(self::PATH, ['lines' => [$none]] + self::ORDER, $key)->assertInvalid('lines.0.quantity');
    }

    private function place(): TestResponse
    {
        return $this->post(self::PATH, self::ORDER, ['Idempotency-Key' => 'one'])->assertCreated();
    }
}
