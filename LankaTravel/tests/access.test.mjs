import assert from 'node:assert/strict';
import test from 'node:test';

const baseUrl = (process.env.LANKATRAVEL_BASE_URL || 'http://localhost/LankaTravel').replace(/\/$/, '');
const protectedPages = [
    'seat-selection.php',
    'ticket.php',
    'system-check.php',
    'passenger/passenger-dashboard.php',
    'passenger/my-bookings.php',
    'passenger/my-profile.php',
    'owner/owner-dashboard.php',
    'owner/vehicles.php',
    'owner/manage-routes.php',
    'owner/manage-schedules.php',
    'owner/owner-bookings.php',
    'company/company-dashboard.php',
    'driver/driver-dashboard.php',
    'driver/assigned-trips.php',
    'driver/trip-controls.php',
    'admin/admin-dashboard.php',
    'admin/manage.php',
    'api/bookings/create.php',
    'api/trips/status.php',
];

test('protected pages redirect anonymous users to login', async () => {
    for (const pathname of protectedPages) {
        const response = await fetch(`${baseUrl}/${pathname}`, {
            redirect: 'manual',
            signal: AbortSignal.timeout(15_000),
        });
        assert.equal(response.status, 302, `${pathname} returned ${response.status}`);
        assert.match(response.headers.get('location') || '', /\/login\.php\?redirect=/, pathname);
    }
});

test('login API rejects unsupported methods and invalid credentials safely', async () => {
    const getResponse = await fetch(`${baseUrl}/api/auth/login.php`, {
        redirect: 'manual',
        signal: AbortSignal.timeout(15_000),
    });
    assert.equal(getResponse.status, 405);

    const emptyResponse = await fetch(`${baseUrl}/api/auth/login.php`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({}),
        redirect: 'manual',
        signal: AbortSignal.timeout(15_000),
    });
    assert.equal(emptyResponse.status, 400);

    const invalidResponse = await fetch(`${baseUrl}/api/auth/login.php`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            email: `missing-${Date.now()}@example.invalid`,
            password: 'NotARealPassword123',
        }),
        redirect: 'manual',
        signal: AbortSignal.timeout(15_000),
    });
    assert.equal(invalidResponse.status, 401);
    assert.match((await invalidResponse.json()).message || '', /invalid/i);
});

test('internal configuration and include files are not directly accessible', async () => {
    for (const pathname of [
        'config/config.php',
        'config/database.php',
        'includes/auth.php',
        'includes/functions.php',
        'includes/permissions.php',
    ]) {
        const response = await fetch(`${baseUrl}/${pathname}`, {
            redirect: 'manual',
            signal: AbortSignal.timeout(15_000),
        });
        assert.equal(response.status, 403, `${pathname} returned ${response.status}`);
    }
});
