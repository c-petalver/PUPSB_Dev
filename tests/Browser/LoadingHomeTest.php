<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class LoadingHomeTest extends DuskTestCase
{
    /**
     * A Dusk test to check the loading page.
     */
    public function testLoadingHomeDisplaysCorrectly()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/loading-home') // or route name if you have one
                    ->assertSee('PUP Open Statistical Bulletin')
                    ->assertSee('Redirecting you to the Website...')
                    ->screenshot('loading-home'); // Optional: captures screenshot
        });
    }
}
