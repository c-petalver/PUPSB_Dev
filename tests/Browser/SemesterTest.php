<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class SemesterTest extends DuskTestCase
{
    public function testSemesterManagementFlow()
    {
        $this->browse(function (Browser $browser) {
            $uniqueName = 'Dusk Semester ' . now()->timestamp;
            $editedName = $uniqueName . ' Edited';

            // LOGIN
            $browser->visit('/login')
                ->type('email', 'superadmin@example.com')
                ->type('password', 'superadmin123')
                ->press('Sign in')
                ->pause(2000)
                ->assertPathIsNot('/login')
                ->screenshot('1-logged-in')

                // GO TO SEMESTER PAGE
                ->visit('/management/semesters')
                ->waitForText('Semester Management', 20)
                ->assertSee('Semester Management')
                ->pause(1000)
                ->screenshot('2-semester-page');

            // ADD SEMESTER
            $browser->script("document.querySelector('[data-bs-target=\"#addModal\"]').click();");
            $browser->waitFor('#addModal.show', 20)
                ->pause(500)
                ->type('#addModal input[name="semester_type"]', $uniqueName)
                ->press('#addModal button[type="submit"]')
                ->pause(2000)
                ->refresh()
                ->waitForText($uniqueName, 20)
                ->assertSee($uniqueName)
                ->screenshot('3-semester-added');

            // EDIT SEMESTER
            $browser->script("document.querySelector('button[data-name=\"{$uniqueName}\"]').click();");
            $browser->pause(1000)
                ->waitFor('#editModal.show', 20)
                ->pause(500)
                ->type('#editModal input[name="semester_type"]', $editedName)
                ->press('#editModal button[type="submit"]')
                ->pause(2000)
                ->refresh()
                ->waitForText($editedName, 10)
                ->assertSee($editedName)
                ->screenshot('4-semester-edited');

            // DELETE SEMESTER
            $browser->click('button[data-name="' . $editedName . '"][data-bs-target="#deleteModal"]');
            $browser->waitFor('#deleteModal.show', 20)
                ->press('#deleteModal button[type="submit"]')
                ->pause(1500)
                ->refresh()
                ->assertDontSee($editedName)
                ->screenshot('5-semester-deleted');
        });
    }
}
