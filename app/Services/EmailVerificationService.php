<?php

namespace App\Services;

use Egulias\EmailValidator\EmailValidator;
use Egulias\EmailValidator\Validation\RFCValidation;
use Egulias\EmailValidator\Validation\DNSCheckValidation;
use Egulias\EmailValidator\Validation\MultipleValidationWithAnd;
use SMTPValidateEmail\Validator as SMTPValidator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class EmailVerificationService
{
    private $validator;
    private $disposableDomains;

    public function __construct()
    {
        $this->validator = new EmailValidator();
        $this->loadDisposableDomains();
    }

    /**
     * Comprehensive email verification
     */
    public function verifyEmail($email)
    {
        try {
            // Check if email verification is enabled
            if (!config('email_verification.enabled', true)) {
                return $this->createResponse(true, 'Email verification is disabled.');
            }

            // Step 1: Basic format validation
            if (!$this->isValidFormat($email)) {
                return $this->createResponse(false, 'Invalid email format.');
            }

            // Step 2: Extract domain
            $domain = $this->extractDomain($email);
            if (!$domain) {
                return $this->createResponse(false, 'Invalid email domain.');
            }

            // Step 3: Check for disposable email domains
            if (config('email_verification.check_disposable', true) && $this->isDisposableEmail($domain)) {
                return $this->createResponse(false, 'Disposable email addresses are not allowed.');
            }

            // Step 4: DNS validation
            if (config('email_verification.dns_validation', true)) {
                $dnsResult = $this->validateDNS($email, $domain);
                if (!$dnsResult['valid']) {
                    return $dnsResult;
                }
            }

            // Step 5: SMTP validation (if enabled) - with graceful fallback
            if (config('email_verification.smtp_verification', true) && config('app.env') !== 'testing') {
                $smtpResult = $this->validateSMTP($email);
                
                // If SMTP validation gives a definitive result, use it
                if ($smtpResult['valid'] === false && strpos($smtpResult['message'], 'Unable to verify') === false) {
                    return $smtpResult; // Definitive rejection (email doesn't exist)
                }
                
                // If SMTP verification failed due to technical issues, continue with warning
                if (strpos($smtpResult['message'], 'Unable to verify') !== false) {
                    return $this->createResponse(true, 'Email format and domain are valid. Note: Full email verification could not be completed due to technical limitations.');
                }
            }

            return $this->createResponse(true, 'Email address has been verified and can receive emails.');

        } catch (\Exception $e) {
            Log::error('Email verification error: ' . $e->getMessage(), [
                'email' => $email,
                'trace' => $e->getTraceAsString()
            ]);

            return $this->createResponse(false, 'Unable to verify email address. Please check and try again.');
        }
    }

    /**
     * Validate email format using RFC standards
     */
    private function isValidFormat($email)
    {
        // Only validate RFC format, not DNS - we handle DNS separately
        return $this->validator->isValid($email, new RFCValidation());
    }

    /**
     * Extract domain from email
     */
    private function extractDomain($email)
    {
        $domain = substr(strrchr($email, "@"), 1);
        return !empty($domain) ? strtolower($domain) : false;
    }

    /**
     * DNS validation
     */
    private function validateDNS($email, $domain)
    {
        // Check if domain exists using DNS
        if (!$this->domainExists($domain)) {
            return $this->createResponse(false, 'The email domain does not exist.');
        }

        // Check MX records if enabled
        if (config('email_verification.mx_validation', true) && !$this->hasMXRecord($domain)) {
            return $this->createResponse(false, 'The email domain does not accept emails (no mail servers configured).');
        }

        return $this->createResponse(true, 'DNS validation passed.');
    }

    /**
     * SMTP validation with caching
     */
    private function validateSMTP($email)
    {
        // Cache SMTP validation results to improve performance
        $cacheKey = 'smtp_validation_' . md5($email);
        $cacheDuration = config('email_verification.cache_duration', 3600);
        
        return Cache::remember($cacheKey, $cacheDuration, function () use ($email) {
            return $this->performSMTPValidation($email);
        });
    }

    /**
     * Perform actual SMTP validation
     */
    private function performSMTPValidation($email)
    {
        try {
            $smtp = new SMTPValidator($email, $this->getFromEmail());
            
            // Configure SMTP validator using config values
            $smtp->setTimeout(config('email_verification.timeout', 10));
            $smtp->setConnectTimeout(config('email_verification.connection_timeout', 5));
            
            // Validate the email
            $results = $smtp->validate();

            if (isset($results[$email])) {
                $result = $results[$email];
                
                if ($result === true) {
                    return $this->createResponse(true, 'Email address verified via SMTP.');
                } elseif ($result === false) {
                    return $this->createResponse(false, 'This email address does not exist or cannot receive emails.');
                } else {
                    // Handle specific error messages
                    $errorMessage = is_string($result) ? $result : 'SMTP verification failed.';
                    Log::warning('SMTP validation failed', ['email' => $email, 'error' => $errorMessage]);
                    
                    // If SMTP fails, fall back to DNS validation
                    return $this->createResponse(false, 'Email verification failed: ' . $errorMessage);
                }
            }

            return $this->createResponse(false, 'Unable to verify email address via SMTP.');

        } catch (\Exception $e) {
            Log::warning('SMTP verification exception', [
                'email' => $email,
                'error' => $e->getMessage()
            ]);

            // Don't fall back - if SMTP verification fails, consider the email unverified
            return $this->createResponse(false, 'Unable to verify if this specific email address exists. The domain is valid but the email cannot be confirmed.');
        }
    }

    /**
     * Check if domain exists using DNS
     */
    private function domainExists($domain)
    {
        return checkdnsrr($domain, 'A') || checkdnsrr($domain, 'AAAA') || checkdnsrr($domain, 'MX');
    }

    /**
     * Check if domain has MX records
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
        return in_array(strtolower($domain), $this->disposableDomains);
    }

    /**
     * Get the "from" email for SMTP validation
     */
    private function getFromEmail()
    {
        // Use configured email or generate one
        $configuredEmail = config('email_verification.from_email');
        if ($configuredEmail) {
            return $configuredEmail;
        }

        $host = request()->getHost() ?? 'localhost';
        return 'noreply@' . $host;
    }

    /**
     * Create standardized response
     */
    private function createResponse($valid, $message)
    {
        return [
            'valid' => $valid,
            'message' => $message
        ];
    }

    /**
     * Load disposable email domains list
     */
    private function loadDisposableDomains()
    {
        $this->disposableDomains = [
            '10minutemail.com', '10minutemail.net', '20minutemail.com', '2prong.com',
            '33mail.com', '3d-game.com', '4warding.com', '4warding.net',
            '7tags.com', '9ox.net', 'a-bc.net', 'amilegit.com',
            'anonbox.net', 'anonymouz.com', 'antichef.com', 'antichef.net',
            'antispam.de', 'beefmilk.com', 'binkmail.com', 'bio-muesli.net',
            'bobmail.info', 'bodhi.lawlita.com', 'bofthew.com', 'brefmail.com',
            'broadbandninja.com', 'bumpymail.com', 'centermail.com', 'centermail.net',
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
            'fightback.dementia.org.uk', 'fleckens.hu', 'fr33mail.info', 'freundin.ru',
            'fudgerub.com', 'fux0ringduh.com', 'garliclife.com', 'gelitik.in',
            'get2mail.fr', 'getairmail.com', 'getmails.eu', 'gishpuppy.com',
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
            'smellfear.com', 'snkmail.com', 'sofort-mail.de', 'sogetthis.com',
            'soodonims.com', 'spam.la', 'spamavert.com', 'spambob.org',
            'spambog.com', 'spambog.de', 'spambog.ru', 'spambox.us',
            'spamcannon.com', 'spamcannon.net', 'spamcero.com', 'spamcon.org',
            'spamcorptastic.com', 'spamcowboy.com', 'spamcowboy.net', 'spamcowboy.org',
            'spamday.com', 'spamex.com', 'spamfree24.com', 'spamfree24.de',
            'spamfree24.eu', 'spamfree24.net', 'spamfree24.org', 'spamgoes.com',
            'spamgourmet.com', 'spamgourmet.net', 'spamgourmet.org', 'spamherelots.com',
            'spamhereplease.com', 'spamhole.com', 'spamify.com', 'spaminator.de',
            'spamkill.info', 'spaml.com', 'spaml.de', 'spammotel.com',
            'spamobox.com', 'spamoff.de', 'spamslicer.com', 'spamstack.net',
            'spamthis.co.uk', 'spamthisplease.com', 'spamtrail.com', 'spamtroll.net',
            'speed.1s.fr', 'spoofmail.de', 'stuffmail.de', 'super-auswahl.de',
            'supergreatmail.com', 'supermailer.jp', 'superrito.com', 'superstachel.de',
            'suremail.info', 'talkinator.com', 'teewars.org', 'teleworm.com',
            'teleworm.us', 'temp-mail.org', 'temp-mail.ru', 'tempalias.com',
            'tempe-mail.com', 'tempemail.biz', 'tempemail.com', 'tempinbox.co.uk',
            'tempinbox.com', 'tempmail.eu', 'tempmail2.com', 'tempmaildemo.com',
            'tempmailer.com', 'tempmailer.de', 'tempomail.fr', 'temporarily.de',
            'temporarioemail.com.br', 'temporaryemail.net', 'temporaryforwarding.com', 'temporaryinbox.com',
            'temporarymailaddress.com', 'tempthe.net', 'thankyou2010.com', 'thisisnotmyrealemail.com',
            'throam.com', 'throwam.com', 'tilien.com', 'tittbit.in',
            'tmail.ws', 'tmailinator.com', 'toomail.biz', 'topranklist.de',
            'tradermail.info', 'trash-amil.com', 'trash-mail.at', 'trash-mail.com',
            'trash-mail.de', 'trash2009.com', 'trashdevil.com', 'trashemail.de',
            'trashmail.at', 'trashmail.com', 'trashmail.de', 'trashmail.me',
            'trashmail.net', 'trashmail.org', 'trashmail.ws', 'trashmailer.com',
            'trashymail.com', 'trashymail.net', 'trialmail.de', 'trillianpro.com',
            'tryalert.com', 'turual.com', 'twinmail.de', 'tyldd.com',
            'uggsrock.com', 'umail.net', 'upliftnow.com', 'uplipht.com',
            'uroid.com', 'us.af', 'venompen.com', 'veryrealemail.com',
            'viditag.com', 'viewcastmedia.com', 'viewcastmedia.net', 'viewcastmedia.org',
            'vomoto.com', 'vorga.com', 'vubby.com', 'wasteland.rfc822.org',
            'webemail.me', 'webm4il.info', 'weg-werf-email.de', 'wegwerf-emails.de',
            'wegwerfadresse.de', 'wegwerfemail.com', 'wegwerfemail.de', 'wegwerfmail.de',
            'wegwerfmail.net', 'wegwerfmail.org', 'wh4f.org', 'whatpassthistest.com',
            'whyspam.me', 'willhackforfood.biz', 'willselldrugs.com', 'wuzup.net',
            'wuzupmail.net', 'wwwnew.eu', 'x.ip6.li', 'xents.com',
            'xmaily.com', 'xoxy.net', 'yapped.net', 'yeah.net',
            'yep.it', 'yogamaven.com', 'yopmail.com', 'yopmail.fr',
            'yopmail.net', 'yourdomain.com', 'ypmail.webredirect.org', 'yuurok.com',
            'z1p.biz', 'za.com', 'zehnminutenmail.de', 'zetmail.com',
            'zippymail.info', 'zoaxe.com', 'zoemail.org', 'zomg.info'
        ];
    }
}
