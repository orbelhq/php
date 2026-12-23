<?php

declare(strict_types=1);

namespace Tests\Feature;

use Orbel\Testing\TestCase;
use Orbel\Testing\TestResponse;

final class OrdersTest extends TestCase
{
    private const string PATH = '/v1/orders';

    private const array ORDER = ['lines' => [['sku' => 'PEN', 'quantity' => 3, 'price' => 200]]];

    private const array LARGER = ['lines' => [['sku' => 'PEN', 'quantity' => 4, 'price' => 200]]];

    public function testAnOrderIsPlacedThenShownWithItsVersion(): void
    {
        $created = $this->place()->assertHeader('ETag', '"1"');
        $id = substr($created->header('Location'), strlen('/v1/orders/'));

        $this->get($created->header('Location'))
            ->assertOk()
            ->assertHeader('ETag', '"1"')
            ->assertJson(['data' => ['id' => $id, 'status' => 'open', 'total' => 600] + self::ORDER]);
    }

    public function testTheSameKeyPlacesOneOrder(): void
    {
        $first = $this->place();
        $again = $this->place();

        self::assertSame($first->header('Location'), $again->header('Location'));
        $this->post(self::PATH, self::LARGER, ['Idempotency-Key' => 'one'])->assertStatus(422);
        $this->post(self::PATH, self::ORDER)->assertStatus(400);
    }

    public function testAnOrderIsReplacedOnTheVersionThatTheClientRead(): void
    {
        $order = $this->place()->header('Location');

        $this->put($order, self::LARGER)->assertStatus(428);
        $this->put($order, self::LARGER, ['If-Match' => '"1"'])
            ->assertOk()
            ->assertHeader('ETag', '"2"')
            ->assertJsonPath('data.total', 800);
        $this->put($order, self::ORDER, ['If-Match' => '"1"'])->assertStatus(412);
        $this->get($order)->assertJsonPath('data.total', 800);
    }

    public function testAConfirmedOrderIsRefusedInItsOwnWords(): void
    {
        $order = $this->place()->header('Location');
        $this->post($order . '/confirm')->assertOk()->assertJsonPath('data.status', 'confirmed');

        $this->put($order, self::LARGER, ['If-Match' => '"2"'])
            ->assertStatus(409)
            ->assertJsonPath('type', 'https://example.com/problems/order-confirmed')
            ->assertJsonPath('detail', 'The order is confirmed: it no longer changes.');
    }

    public function testAnUnknownOrderAndAWrongLineAreRefused(): void
    {
        $this->get('/v1/orders/00000000-0000-4000-8000-000000000000')
            ->assertNotFound()
            ->assertJsonPath('detail', 'No order has this id.');
        $key = ['Idempotency-Key' => 'two'];
        $empty = ['quantity' => 0] + self::ORDER['lines'][0];
        $this->post(self::PATH, ['lines' => [$empty]], $key)->assertInvalid('lines.0.quantity');
        $this->post(self::PATH, ['lines' => []], $key)->assertInvalid('lines');
    }

    private function place(): TestResponse
    {
        return $this->post(self::PATH, self::ORDER, ['Idempotency-Key' => 'one'])->assertCreated();
    }
}
