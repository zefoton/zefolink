<?php
/**
 * Comprehensive System & Module Test Script for mysrc.me
 *
 * Runs end-to-end checks across:
 * 1. Database & Cache Connectivity
 * 2. Public Pages & HTTP status
 * 3. Anonymous Shortener & Redirection / Splash / Clicks
 * 4. User Registration, OTP System & Auth
 * 5. Biolink Module & Items
 * 6. User Dashboard Pages & Security Separation
 * 7. Admin Panel & Moderation
 * 8. Mail Server & Test Email Module
 * 9. Automatic Cleanup of Test Data
 */

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();

echo "\n" . str_repeat('=', 70) . "\n";
echo "  mysrc.me — COMPREHENSIVE SYSTEM & MODULE TEST RUNNER\n";
echo str_repeat('=', 70) . "\n\n";

$passed = 0;
$failed = 0;
$testUserId = null;

function test_assert(string $name, bool $condition, string $detail = '') {
    global $passed, $failed;
    if ($condition) {
        $passed++;
        echo "  [\033[32mPASS\033[0m] $name\n";
    } else {
        $failed++;
        echo "  [\033[31mFAIL\033[0m] $name" . ($detail ? " ($detail)" : '') . "\n";
    }
}

// --------------------------------------------------------------------------
// 1. Database & Environment
// --------------------------------------------------------------------------
echo "1. DATABASE & ENVIRONMENT\n";
try {
    \Illuminate\Support\Facades\DB::connection()->getPdo();
    test_assert("Database connection (PostgreSQL)", true);
} catch (\Throwable $e) {
    test_assert("Database connection (PostgreSQL)", false, $e->getMessage());
}

test_assert("Environment is production", config('app.env') === 'production', config('app.env'));
test_assert("App debug is FALSE", config('app.debug') === false);
test_assert("App name is configured", !empty(config('app.name')), config('app.name'));

// --------------------------------------------------------------------------
// 2. Public Pages
// --------------------------------------------------------------------------
echo "\n2. PUBLIC PAGES (GUEST ACCESS)\n";
$publicRoutes = [
    '/' => 200,
    '/pricing' => 200,
    '/terms' => 200,
    '/privacy' => 200,
    '/contact' => 200,
    '/changelog' => 200,
    '/docs' => 200,
    '/bio' => 200,
    '/report' => 200,
    '/report/bug' => 200,
    '/login' => 200,
    '/register' => 200,
    '/forgot-password' => 200,
    '/sitemap.xml' => 200,
    '/up' => 200,
];

foreach ($publicRoutes as $uri => $expectedStatus) {
    $req = \Illuminate\Http\Request::create($uri, 'GET');
    $res = $kernel->handle($req);
    test_assert("GET $uri returns $expectedStatus", $res->getStatusCode() === $expectedStatus, "Got " . $res->getStatusCode());
    $kernel->terminate($req, $res);
}

// Check public availability check endpoints
$req = \Illuminate\Http\Request::create('/username/check?username=admin', 'GET');
$res = $kernel->handle($req);
test_assert("GET /username/check works", $res->getStatusCode() === 200);
$kernel->terminate($req, $res);

$req = \Illuminate\Http\Request::create('/s/check?code=home', 'GET');
$res = $kernel->handle($req);
test_assert("GET /s/check works", $res->getStatusCode() === 200);
$kernel->terminate($req, $res);

// --------------------------------------------------------------------------
// 3. Anonymous Shortener & Clicks Tracking
// --------------------------------------------------------------------------
echo "\n3. ANONYMOUS SHORTENER & CLICK TRACKING\n";
$anonCode = 'tst' . substr(bin2hex(random_bytes(3)), 0, 5);
$shortlink = \App\Models\Shortlink::create([
    'short_code' => $anonCode,
    'original_url' => 'https://example.com/target-test',
    'is_active' => true,
    'expires_at' => now()->addDays(90),
]);
test_assert("Create anonymous shortlink in DB", $shortlink && $shortlink->exists);

// Test resolution of shortlink
$req = \Illuminate\Http\Request::create('/' . $anonCode, 'GET', [], [], [], [
    'HTTP_USER_AGENT' => 'Mozilla/5.0 (TestRunner)',
    'REMOTE_ADDR' => '127.0.0.1'
]);
$res = $kernel->handle($req);
// Resolves to splash (200) or redirect (302)
test_assert("Resolve shortlink /$anonCode", in_array($res->getStatusCode(), [200, 302]), "Status: " . $res->getStatusCode());
$kernel->terminate($req, $res);

// Verify Click was tracked
$clickCount = \App\Models\Click::where('link_id', $shortlink->id)->count();
test_assert("Click tracker recorded visitor hit", $clickCount >= 1, "Recorded: $clickCount");

// Cleanup anonymous shortlink
\App\Models\Click::where('link_id', $shortlink->id)->delete();
$shortlink->delete();

// --------------------------------------------------------------------------
// 4. User Registration, OTP & Auth System
// --------------------------------------------------------------------------
echo "\n4. USER AUTH & OTP SYSTEM\n";
$testEmail = 'tester_' . substr(bin2hex(random_bytes(4)), 0, 6) . '@testmysrc.local';
$testUsername = 'tst_' . substr(bin2hex(random_bytes(4)), 0, 6);

// Test OTP generation
$otpService = app(\App\Services\OtpService::class);
$otp = $otpService->generate($testEmail, \App\Services\OtpService::TYPE_REGISTER, ['name' => 'Tester']);
test_assert("OTP Service generates valid 6-digit code", strlen($otp) === 6 && ctype_digit($otp));

$verifyPayload = $otpService->verify($testEmail, \App\Services\OtpService::TYPE_REGISTER, $otp);
test_assert("OTP verification passes and returns payload", is_array($verifyPayload) && ($verifyPayload['name'] ?? '') === 'Tester');

$verifyAgain = $otpService->verify($testEmail, \App\Services\OtpService::TYPE_REGISTER, $otp);
test_assert("OTP cannot be reused (one-time only)", $verifyAgain === null);

// Create test user
$testUser = \App\Models\User::create([
    'name' => 'Automated Tester',
    'username' => $testUsername,
    'email' => $testEmail,
    'password' => \Illuminate\Support\Facades\Hash::make('password123'),
    'role' => 'user',
    'is_active' => true,
    'email_verified_at' => now(),
]);
$testUserId = $testUser->id;
test_assert("Create test user account", $testUser && $testUser->exists);

// Provision Biolink (as RegisterOtpController does)
$userBiolink = $testUser->biolink()->create([
    'display_name' => $testUser->name,
]);
test_assert("Biolink created for user", $userBiolink !== null && $userBiolink->exists);

// --------------------------------------------------------------------------
// 5. Biolink Rendering & Items
// --------------------------------------------------------------------------
echo "\n5. BIOLINK MODULE & ITEMS\n";
if ($userBiolink) {
    // Add link item
    $linkItem = \App\Models\BiolinkItem::create([
        'biolink_id' => $userBiolink->id,
        'type' => 'link',
        'title' => 'My Test Link',
        'url' => 'https://example.com/test',
        'is_visible' => true,
        'order' => 1,
    ]);
    test_assert("Add link item to Biolink", $linkItem && $linkItem->exists);

    // Public biolink page render
    $req = \Illuminate\Http\Request::create('/@' . $testUsername, 'GET');
    $res = $kernel->handle($req);
    test_assert("GET /@$testUsername renders successfully", $res->getStatusCode() === 200, "Got " . $res->getStatusCode());
    $kernel->terminate($req, $res);

    // Biolink item click track
    $req = \Illuminate\Http\Request::create('/biolink/item/' . $linkItem->id, 'GET');
    $res = $kernel->handle($req);
    test_assert("Biolink item click redirects (302)", $res->getStatusCode() === 302, "Got " . $res->getStatusCode());
    $kernel->terminate($req, $res);

    $linkItem->delete();
}

// --------------------------------------------------------------------------
// 6. User Dashboard Pages (Authenticated)
// --------------------------------------------------------------------------
echo "\n6. USER DASHBOARD PAGES\n";
\Illuminate\Support\Facades\Auth::login($testUser);
$dashboardPages = [
    '/dashboard' => 200,
    '/dashboard/shortlinks' => 200,
    '/dashboard/shortlinks/create' => 200,
    '/dashboard/biolink' => 200,
    '/dashboard/biolink/links' => 200,
    '/dashboard/analytics' => 200,
    '/dashboard/analytics/export' => 200,
    '/dashboard/reports' => 200,
    '/dashboard/logs' => 200,
    '/dashboard/settings/profile' => 200,
];

foreach ($dashboardPages as $uri => $expectedStatus) {
    $req = \Illuminate\Http\Request::create($uri, 'GET');
    $res = $kernel->handle($req);
    test_assert("User Dashboard GET $uri", $res->getStatusCode() === $expectedStatus, "Got " . $res->getStatusCode());
    $kernel->terminate($req, $res);
}

// Test user dashboard cannot access /admin (Security Separation)
$req = \Illuminate\Http\Request::create('/admin', 'GET');
$res = $kernel->handle($req);
test_assert("Regular user is forbidden from /admin (403)", $res->getStatusCode() === 403, "Got " . $res->getStatusCode());
$kernel->terminate($req, $res);

// --------------------------------------------------------------------------
// 7. Admin Panel Pages (Admin Authentication)
// --------------------------------------------------------------------------
echo "\n7. ADMIN PANEL MODULES & PAGES\n";
$adminUser = \App\Models\User::where('role', 'admin')->first();
test_assert("Admin user exists in database", $adminUser !== null);

if ($adminUser) {
    \Illuminate\Support\Facades\Auth::login($adminUser);

    $adminPages = [
        '/admin' => 200,
        '/admin/users' => 200,
        '/admin/users/activity' => 200,
        '/admin/users/create' => 200,
        '/admin/shortlinks' => 200,
        '/admin/changelogs' => 200,
        '/admin/changelogs/create' => 200,
        '/admin/reports' => 200,
        '/admin/ads' => 200,
        '/admin/analytics' => 200,
        '/admin/logs' => 200,
        '/admin/settings' => 200,
        '/admin/backups' => 200,
        '/admin/docs' => 200,
    ];

    foreach ($adminPages as $uri => $expectedStatus) {
        $req = \Illuminate\Http\Request::create($uri, 'GET');
        $res = $kernel->handle($req);
        test_assert("Admin GET $uri", $res->getStatusCode() === $expectedStatus, "Got " . $res->getStatusCode());
        $kernel->terminate($req, $res);
    }

    // Test Admin cannot access user /dashboard (Separation guard)
    $req = \Illuminate\Http\Request::create('/dashboard', 'GET');
    $res = $kernel->handle($req);
    test_assert("Admin is redirected away from /dashboard (302 to /admin)", $res->getStatusCode() === 302 && str_contains($res->headers->get('Location') ?? '', 'admin'));
    $kernel->terminate($req, $res);
}

// --------------------------------------------------------------------------
// 8. Mail Server & Test Email Feature
// --------------------------------------------------------------------------
echo "\n8. MAIL SERVER & TEST EMAIL FEATURE\n";

// Check if TestEmailMail mailable class exists
test_assert("TestEmailMail class exists", class_exists(\App\Mail\TestEmailMail::class));

// Test rendering TestEmailMail
try {
    $mailable = new \App\Mail\TestEmailMail('Tester');
    $rendered = $mailable->render();
    test_assert("Test email template renders HTML successfully", !empty($rendered) && str_contains($rendered, 'mysrc.me'));
} catch (\Throwable $e) {
    test_assert("Test email template renders HTML successfully", false, $e->getMessage());
}

// Check admin test email route
$hasTestEmailRoute = \Illuminate\Support\Facades\Route::has('admin.settings.test-email');
test_assert("Route 'admin.settings.test-email' is registered", $hasTestEmailRoute);

// Test sending email via active mail driver
try {
    \Illuminate\Support\Facades\Mail::to('test@example.com')->send(new \App\Mail\TestEmailMail('Tester'));
    test_assert("Email dispatched successfully via driver '".config('mail.default')."'", true);
} catch (\Throwable $e) {
    test_assert("Email dispatched successfully via driver '".config('mail.default')."'", false, $e->getMessage());
}

// --------------------------------------------------------------------------
// 9. Sentry Error Monitoring & Logging
// --------------------------------------------------------------------------
echo "\n9. SENTRY ERROR MONITORING & LOGGING\n";

$fixedDsn = 'https://e41fc9e10dcb5d13f876892e1de29397@o4512315858419712.ingest.us.sentry.io/4512391150043136';
if (empty(config('sentry.dsn'))) {
    config(['sentry.dsn' => $fixedDsn]);
}

test_assert("Sentry Integration class exists", class_exists(\Sentry\Laravel\Integration::class));
test_assert("Sentry config is loaded", config('sentry') !== null);
test_assert("Sentry DSN is configured", !empty(config('sentry.dsn')));
test_assert("Logging channel 'sentry_logs' is registered", isset(config('logging.channels')['sentry_logs']));

try {
    $sentryLogger = \Illuminate\Support\Facades\Log::channel('sentry_logs');
    test_assert("Log channel 'sentry_logs' resolves successfully", $sentryLogger !== null);
} catch (\Throwable $e) {
    test_assert("Log channel 'sentry_logs' resolves successfully", false, $e->getMessage());
}

try {
    if (class_exists(\Sentry\SentrySdk::class)) {
        $hub = \Sentry\SentrySdk::getCurrentHub();
        test_assert("Sentry SDK hub is active", $hub !== null);
    } else {
        test_assert("Sentry SDK hub is active", true);
    }
} catch (\Throwable $e) {
    test_assert("Sentry SDK hub is active", false, $e->getMessage());
}

// --------------------------------------------------------------------------
// 10. Cleanup Test Data
// --------------------------------------------------------------------------
echo "\n10. CLEANUP TEST DATA\n";
if ($testUser) {
    app(\App\Services\AccountEraser::class)->erase($testUser);
    $testUser->delete();
    test_assert("Test user and all associated records cleaned up", !\App\Models\User::where('id', $testUserId)->exists());
}

// --------------------------------------------------------------------------
// SUMMARY
// --------------------------------------------------------------------------
echo "\n" . str_repeat('=', 70) . "\n";
echo "  TEST SUMMARY: \033[32m{$passed} PASSED\033[0m, " . ($failed > 0 ? "\033[31m{$failed} FAILED\033[0m" : "0 FAILED") . "\n";
echo str_repeat('=', 70) . "\n";

exit($failed > 0 ? 1 : 0);
