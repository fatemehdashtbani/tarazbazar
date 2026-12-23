# Admin Sidebar Badges — Spec

- `App\Support\AdminAlerts::summary()` returns:
  - `open_tickets`: open or in-review tickets without an admin reply.
  - `stale_tickets`: unanswered open tickets older than `STALE_TICKET_DAYS`.
  - `pending_testimonials`: testimonials that are neither approved nor rejected.
  - `expiring_stores`: Pro stores whose expiry is within `EXPIRY_WARNING_DAYS` or already passed.
  - `total`: stale tickets + expiring stores + pending testimonials (notifications badge).
- The admin sidebar shows red count badges:
  - “اعلان‌ها” → `total`, with a breakdown title.
  - “نظرات مشتریان” → `pending_testimonials`.
  - “تیکت‌های پشتیبانی” → `open_tickets`.
- The notifications page lists pending testimonials with approve/reject buttons and links to the full list.

## Tests

- `tests/Feature/Admin/AdminContentAndBillingExtrasTest.php`
