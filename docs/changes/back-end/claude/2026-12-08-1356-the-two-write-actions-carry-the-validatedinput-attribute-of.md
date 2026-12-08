# The two write actions carry the ValidatedInput attribute of laravel-rust-strict; a test holds each write route to one marker with a reason

Date: 2026-12-08 13:56 +0300. Agent: claude.

- **What changed:** `TrustedDeviceController` store and destroy carry `#[ValidatedInput(reason:)]` of olgunozoktas/laravel-rust-strict. The package does not require it: PHP reads an attribute class only when code asks for it. `phpstan.neon` ignores only `attribute.notFound` for the two marker classes. `tests/Feature/RustStrictMarkersTest.php` lists the 2 write routes and asks each action for exactly one marker with a reason. The README section "With laravel-rust-strict" explains it.
- **The command:** `vendor/bin/pest tests/Feature/RustStrictMarkersTest.php`.
- **When to run it:** after you add, remove or rename a POST, PUT, PATCH or DELETE route of the package: update the route list in the test and the README table, and give the new action one marker with a reason (or a Form Request).
- **What it must never do:** never instantiate a marker (`newInstance()`) or `use` it outside an attribute: without laravel-rust-strict in the app, the class does not exist and that line fails.
