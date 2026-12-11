import assert from 'node:assert/strict';
import test from 'node:test';

const testDatabase = process.env.LANKATRAVEL_TEST_DB_NAME || '';
const allowWrites = process.env.LANKATRAVEL_ALLOW_TEST_WRITES === 'yes';
const baseUrl = (process.env.LANKATRAVEL_BASE_URL || 'http://localhost/LankaTravel').replace(/\/$/, '');
const enabled = testDatabase.startsWith('lankatravel_validation_') && allowWrites;

function responseCookie(response, previousCookie = '') {
    const cookies = response.headers.getSetCookie?.() || [response.headers.get('set-cookie')].filter(Boolean);
    const sessionCookie = cookies.map((cookie) => cookie.split(';', 1)[0]).find((cookie) => cookie.startsWith('PHPSESSID='));
    return sessionCookie || previousCookie;
}

test('registration, authentication, booking and ticket persistence', { skip: !enabled, timeout: 60_000 }, async () => {
    const runId = Date.now();
    const email = `validation-${runId}@example.invalid`;
    const phone = `+9477${String(runId).slice(-7)}`;
    const password = 'TestUser2026';
    const tomorrow = new Date(Date.now() + 24 * 60 * 60 * 1000).toISOString().slice(0, 10);

    const registrationPage = await fetch(`${baseUrl}/register.php`, {
        redirect: 'manual',
        signal: AbortSignal.timeout(15_000),
    });
    assert.equal(registrationPage.status, 200);
    let cookie = responseCookie(registrationPage);
    const registrationHtml = await registrationPage.text();
    const csrfMatch = registrationHtml.match(/name="lankatravel_csrf"\s+value="([^"]+)"/);
    assert.ok(csrfMatch, 'registration page did not include its CSRF token');

    const form = new URLSearchParams({
        lankatravel_csrf: csrfMatch[1],
        first_name: 'Validation',
        last_name: 'Passenger',
        email,
        phone,
        password,
        password_confirm: password,
        city: 'Colombo',
        district: 'Colombo',
        province: 'Western',
        language: 'en',
    });
    const registration = await fetch(`${baseUrl}/register.php`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded', Cookie: cookie },
        body: form,
        redirect: 'manual',
        signal: AbortSignal.timeout(15_000),
    });
    assert.equal(registration.status, 302, 'registration should redirect to login');
    assert.match(registration.headers.get('location') || '', /login\.php/);

    const badLogin = await fetch(`${baseUrl}/api/auth/login.php`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Cookie: cookie },
        body: JSON.stringify({ email, password: 'WrongPassword2026' }),
        redirect: 'manual',
        signal: AbortSignal.timeout(15_000),
    });
    assert.equal(badLogin.status, 401, 'invalid credentials must be rejected');

    const login = await fetch(`${baseUrl}/api/auth/login.php`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Cookie: cookie },
        body: JSON.stringify({ email, password }),
        redirect: 'manual',
        signal: AbortSignal.timeout(15_000),
    });
    assert.equal(login.status, 200, 'valid credentials should authenticate');
    const loginResult = await login.json();
    assert.equal(loginResult.success, true);
    cookie = responseCookie(login, cookie);

    const dashboard = await fetch(`${baseUrl}/passenger/passenger-dashboard.php`, {
        headers: { Cookie: cookie },
        redirect: 'manual',
        signal: AbortSignal.timeout(15_000),
    });
    assert.equal(dashboard.status, 200, 'authenticated passenger dashboard should render');

    const searchUrl = new URL(`${baseUrl}/search.php`);
    searchUrl.search = new URLSearchParams({
        type: 'bus',
        from: 'Colombo',
        to: 'Kandy',
        date: tomorrow,
    });
    const search = await fetch(searchUrl, { signal: AbortSignal.timeout(15_000) });
    assert.equal(search.status, 200);
    const searchHtml = await search.text();
    const seatLinkMatch = searchHtml.match(/href="([^"]*seat-selection\.php\?[^"]*)"[^>]*>\s*Select Seats/i);
    assert.ok(seatLinkMatch, 'no future bus schedule was available for the test booking');
    const seatUrl = new URL(seatLinkMatch[1].replace(/&amp;/g, '&'), baseUrl);

    const seatPage = await fetch(seatUrl, {
        headers: { Cookie: cookie },
        redirect: 'manual',
        signal: AbortSignal.timeout(15_000),
    });
    assert.equal(seatPage.status, 200, 'seat selection page should render for the signed-in passenger');
    const seatHtml = await seatPage.text();
    const seatMatch = [...seatHtml.matchAll(/<button\b[^>]*class="[^"]*seat-btn[^"]*"[^>]*data-seat="(\d+)"[^>]*>/gi)]
        .find(([button]) => !/\sdisabled(?:\s|>)/i.test(button));
    const tokenMatch = seatHtml.match(/const csrf=("[^"]+"), scheduleUuid=/);
    assert.ok(seatMatch, 'no available seat was rendered');
    assert.ok(tokenMatch, 'seat page did not expose a CSRF token');

    const bookingResponse = await fetch(`${baseUrl}/api/bookings/create.php`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-Token': JSON.parse(tokenMatch[1]),
            Cookie: cookie,
        },
        body: JSON.stringify({
            ...(seatUrl.searchParams.has('trip')
                ? { trip_uuid: seatUrl.searchParams.get('trip') }
                : { schedule_uuid: seatUrl.searchParams.get('schedule') }),
            trip_date: tomorrow,
            seat_ids: [Number(seatMatch[1])],
        }),
        redirect: 'manual',
        signal: AbortSignal.timeout(20_000),
    });
    assert.equal(bookingResponse.status, 200, await bookingResponse.clone().text());
    const booking = await bookingResponse.json();
    assert.equal(booking.success, true);
    assert.ok(booking.booking_reference);

    const ticketResponse = await fetch(`${baseUrl}/ticket.php?booking=${encodeURIComponent(booking.booking_reference)}`, {
        headers: { Cookie: cookie },
        redirect: 'manual',
        signal: AbortSignal.timeout(15_000),
    });
    assert.equal(ticketResponse.status, 200, 'booking reference must read back the persisted ticket');
    const ticketHtml = await ticketResponse.text();
    assert.match(ticketHtml, new RegExp(booking.booking_reference));
    const qrMatch = ticketHtml.match(/ticket-verify\.php\?token=([a-f0-9]+)/i);
    assert.ok(qrMatch, 'ticket page did not generate a verification link');

    const verification = await fetch(`${baseUrl}/ticket-verify.php?token=${qrMatch[1]}`, {
        redirect: 'manual',
        signal: AbortSignal.timeout(15_000),
    });
    assert.equal(verification.status, 200);
    assert.match(await verification.text(), /Valid Ticket/);
});

test('write-enabled flow is disabled unless an isolated validation database is declared', { skip: enabled }, () => {
    assert.ok(!process.env.LANKATRAVEL_ALLOW_TEST_WRITES || process.env.LANKATRAVEL_ALLOW_TEST_WRITES !== 'yes');
});
