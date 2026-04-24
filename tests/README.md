Timeliner AJAX Tests

This directory contains lightweight WordPress integration tests for AJAX handlers.

- File: `tests/test-ajax-handlers.php`
- Base class: `WP_Ajax_UnitTestCase`
- Scope: nonce validation and basic error/success response contracts for `contact`, `subscribe`, and `likes`.

Run these tests inside a WordPress core test environment where the theme is active.
