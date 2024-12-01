<?php

namespace App\Factory;

use App\Entity\Place;
use Zenstruck\Foundry\LazyValue;
use Zenstruck\Foundry\Persistence\PersistentProxyObjectFactory;

/**
 * @extends PersistentProxyObjectFactory<Place>
 */
final class PlaceFactory extends PersistentProxyObjectFactory
{
    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#factories-as-services
     */
    public function __construct()
    {
    }

    public static function class(): string
    {
        return Place::class;
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#model-factories
     */
    protected function defaults(): array|callable
    {
        $name = ['Cathedrale', 'Musee', 'Burger King', 'La Marotte', 'Bowling', 'Laser Game'];

        return [
            'PostalCode' => '51100',
            'address' => self::faker()->address(),
            'category' => LazyValue::new(fn () => null),
            'city' => 'Reims',
            'latitude' => self::faker()->randomFloat(6, 3.9667, 4.05),
            'longitude' => self::faker()->randomFloat(6, 49.2167, 49.2833),
            'name' => self::faker()->randomElement($name),
            'price_min' => self::faker()->randomFloat(2, 0, 4),
            'price_max' => self::faker()->randomFloat(2, 4, 8),
            'visit_time' => self::faker()->randomFloat(2, 0.5, 2),
            'description' => self::faker()->text(100),
        ];
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#initialization
     */
    protected function initialize(): static
    {
        return $this// ->afterInstantiate(function(Place $place): void {})
        ;
    }
}
