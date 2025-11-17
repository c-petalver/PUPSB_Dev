<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class HomepageLayoutTest extends DuskTestCase
{
    public function test_it_displays_main_homepage_elements()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/home')
                ->screenshot('homepage-before-assertions')
                ->assertSee('Polytechnic University of the Philippines')
                ->assertSee('Statistical Bulletin')
                ->assertPresent('img[alt="PUP Logo"]')
                ->assertSeeLink('Home')
                ->assertSee('Services')
                ->assertSee('Keep in Touch')
                ->assertSee('CodeJira@pup.edu.ph');
        });
    }
}
