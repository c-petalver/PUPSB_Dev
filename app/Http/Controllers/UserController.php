<?php
// app/Http/Controllers/UserController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use App\Models\Admin;
use App\Models\User;
use App\Mail\AdminAddedNotification;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use App\Services\EmailVerificationService;

class UserController extends Controller
{
    protected $emailVerificationService;

    public function __construct(EmailVerificationService $emailVerificationService)
    {
        $this->emailVerificationService = $emailVerificationService;
    }
    /**
     * Store a newly-created user/admin in the database.
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'middle_name' => 'nullable|string|max:255',
                'email' => 'required|email|unique:admin,email',
                'role_id' => 'required|exists:roles,role_id',
                'campus_id' => 'required|exists:campuses,campus_id',
            ], [
                'email.unique' => 'This email address is already registered in the system. Please use a different email address.',
                'email.required' => 'Email address is required.',
                'email.email' => 'Please enter a valid email address.',
            ]);

            // Additional email verification
            $emailVerification = $this->verifyEmailExists($request->email);
            if (!$emailVerification['valid']) {
                return redirect()->back()
                    ->withErrors(['email' => $emailVerification['message']])
                    ->withInput();
            }

            // Additional email existence validation
            $emailValidation = $this->verifyEmailExists($request->email);
            if (!$emailValidation['valid']) {
                return redirect()->back()
                    ->withErrors(['email' => $emailValidation['message']])
                    ->withInput();
            }

            // Generate a random 5-letter password
            $plainPassword = Str::random(5);

            $admin = \App\Models\Admin::create([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'middle_name' => $request->filled('middle_name') ? $request->middle_name : '',
                'email' => $request->email,
                'password' => Hash::make($plainPassword),
                'campus_id' => $request->campus_id,
            ]);

        // Assign role
        // Fix: Insert into user_roles, not rolesModel (rolesModel is for the roles table, not assignments)
        DB::table('user_roles')->insert([
            'admin_id' => $admin->admin_id,
            'role_id' => $request->role_id,
            'created_at' => now(),
        ]);

        // Send email with password and reset link
        try {
            // Use Password::broker()->sendResetLink() to generate a token and send the reset email

            // Manually generate a token for the admin guard
            // Use the legacy password_resets table if password_reset_tokens does not exist
            $token = Str::random(64);
            DB::table('password_resets')->updateOrInsert(
                ['email' => $admin->email],
                [
                    'email' => $admin->email,
                    'token' => Hash::make($token),
                    'created_at' => now(),
                ]
            );
            $resetUrl = url(route('password.reset', ['token' => $token, 'email' => $admin->email], false));

            Mail::send('emails.new_user_password', [
                'admin' => $admin,
                'plainPassword' => $plainPassword,
                'resetUrl' => $resetUrl,
            ], function($message) use ($admin) {
                $message->to($admin->email)
                    ->subject('Your Account Credentials');
            });
        } catch (\Exception $emailError) {
            // Log email error but don't fail the user creation
            Log::warning('Failed to send welcome email to new user: ' . $emailError->getMessage());
        }

        // Log the user creation
        \App\Models\CentralizedAuditLog::logEvent(
            'admin',
            'CREATE',
            null,
            $admin->toArray(),
            auth()->guard('admin')->id(),
            "New admin account created for {$admin->first_name} {$admin->last_name} ({$admin->email}) - Credentials sent via email"
        );

        return redirect()->back()->with('success', 'User created and credentials sent via email.');
        
        } catch (\Exception $e) {
            Log::error('Error creating user: ' . $e->getMessage());
            return redirect()->back()
                ->withErrors(['error' => 'Failed to create user: ' . $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Remove the specified user/admin from storage.
     */
    public function destroy($admin_id)
    {
        try {
            $admin = \App\Models\Admin::find($admin_id);
            if (!$admin) {
                return redirect()->route('admin.index')->with('error', 'User not found.');
            }

            // Check for foreign key constraints
            $blockers = [];
            
            // Check if admin created any programs
            $programsCount = DB::table('programs')->where('CreatedBy', $admin_id)->count();
            if ($programsCount > 0) {
                $blockers[] = "{$programsCount} programs";
            }
            
            // Check if admin created any upload files
            $uploadFilesCount = DB::table('upload_file_new')->where('CreatedBy', $admin_id)->count();
            if ($uploadFilesCount > 0) {
                $blockers[] = "{$uploadFilesCount} upload files";
            }
            
            // Check if admin created any templates
            $templatesCount = DB::table('template')->where('CreatedBy', $admin_id)->count();
            if ($templatesCount > 0) {
                $blockers[] = "{$templatesCount} templates";
            }
            
            // Check for other potential foreign key references
            $auditLogsCount = DB::table('centralized_audit_log')->where('changed_by', $admin_id)->count();
            if ($auditLogsCount > 0) {
                $blockers[] = "{$auditLogsCount} audit log entries";
            }

            if (!empty($blockers)) {
                $blockerText = implode(', ', $blockers);
                return redirect()->route('admin.index')->with('error', 
                    "Cannot delete user '{$admin->first_name} {$admin->last_name}': " .
                    "This user has created or is referenced by: {$blockerText}. " .
                    "Please reassign or update these records before deleting the user, or contact your system administrator."
                );
            }

            // Capture old values for audit
            $oldValues = $admin->toArray();
            
            // Remove role assignments first
            DB::table('user_roles')->where('admin_id', $admin_id)->delete();
            
            // Delete the admin
            $admin->delete();

            // Log to centralized_audit_log
            \App\Models\CentralizedAuditLog::logEvent(
                'admin',
                'DELETE',
                $oldValues,
                null,
                auth()->guard('admin')->id(),
                "Admin account permanently deleted: {$admin->first_name} {$admin->last_name} ({$admin->email}) - All access revoked"
            );

            return redirect()->route('admin.index')->with('success', 'User deleted successfully.');
            
        } catch (\Illuminate\Database\QueryException $e) {
            // Handle any remaining foreign key constraint violations
            if ($e->getCode() == 23000) {
                Log::error('User deletion foreign key error: ' . $e->getMessage());
                return redirect()->route('admin.index')->with('error', 
                    'Cannot delete user: They have created records that are still being used in the system. ' .
                    'Please contact your system administrator for assistance with data migration.'
                );
            }
            
            // Log unexpected errors for debugging
            Log::error('User deletion error: ' . $e->getMessage());
            return redirect()->route('admin.index')->with('error', 
                'An unexpected error occurred while deleting the user. Please try again or contact support.'
            );
        }
    }

    /**
     * Migrate user-created data to another admin before deletion
     */
    public function migrateUserData(Request $request, $fromAdminId)
    {
        $request->validate([
            'to_admin_id' => 'required|exists:admin,admin_id|different:from_admin_id'
        ]);
        
        $toAdminId = $request->to_admin_id;
        
        try {
            DB::beginTransaction();
            
            $fromAdmin = \App\Models\Admin::find($fromAdminId);
            $toAdmin = \App\Models\Admin::find($toAdminId);
            
            if (!$fromAdmin || !$toAdmin) {
                throw new \Exception('One or both admin users not found.');
            }
            
            // Migrate programs
            $programsCount = DB::table('programs')
                ->where('CreatedBy', $fromAdminId)
                ->update([
                    'CreatedBy' => $toAdminId,
                    'UpdatedBy' => $toAdminId,
                    'UpdatedOn' => now()
                ]);
                
            // Migrate upload files
            $uploadFilesCount = DB::table('upload_file_new')
                ->where('CreatedBy', $fromAdminId)
                ->update(['CreatedBy' => $toAdminId]);
                
            // Migrate templates
            $templatesCount = DB::table('template')
                ->where('CreatedBy', $fromAdminId)
                ->update([
                    'CreatedBy' => $toAdminId,
                    'UpdatedBy' => $toAdminId,
                    'UpdatedOn' => now()
                ]);
            
            DB::commit();
            
            $totalMigrated = $programsCount + $uploadFilesCount + $templatesCount;
            
            return redirect()->route('admin.index')
                ->with('success', "Successfully migrated {$totalMigrated} records from '{$fromAdmin->first_name} {$fromAdmin->last_name}' to '{$toAdmin->first_name} {$toAdmin->last_name}': " .
                       "{$programsCount} programs, {$uploadFilesCount} upload files, {$templatesCount} templates. " .
                       "You can now safely delete the user.");
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('User data migration error: ' . $e->getMessage());
            return redirect()->route('admin.index')
                ->with('error', 'Failed to migrate user data. Please try again or contact support.');
        }
    }

    /**
     * Update the specified user/admin in storage.
     */
    public function update(Request $request, $admin_id)
    {
        $user = \App\Models\Admin::findOrFail($admin_id);

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            // Fix: Use the correct table name for unique validation
            'email' => 'required|email|max:255|unique:admin,email,' . $admin_id . ',admin_id',
            'campus_id' => 'required|exists:campuses,campus_id',
        ], [
            'email.unique' => 'This email address is already registered in the system. Please use a different email address.',
            'email.required' => 'Email address is required.',
            'email.email' => 'Please enter a valid email address.',
        ]);

        // Additional email verification if email changed
        if ($user->email !== $validated['email']) {
            $emailVerification = $this->verifyEmailExists($validated['email']);
            if (!$emailVerification['valid']) {
                return redirect()->back()
                    ->withErrors(['email' => $emailVerification['message']])
                    ->withInput();
            }
        }

        // Additional email existence validation (only if email changed)
        if ($user->email !== $request->email) {
            $emailValidation = $this->verifyEmailExists($request->email);
            if (!$emailValidation['valid']) {
                return redirect()->back()
                    ->withErrors(['email' => $emailValidation['message']])
                    ->withInput();
            }
        }

        $oldValues = $user->toArray(); // Capture old values for audit

        $user->first_name = $validated['first_name'];
        $user->last_name = $validated['last_name'];
        $user->middle_name = $request->filled('middle_name') ? $validated['middle_name'] : '';
        $user->email = $validated['email'];
        $user->campus_id = $validated['campus_id'];
        $user->save();

        // Audit log for Edit
        \App\Models\CentralizedAuditLog::logEvent(
            'users',
            'UPDATE',
            $oldValues,
            $user->toArray(),
            auth()->guard('admin')->id(),
            "Admin profile updated: {$user->first_name} {$user->last_name} ({$user->email}) - Personal information and campus assignment modified"
        );

        return redirect()->back()->with('success', 'User updated successfully!');
    }

    /**
     * Check if email already exists in the system and verify email validity
     */
    public function checkEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'admin_id' => 'nullable|integer' // For edit mode
        ]);

        $email = $request->email;
        $adminId = $request->admin_id;

        // First check if email exists in our database
        $query = \App\Models\Admin::where('email', $email);
        
        if ($adminId) {
            $query->where('admin_id', '!=', $adminId);
        }
        
        $existsInDatabase = $query->exists();

        if ($existsInDatabase) {
            return response()->json([
                'exists' => true,
                'valid' => false,
                'message' => 'This email is already registered in the system.'
            ]);
        }

        // Verify if the email address is valid and exists
        $emailValidation = $this->verifyEmailExists($email);

        return response()->json([
            'exists' => false,
            'valid' => $emailValidation['valid'],
            'message' => $emailValidation['message']
        ]);
    }

    /**
     * Verify if an email address actually exists
     */
    private function verifyEmailExists($email)
    {
        return $this->emailVerificationService->verifyEmail($email);
    }

    /**
     * Check if domain exists
     */
    private function domainExists($domain)
    {
        return checkdnsrr($domain, 'A') || checkdnsrr($domain, 'AAAA') || checkdnsrr($domain, 'MX');
    }

    /**
     * Check if domain has MX records (mail servers)
     */
    private function hasMXRecord($domain)
    {
        return checkdnsrr($domain, 'MX');
    }

    /**
     * Check if email is from a disposable email service
     */
    private function isDisposableEmail($domain)
    {
        $disposableDomains = [
            '10minutemail.com', '10minutemail.net', '20minutemail.com', '2prong.com',
            '33mail.com', '3d-game.com', '4warding.com', '4warding.net',
            '7tags.com', '9ox.net', 'a-bc.net', 'amilegit.com',
            'anonbox.net', 'anonymbox.com', 'antichef.com', 'antichef.net',
            'armyspy.com', 'big1.de', 'bigstring.com', 'binkmail.com',
            'bobmail.info', 'bodhi.lawlita.com', 'boun.cr', 'bouncr.com',
            'breakthru.com', 'brefmail.com', 'brennendesreich.de', 'broadbandninja.com',
            'bspamfree.org', 'buff.ly', 'bugmenot.com', 'bumpymail.com',
            'burnthespam.info', 'burstmail.info', 'buyusedlibrarybooks.org', 'byom.de',
            'c2.hu', 'card.zp.ua', 'casualdx.com', 'cek.pm',
            'centermail.com', 'centermail.net', 'chammy.info', 'childsavetrust.org',
            'chogmail.com', 'choicemail1.com', 'cool.fr.nf', 'correo.blogos.net',
            'cosmorph.com', 'courriel.fr.nf', 'courrieltemporaire.com', 'crapmail.org',
            'cust.in', 'dacoolest.com', 'dandikmail.com', 'dayrep.com',
            'dcemail.com', 'deadaddress.com', 'deadfake.cf', 'deadfake.ga',
            'deadfake.ml', 'deadfake.tk', 'despam.it', 'despammed.com',
            'devnullmail.com', 'dfgh.net', 'digitalsanctuary.com', 'disposableaddress.com',
            'disposableemailaddresses.com', 'disposableinbox.com', 'dispose.it', 'disposeamail.com',
            'disposemail.com', 'dispostable.com', 'dm.w3internet.co.uk', 'dodgeit.com',
            'dodgit.com', 'dontreg.com', 'dontsendmespam.de', 'drdrb.net',
            'dump-email.info', 'dumpmail.de', 'dumpyemail.com', 'e4ward.com',
            'email60.com', 'emaildienst.de', 'emailgo.de', 'emailias.com',
            'emailinfive.com', 'emailmiser.com', 'emailsensei.com', 'emailtemporanea.com',
            'emailtemporanea.net', 'emailtemporar.ro', 'emailtemporario.com.br', 'emailthe.net',
            'emailtmp.com', 'emailto.de', 'emailwarden.com', 'emailx.at.hm',
            'emailxfer.com', 'emeil.in', 'emeil.ir', 'emz.net',
            'enterto.com', 'ephemail.net', 'etranquil.com', 'etranquil.net',
            'etranquil.org', 'evopo.com', 'explodemail.com', 'express.net.ua',
            'eyepaste.com', 'fakeinbox.com', 'fakeinformation.com', 'fakemail.fr',
            'fakemailz.com', 'fammix.com', 'fansworldwide.de', 'fantasymail.de',
            'fastacura.com', 'fastchevy.com', 'fastchrysler.com', 'fastkawasaki.com',
            'fastmazda.com', 'fastmitsubishi.com', 'fastnissan.com', 'fastsubaru.com',
            'fastsuzuki.com', 'fasttoyota.com', 'fastyamaha.com', 'filzmail.com',
            'fizmail.com', 'fleckens.hu', 'flyspam.com', 'footard.com',
            'forgetmail.com', 'fornow.eu', 'freemeil.ga', 'freemeil.gq',
            'freemeil.ml', 'freundin.ru', 'garliclife.com', 'gawab.com',
            'get-mail.cf', 'get-mail.ga', 'get-mail.ml', 'get-mail.tk',
            'getairmail.com', 'getmails.eu', 'getnada.com', 'getonemail.com',
            'getonemail.net', 'ghosttexter.de', 'girlsundertheinfluence.com', 'gishpuppy.com',
            'gmail.de', 'gmal.com', 'gmial.com', 'gowikibooks.com',
            'gowikicampus.com', 'gowikifilms.com', 'gowikigames.com', 'gowikimusic.com',
            'gowikinetwork.com', 'gowikitravel.com', 'gowikitv.com', 'great-host.in',
            'greensloth.com', 'grr.la', 'guerrillamail.biz', 'guerrillamail.com',
            'guerrillamail.de', 'guerrillamail.info', 'guerrillamail.net', 'guerrillamail.org',
            'guerrillamailblock.com', 'gustr.com', 'harakirimail.com', 'hat-geld.de',
            'hatespam.org', 'herp.in', 'hidemail.de', 'hidzz.com',
            'hmamail.com', 'hochsitze.com', 'hopemail.biz', 'ieatspam.eu',
            'ieatspam.info', 'ieh-mail.de', 'ikbenspamvrij.nl', 'imails.info',
            'inboxalias.com', 'inboxclean.com', 'inboxclean.org', 'inboxed.im',
            'inboxed.pw', 'inboxstore.me', 'incognitomail.com', 'incognitomail.net',
            'incognitomail.org', 'inbox.si', 'insorg-mail.info', 'instant-mail.de',
            'ip6.li', 'irish2me.com', 'iwi.net', 'jetable.com',
            'jetable.fr.nf', 'jetable.net', 'jetable.org', 'jnxjn.com',
            'jourrapide.com', 'junk1e.com', 'kasmail.com', 'kaspop.com',
            'keepmymail.com', 'killmail.com', 'killmail.net', 'klassmaster.com',
            'klzlk.com', 'koszmail.pl', 'kurzepost.de', 'l33r.eu',
            'lackmail.net', 'lags.us', 'laoeq.com', 'lawlita.com',
            'letthemeatspam.com', 'lhsdv.com', 'lifebyfood.com', 'link2mail.net',
            'litedrop.com', 'liveqnow.com', 'lnfm.org', 'loadby.us',
            'login-email.cf', 'login-email.ga', 'login-email.ml', 'login-email.tk',
            'lol.ovpn.to', 'lolfreak.net', 'lookugly.com', 'lopl.co.cc',
            'lortemail.dk', 'lovemeleaveme.com', 'lr78.com', 'lroid.com',
            'lukop.dk', 'm21.cc', 'maboard.com', 'mail-filter.com',
            'mail-temporaire.fr', 'mail.by', 'mail.mezimages.net', 'mail.zp.ua',
            'mail1a.de', 'mail21.cc', 'mail2rss.org', 'mail333.com',
            'mail4trash.com', 'mailbidon.com', 'mailbiz.biz', 'mailblocks.com',
            'mailcatch.com', 'maildrop.cc', 'maildrop.cf', 'maildrop.ga',
            'maildrop.gq', 'maildrop.ml', 'maile.de', 'mailexpire.com',
            'mailfa.tk', 'mailforspam.com', 'mailfreeonline.com', 'mailguard.me',
            'mailin8r.com', 'mailinatorcom', 'mailinator.com', 'mailinator.net',
            'mailinator.org', 'mailinator2.com', 'mailincubator.com', 'mailismagic.com',
            'mailme.lv', 'mailme24.com', 'mailmetrash.com', 'mailmoat.com',
            'mailnator.com', 'mailnesia.com', 'mailnull.com', 'mailorg.com',
            'mailpick.biz', 'mailrock.biz', 'mailscrap.com', 'mailshell.com',
            'mailsiphon.com', 'mailtemp.info', 'mailtmp.com', 'mailtothis.com',
            'mailtrash.net', 'mailtv.net', 'mailtv.tv', 'mailzilla.com',
            'mailzilla.org', 'makemetheking.com', 'manybrain.com', 'mbx.cc',
            'mciek.com', 'mega.zik.dj', 'meinspamschutz.de', 'meltmail.com',
            'messagebeamer.de', 'mezimages.net', 'mierdamail.com', 'migmail.pl',
            'mintemail.com', 'mjukglass.nu', 'mobi.web.id', 'mobileninja.co.uk',
            'moburl.com', 'mohmal.com', 'moncourrier.fr.nf', 'monemail.fr.nf',
            'monmail.fr.nf', 'monumentmail.com', 'mt2009.com', 'mt2014.com',
            'mycard.net.ua', 'mycleaninbox.net', 'myemailboxy.com', 'mymail-in.net',
            'mymailoasis.com', 'mynetstore.de', 'myspaceinc.com', 'myspaceinc.net',
            'myspaceinc.org', 'myspacepimpedup.com', 'myspamless.com', 'mytrashmail.com',
            'nabuma.com', 'neomailbox.com', 'nepwk.com', 'nervmich.net',
            'nervtmich.net', 'netmails.com', 'netmails.net', 'netzidiot.de',
            'neverbox.com', 'no-spam.ws', 'noblepioneer.com', 'nobugmail.com',
            'noclickemail.com', 'nogmailspam.info', 'nomail.xl.cx', 'nomail2me.com',
            'nomorespamemails.com', 'nonspam.eu', 'nonspammer.de', 'noref.in',
            'nospam.ze.tc', 'nospam4.us', 'nospamfor.us', 'nospammail.net',
            'notmailinator.com', 'nowmymail.com', 'nurfuerspam.de', 'nus.edu.sg',
            'nwldx.com', 'objectmail.com', 'obobbo.com', 'odnorazovka.ru',
            'one-time.email', 'oneoffemail.com', 'onewaymail.com', 'onlatedotcom.info',
            'online.ms', 'oopi.org', 'opayq.com', 'ordinaryamerican.net',
            'otherinbox.com', 'ovpn.to', 'owlpic.com', 'pancakemail.com',
            'paplease.com', 'partybirth.com', 'pcusers.otherinbox.com', 'pjkly.com',
            'plexolan.de', 'pooae.com', 'pookmail.com', 'privacy.net',
            'proxymail.eu', 'prtnx.com', 'punkass.com', 'putthisinyourspamdatabase.com',
            'pwrby.com', 'q314.net', 'qisdo.com', 'qisoa.com',
            'qoika.com', 'qs314.net', 'quickinbox.com', 'rcpt.at',
            'reallymymail.com', 'realtyalerts.ca', 'receiveee.com', 'recode.me',
            'recursor.net', 'recyclebin.jp', 'redfeathercrow.com', 'rmqkr.net',
            'royal.net', 'rppkn.com', 'rtrtr.com', 's0ny.net',
            'safe-mail.net', 'safersignup.de', 'safetymail.info', 'safetypost.de',
            'sandelf.de', 'selfdestructingmail.com', 'sendspamhere.de', 'sharklasers.com',
            'shieldemail.com', 'shiftmail.com', 'shitmail.me', 'shitware.nl',
            'shmeriously.com', 'shortmail.net', 'sibmail.com', 'sinnlos-mail.de',
            'siteposter.net', 'skeefmail.com', 'slaskpost.se', 'smashmail.de',
            'smellfear.com', 'snakemail.com', 'sneakemail.com', 'snkmail.com',
            'sofimail.com', 'sofort-mail.de', 'softpls.asia', 'sogetthis.com',
            'soodonims.com', 'spam.la', 'spam.su', 'spam4.me',
            'spamavert.com', 'spambob.com', 'spambob.net', 'spambob.org',
            'spambog.com', 'spambog.de', 'spambog.net', 'spambog.ru',
            'spambox.info', 'spambox.irishspringtours.com', 'spambox.us', 'spamcannon.com',
            'spamcannon.net', 'spamcero.com', 'spamcon.org', 'spamcorptastic.com',
            'spamcowboy.com', 'spamcowboy.net', 'spamcowboy.org', 'spamday.com',
            'spamex.com', 'spamfree24.com', 'spamfree24.de', 'spamfree24.eu',
            'spamfree24.info', 'spamfree24.net', 'spamfree24.org', 'spamgoes.com',
            'spamgourmet.com', 'spamgourmet.net', 'spamgourmet.org', 'spamherelots.com',
            'spamhereplease.com', 'spamhippo.com', 'spamhole.com', 'spamify.com',
            'spaminator.de', 'spamkill.info', 'spaml.com', 'spaml.de',
            'spammotel.com', 'spamobox.com', 'spamoff.de', 'spamspot.com',
            'spamthis.co.uk', 'spamthisplease.com', 'spamtrail.com', 'spamtroll.net',
            'speed.1s.fr', 'squizzy.de', 'supergreatmail.com', 'supermailer.jp',
            'superrito.com', 'superstachel.de', 'suremail.info', 'tempalias.com',
            'tempe-mail.com', 'tempemail.biz', 'tempemail.com', 'tempinbox.co.uk',
            'tempinbox.com', 'tempmail.eu', 'tempmail.it', 'tempmail2.com',
            'tempmaildemo.com', 'tempmailer.com', 'tempmailer.de', 'tempomail.fr',
            'temporarily.de', 'temporarioemail.com.br', 'temporaryemail.net', 'temporaryforwarding.com',
            'temporaryinbox.com', 'temporarymailaddress.com', 'tempsky.com', 'tempthe.net',
            'tempymail.com', 'thanksnospam.info', 'thankyou2010.com', 'thecloudindex.com',
            'thisisnotmyrealemail.com', 'throam.com', 'throwawayemailaddresses.com', 'tilien.com',
            'tittbit.in', 'tizi.com', 'tmailinator.com', 'toomail.biz',
            'topranklist.de', 'tradermail.info', 'trash-amil.com', 'trash-mail.at',
            'trash-mail.com', 'trash-mail.de', 'trash2009.com', 'trashdevil.com',
            'trashemail.de', 'trashmail.at', 'trashmail.com', 'trashmail.de',
            'trashmail.me', 'trashmail.net', 'trashmail.org', 'trashmail.ws',
            'trashmailer.com', 'trashymail.com', 'trashymail.net', 'trialmail.de',
            'trillianpro.com', 'tryalert.com', 'turual.com', 'twinmail.de',
            'tyldd.com', 'uggsrock.com', 'umail.net', 'upliftnow.com',
            'uplipht.com', 'uroid.com', 'us.af', 'venompen.com',
            'veryrealemail.com', 'viditag.com', 'viewcastmedia.com', 'viewcastmedia.net',
            'viewcastmedia.org', 'vomoto.com', 'vorga.com', 'vubby.com',
            'wasteland.rfc822.org', 'webemail.me', 'webm4il.info', 'weg-werf-email.de',
            'wegwerf-emails.de', 'wegwerfadresse.de', 'wegwerfemail.com', 'wegwerfemail.de',
            'wegwerfmail.de', 'wegwerfmail.net', 'wegwerfmail.org', 'wh4f.org',
            'whatpassthistest.com', 'whyspam.me', 'willhackforfood.biz', 'willselldrugs.com',
            'wuzup.net', 'wuzupmail.net', 'wwwnew.eu', 'x.ip6.li',
            'xents.com', 'xmaily.com', 'xoxy.net', 'yapped.net',
            'yeah.net', 'yep.it', 'yogamaven.com', 'yopmail.com',
            'yopmail.fr', 'yopmail.net', 'yourdomain.com', 'ypmail.webredirect.org',
            'yuurok.com', 'z1p.biz', 'za.com', 'zehnminutenmail.de',
            'zetmail.com', 'zippymail.info', 'zoaxe.com', 'zoemail.org',
            'zomg.info'
        ];
        
        return in_array(strtolower($domain), $disposableDomains);
    }

    /**
     * Show the form for creating a new user/admin.
     */
    public function create()
    {
        $roles = \App\Models\rolesModel::all();
        $campuses = \App\Models\Campus::all();
        return view('users.create', compact('roles', 'campuses'));
    }
}
