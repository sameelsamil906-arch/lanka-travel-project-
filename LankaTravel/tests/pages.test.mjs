import assert from 'node:assert/strict';
import { readdir } from 'node:fs/promises';
import path from 'node:path';
import test from 'node:test';
import { fileURLToPath } from 'node:url';

const projectRoot = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const baseUrl = (process.env.LANKATRAVEL_BASE_URL || 'http://localhost/LankaTravel').replace(/\/$/, '');
const publicPages = [
    'index.php',
    'buses.php',
    'trains.php',
    'destinations.php',
    'image-credits.php',
    'offers.php',
    'about.php',
    'contact.php',
    'help.php',
    'login.php',
    'register.php',
    'forgot-password.php',
    'search.php?type=bus&from=Colombo&to=Kandy',
    'search.php?type=train&from=Colombo&to=Anuradhapura',
    'ticket-verify.php?token=invalid-test-token',
];

async function get(pathname) {
    return fetch(`${baseUrl}/${pathname}`, {
        redirect: 'manual',
        signal: AbortSignal.timeout(15_000),
    });
}

async function collectPhpFiles(directory, relativeDirectory = '') {
    const files = [];
    for (const entry of await readdir(directory, { withFileTypes: true })) {
        const relativePath = path.posix.join(relativeDirectory, entry.name);
        const fullPath = path.join(directory, entry.name);
        if (entry.isDirectory()) {
            files.push(...await collectPhpFiles(fullPath, relativePath));
        } else if (entry.isFile() && entry.name.endsWith('.php')) {
            files.push(relativePath);
        }
    }
    return files.sort();
}

test('public website pages render successfully', async () => {
    for (const pathname of publicPages) {
        const response = await get(pathname);
        const body = await response.text();
        assert.equal(response.status, 200, `${pathname} returned ${response.status}`);
        assert.doesNotMatch(body, /Fatal error|Uncaught Error|Warning:|PDOException|SQLSTATE\[HY000\]/i, pathname);
    }
});

test('every PHP endpoint responds without a server-side error', async () => {
    const files = await collectPhpFiles(projectRoot);
    assert.equal(files.length, 45, 'Update this smoke-test count when PHP files are added or removed.');

    for (const pathname of files) {
        const response = await get(pathname);
        const body = await response.text();
        assert.ok(response.status < 500, `${pathname} returned ${response.status}`);
        assert.doesNotMatch(body, /Fatal error|Uncaught Error|Warning:|PDOException|SQLSTATE\[HY000\]/i, pathname);
    }
});

test('all local JPEG assets are served as JPEGs', async () => {
    const imageRoot = path.join(projectRoot, 'assets', 'images');
    let imageCount = 0;

    async function checkDirectory(directory, relativeDirectory = '') {
        for (const entry of await readdir(directory, { withFileTypes: true })) {
            const relativePath = path.posix.join(relativeDirectory, entry.name);
            const fullPath = path.join(directory, entry.name);
            if (entry.isDirectory()) {
                await checkDirectory(fullPath, relativePath);
            } else if (entry.isFile() && entry.name.toLowerCase().endsWith('.jpg')) {
                const response = await get(`assets/images/${relativePath}`);
                assert.equal(response.status, 200, `${relativePath} returned ${response.status}`);
                assert.match(response.headers.get('content-type') || '', /^image\/jpeg\b/i, relativePath);
                await response.arrayBuffer();
                imageCount++;
            }
        }
    }

    await checkDirectory(imageRoot);
    assert.ok(imageCount >= 32, `Expected at least 32 local JPG files, found ${imageCount}.`);
});
