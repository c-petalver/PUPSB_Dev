<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class SchoolYearTest extends DuskTestCase
{
    public function testSchoolYearCRUD()
    {
        $this->browse(function (Browser $browser) {
            // === LOGIN ===
            $browser->visit('/login')
                ->type('email', 'superadmin@example.com')
                ->type('password', 'superadmin123')
                ->press('Sign in')
                ->assertPathIs('/admin');

            // === OPEN SCHOOL YEAR MANAGEMENT ===
            $browser->visit('/management/school-years')
                ->assertSee('School Year Management')
                ->screenshot('1-school-year-landing');

            // === ADD SCHOOL YEAR ===
            $browser->script("document.querySelector('button[data-bs-target=\"#addModal\"]').click();");
            $browser->pause(1000)
                ->waitFor('#addModal.show', 10)
                ->type('#addModal input[name="school_year"]', '2025-2026')
                ->press('#addModal button[type="submit"]')
                ->pause(2000)
                ->refresh()
                ->assertSee('2025-2026')
                ->screenshot('2-added-school-year');

            // === EDIT SCHOOL YEAR ===
            $browser->script("document.querySelector('button.edit-btn').click();");
            $browser->pause(1000)
                ->waitFor('#editModal.show', 10)
                ->clear('#editModal input[name="school_year"]') // Clear input first
                ->type('#editModal input[name="school_year"]', '2026-2027')
                ->press('#editModal button[type="submit"]')
                ->pause(2000)
                ->screenshot('3a-before-waiting-for-2026-2027')
                ->refresh()
                ->pause(1000)
                ->screenshot('3b-after-edit-form-submit')
                ->assertSee('2026-2027')
                ->screenshot('3-edited-school-year');

            // === DELETE SCHOOL YEAR ===
            $browser->script("document.querySelector('button.btn-danger').click();");
            $browser->pause(1000)
                ->waitFor('#deleteModal.show', 10)
                ->press('#deleteModal button[type="submit"]')
                ->pause(1500)
                ->refresh()
                ->assertDontSee('2026-2027')
                ->screenshot('4-deleted-school-year');
        });
    }
}
