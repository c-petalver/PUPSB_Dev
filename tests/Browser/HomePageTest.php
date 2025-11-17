<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class HomePageTest extends DuskTestCase
{
    public function testHomePageLoadsCorrectly()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/home')
                ->screenshot('homepage-view')
                ->assertSee('PUP OpenStatistic Data')
                ->assertSee('Demographic and Statistics')
                ->assertSee('Student')
                ->assertSee('Enrollment')
                ->assertSee('Graduates')
                ->assertSee('Keep in Touch')
                ->assertSee('Phone:')
                ->assertSee('CodeJira@pup.edu.ph')
                ->assertPathIs('/home');
        });
    }
}
