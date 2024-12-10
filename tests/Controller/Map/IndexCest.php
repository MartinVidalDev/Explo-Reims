<?php

namespace App\Tests\Controller\Map;

use App\Factory\CategoryFactory;
use App\Factory\PlaceFactory;
use App\Tests\Support\ControllerTester;

class IndexCest
{
    public function _before(ControllerTester $I)
    {
    }

    /**
     * Test the presence of places markers on the map page.
     * It verifies that the markers are loaded and rendered as expected.
     *
     * @param ControllerTester $I the test actor object
     */
    public function verficationPlacesMarker(ControllerTester $I): void
    {
        $category = CategoryFactory::createOne();
        PlaceFactory::createMany(5, ['category' => $category]);

        $I->amOnPage('/map');
        $I->waitForElement('img.leaflet-marker-icon', 10);
    }
}
