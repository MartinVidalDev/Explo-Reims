<?php

namespace App\Factory;

use App\Entity\Image;
use Zenstruck\Foundry\Persistence\PersistentProxyObjectFactory;

/**
 * @extends PersistentProxyObjectFactory<Image>
 */
final class ImageFactory extends PersistentProxyObjectFactory
{
    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#factories-as-services
     *
     * @todo inject services if required
     */
    public function __construct()
    {
    }

    public static function class(): string
    {
        return Image::class;
    }

    /**
     * Default values for the Image entity attributes.
     * It generates simulated binary data for the BLOB type.
     * For example with a base64 encoded image of cats.
     *
     */
    protected function defaults(): array|callable
    {
        $imageBinary = base64_encode(self::faker()->image(null, 640, 480, 'cats', false));

        return [
            'image' => $imageBinary,
            'place' => null,
        ];

    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#initialization
     */
    protected function initialize(): static
    {
        return $this
            // ->afterInstantiate(function(Image $image): void {})
        ;
    }
}
