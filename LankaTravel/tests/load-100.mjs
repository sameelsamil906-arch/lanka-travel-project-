const baseUrl = (process.env.LANKATRAVEL_BASE_URL || 'http://localhost/LankaTravel').replace(/\/$/, '');
const virtualUsers = Number(process.env.LOAD_VIRTUAL_USERS || 100);
const durationSeconds = Number(process.env.LOAD_DURATION_SECONDS || 15);
const timeoutMs = 15_000;
const tomorrow = new Date(Date.now() + 24 * 60 * 60 * 1000).toISOString().slice(0, 10);
const paths = [
    '/index.php',
    '/buses.php',
    '/trains.php',
    '/destinations.php',
    '/image-credits.php',
    '/offers.php',
    `/search.php?type=bus&from=Colombo&to=Kandy&date=${tomorrow}`,
    `/search.php?type=train&from=Colombo&to=Anuradhapura&date=${tomorrow}`,
];
const latenciesMs = [];
const statusCounts = new Map();
const failures = [];
const deadline = Date.now() + durationSeconds * 1000;

function updateSessionCookie(response, currentCookie) {
    const cookies = response.headers.getSetCookie?.() || [response.headers.get('set-cookie')].filter(Boolean);
    const sessionCookie = cookies.map((cookie) => cookie.split(';', 1)[0]).find((cookie) => cookie.startsWith('PHPSESSID='));
    return sessionCookie || currentCookie;
}

async function virtualUser(userNumber) {
    let requestNumber = 0;
    let cookie = '';
    while (Date.now() < deadline) {
        const pathname = paths[(userNumber + requestNumber) % paths.length];
        const startedAt = performance.now();
        try {
            const response = await fetch(`${baseUrl}${pathname}`, {
                headers: cookie ? { Cookie: cookie } : undefined,
                redirect: 'follow',
                signal: AbortSignal.timeout(timeoutMs),
            });
            const body = await response.text();
            const elapsed = performance.now() - startedAt;
            latenciesMs.push(elapsed);
            statusCounts.set(response.status, (statusCounts.get(response.status) || 0) + 1);
            cookie = updateSessionCookie(response, cookie);
            if (response.status !== 200 || /Fatal error|Uncaught Error|PDOException|SQLSTATE\[HY000\]/i.test(body)) {
                failures.push({ user: userNumber, path: pathname, status: response.status, elapsedMs: Math.round(elapsed) });
            }
        } catch (error) {
            failures.push({ user: userNumber, path: pathname, error: error.message });
        }
        requestNumber++;
    }
}

function percentile(values, percentileValue) {
    if (!values.length) return null;
    const sorted = [...values].sort((a, b) => a - b);
    return Math.round(sorted[Math.min(sorted.length - 1, Math.ceil(percentileValue * sorted.length) - 1)]);
}

if (!Number.isInteger(virtualUsers) || virtualUsers < 1 || virtualUsers > 100) {
    console.error('LOAD_VIRTUAL_USERS must be an integer between 1 and 100.');
    process.exit(2);
}
if (!Number.isInteger(durationSeconds) || durationSeconds < 1 || durationSeconds > 120) {
    console.error('LOAD_DURATION_SECONDS must be an integer between 1 and 120.');
    process.exit(2);
}

const readiness = await fetch(`${baseUrl}/index.php`, { signal: AbortSignal.timeout(timeoutMs) });
if (!readiness.ok) {
    console.error(`Readiness check failed: HTTP ${readiness.status}`);
    process.exit(1);
}
await readiness.arrayBuffer();

const startedAt = Date.now();
await Promise.all(Array.from({ length: virtualUsers }, (_, index) => virtualUser(index)));
const elapsedSeconds = (Date.now() - startedAt) / 1000;
const requestCount = latenciesMs.length;
const result = {
    target: baseUrl,
    virtualUsers,
    durationSeconds: Math.round(elapsedSeconds * 100) / 100,
    requests: requestCount,
    requestsPerSecond: Math.round((requestCount / elapsedSeconds) * 100) / 100,
    statusCounts: Object.fromEntries([...statusCounts.entries()].sort((a, b) => a[0] - b[0])),
    latencyMs: {
        p50: percentile(latenciesMs, 0.5),
        p95: percentile(latenciesMs, 0.95),
        max: latenciesMs.length ? Math.round(Math.max(...latenciesMs)) : null,
    },
    failures: failures.length,
    failureSamples: failures.slice(0, 10),
};

console.log(JSON.stringify(result, null, 2));
if (!requestCount || failures.length || [...statusCounts.keys()].some((status) => status !== 200)) {
    process.exitCode = 1;
}
