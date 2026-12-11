# Runtime Validation Report

**Generated:** 2026-12-09 20:39 +05:30  
**Target:** `http://localhost/LankaTravel`  
**Test database:** Disposable clone `lankatravel_validation_20261209_2015`

## Summary

| Step | Status | Exit code | Details |
|---|---|---:|---|
| Startup | PASS | 0 | Local Apache/MariaDB application served the homepage with HTTP 200 |
| PHP and JavaScript syntax | PASS | 0 | 45 PHP files and `assets/js/app.js` |
| Application/schema health | PASS | 0 | 82 checks passed, 0 failed |
| Integration tests | PASS | 0 | 7 passed, 0 failed, 1 intentional guard test skipped |
| Browser smoke checks | PARTIAL | 0 | Home, Bus, Train and Destinations rendered; full browser interaction coverage unavailable |
| 100-user read-only load | PASS, capacity warning | 0 | 3,885 requests, 100 users, 0 failures; Apache logged a worker-thread capacity warning |

**Overall:** NEEDS_SIGNOFF — functional and load checks passed, but the Apache thread warning and incomplete browser interaction coverage require follow-up before production certification.

## Test evidence

- `php -l` across all 45 PHP files: pass.
- `node --check assets/js/app.js`: pass.
- `php test.php` against the disposable database: 82 passed, 0 failed.
- `node --test --test-reporter=spec tests/pages.test.mjs tests/access.test.mjs tests/booking-flow.test.mjs`: exit code 0; 7 passed, 0 failed, 1 intentional skip.
- Public page/search HTTP checks: 15 probes returned HTTP 200; all 45 PHP endpoints returned without server errors.
- Asset HTTP checks: all 32 local JPG files returned HTTP 200 with `image/jpeg`.
- Booking journey: isolated registration, invalid and valid authentication, seat reservation, ticket persistence and public ticket verification passed.
- Integrated browser smoke: Home, Bus, Train and Destinations rendered; the destination guide displayed all 25 districts.

### 100-user load details

- Configured: 100 virtual users, 15 seconds, read-only public pages and Bus/Train searches.
- Actual duration: 17.49 seconds.
- Requests: 3,885; throughput: 222.08 requests/second.
- Status codes: 3,885 HTTP 200; failures: 0.
- Latency: p50 261 ms, p95 538 ms, maximum 9,340 ms.
- Apache error log recorded `AH00326: Server ran out of threads to serve requests` during the run. All client requests nevertheless completed successfully. Review Apache worker capacity and repeat a longer production-like load test before deployment.

### Environment and verdict

```text
environment:
  docker: UNAVAILABLE — Docker CLI 29.8.2 present; daemon unavailable
  node: AVAILABLE — v24.19.0
  playwright: PARTIAL — standalone browser download failed with ECONNRESET and ENOTFOUND cdn.playwright.dev; integrated browser smoke checks succeeded
  infra-tier: FALLBACK(local MariaDB clone) — Docker daemon unavailable; real local MariaDB used
  browser-tier: PARTIAL(integrated browser) — key page rendering checked; full Playwright suite not installed
startup: PASS — local XAMPP site ready; homepage returned HTTP 200
integration: PASS — exit_code: 0, passed: 7, failed: 0, skipped: 1 intentional; pages, access controls, booking and ticket persistence
e2e: PARTIAL — exit_code: 0, key public pages checked; role-specific CRUD and full browser interactions not verified
overall: NEEDS_SIGNOFF — Apache thread-capacity warning and browser coverage gap remain
```

## Issues and follow-up

| # | Severity | Description | Status |
|---|---|---|---|
| 1 | Medium | Apache logged a worker-thread exhaustion warning during the 100-user run | No HTTP failures; tune/review server capacity and rerun before production |
| 2 | Low | Booking test originally reused a phone and selected the first seat even if disabled | Fixed in the test fixture; full suite rerun passed |
| 3 | Info | Standalone Playwright browser download failed due to network reset/DNS resolution | Integrated browser smoke checks used; full browser interactions remain unverified |

All booking writes were restricted to the disposable validation database. The original `lankatravel_db` was not used by the write-enabled test flow and remained at 5 users, 0 trips and 0 bookings. The disposable database was dropped and the Apache/MariaDB processes started for this test session were stopped after validation.
