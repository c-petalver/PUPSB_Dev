<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class CampusesTest extends DuskTestCase
{
    public function testCampusManagementFlow()
    {
        $this->browse(function (Browser $browser) {
            $uniqueName = 'Dusk Campus ' . now()->timestamp;
            $editedName = $uniqueName . ' Edited';

            // LOGIN
            $browser->visit('/login')
                ->type('email', 'superadmin@example.com')
                ->type('password', 'superadmin123')
                ->press('Sign in')
                ->pause(2000)
                ->assertPathIsNot('/login')
                ->screenshot('1-logged-in')

                // GO TO CAMPUSES PAGE
                ->visit('/campuses')
                ->waitForText('Campus Management', 10)
                ->assertSee('Campus Management')
                ->pause(1000)
                ->screenshot('2-campus-page')

                // ADD CAMPUS
                ->click('button[data-bs-target="#addCampusModal"]')
                ->waitFor('#addCampusModal.show', 10)
                ->pause(500)
                ->type('#addCampusModal input[name="campus_name"]', $uniqueName)
                ->press('#addCampusModal button[type="submit"]')
                ->pause(2000)
                ->refresh()
                ->waitForText($uniqueName, 10)
                ->assertSee($uniqueName)
                ->screenshot('3-campus-added');

            // EDIT CAMPUS
            $browser->script("document.querySelector('button[data-campus-name=\"{$uniqueName}\"]').click();");
            $browser->pause(1000)
                ->waitFor('#editCampusModal.show', 10)
                ->pause(500)
                ->type('#editCampusModal input[name="campus_name"]', $editedName)
                ->press('#editCampusModal button[type="submit"]')
                ->pause(2000)
                ->refresh()
                ->waitForText($editedName, 10)
                ->assertSee($editedName)
                ->screenshot('4-campus-edited');

            // DELETE CAMPUS
            $browser->click('button[dusk="delete-campus-' . $editedName . '"]')
                ->pause(1000)
                ->waitFor('#deleteCampusModal.show', 10)
                ->press('#deleteCampusModal button[type="submit"]')
                ->pause(1500)
                ->refresh()
                ->assertDontSee($editedName)
                ->screenshot('5-campus-deleted');
        });
    }
}
