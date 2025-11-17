<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;
use Illuminate\Foundation\Testing\DatabaseMigrations;

class LoginTest extends DuskTestCase
{
    public function testLoginPageLoadsCorrectly()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login') // Adjust route if needed
                    ->screenshot('login')
                    ->assertSee('PUP Statistics Bulletin Admin (beta)')
                    ->assertVisible('img.logo')
                    ->assertVisible('#email')        // Use CSS ID selector
                    ->assertVisible('#password')     // Use CSS ID selector
                    ->assertVisible('button[type="submit"]');
        });
    }

    public function testLoginWithInvalidCredentialsShowsErrorModal()
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/login')
                    ->type('#email', 'invalid@example.com')     // Use CSS ID selector
                    ->type('#password', 'wrongpassword')        // Use CSS ID selector
                    ->press('Sign in')
                    ->pause(1000)
                    ->assertVisible('#errorModal')
                    ->screenshot('login2')
                    ->assertSee('Error');
        });
    }

}
