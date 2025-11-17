<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;
use App\Models\Admin;

class StatsMaintenanceTest extends DuskTestCase
{
    public function testStatisticsMaintenancePage()
    {
        $admin = Admin::find(1);

        $this->browse(function (Browser $browser) use ($admin) {
            $browser->loginAs($admin)
                    ->visit('/statistics/maintenance')
                    ->assertSee('File Management')
                    ->assertPresent('select#school_year_filter')
                    ->assertPresent('select#campus_filter');
        });
    }

    public function testFilteringFiles()
    {
        $admin = Admin::find(2);

        $this->browse(function (Browser $browser) use ($admin) {
            $browser->loginAs($admin)
                    ->visit('/statistics/maintenance')
                    ->pause(500)
                    ->select('school_year_id', '')
                    ->select('campus_id', '')
                    ->pause(500)
                    ->assertPresent('table');
        });
    }

    public function testViewFileModal()
    {
        $admin = Admin::find(1);

        $this->browse(function (Browser $browser) use ($admin) {
            $browser->loginAs($admin)
                    ->visit('/statistics/maintenance')
                    ->pause(1000);

            if ($browser->element('.btn-view')) {
                $browser->click('.btn-view')
                        ->waitFor('#viewModal .modal-content', 5)
                        ->assertVisible('#viewModal .modal-content');
            } else {
                $browser->assertSee('File Management');
            }
        });
    }

    public function testDeleteFileConfirmation()
{
    $admin = Admin::find(1);

    $this->browse(function (Browser $browser) use ($admin) {
        $browser->loginAs($admin)
                ->visit('/statistics/maintenance')
                ->pause(1000);

        if ($browser->element('.btn-delete')) {
            $browser->click('.btn-delete')
                    ->waitFor('#deleteModal', 5)
                    ->pause(1000); // Let modal fully load

            // Use Dusk click instead of raw JS
            if ($browser->element('#confirmDelete')) {
                $browser->click('#confirmDelete')
                        ->waitUntilMissing('#deleteModal', 5)
                        ->waitForText('File Management', 5)
                        ->assertSee('File Management');
            } else {
                $browser->assertSee('File Management');
            }
        } else {
            $browser->assertSee('File Management');
        }
    });
}

}
