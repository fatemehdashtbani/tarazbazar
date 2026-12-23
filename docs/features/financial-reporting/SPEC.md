# Financial Report Export, Date Filters and Sidebar Badge — Spec

## Financial report date filter

- `/admin/reports` accepts optional `from` and `to` dates (Gregorian `YYYY-MM-DD` from date inputs; Solar Hijri input is also parsed).
- Dates are inclusive; if `from` is after `to` they are swapped.
- Totals, plan-share sales and monthly series are limited to the selected period. The monthly list starts at the `from` month and ends at the `to` month; without `from` it shows the last 12 months; at most 24 months are listed.
- Store counts and plan percentages use current store data.
- Only paid subscription payments are counted.

## Financial report CSV

- “خروجی CSV گزارش مالی” downloads `financial-report-YYYY-MM-DD.csv` (UTF-8 with BOM) with the active date filters.
- Columns: section, title, value, description.
- Sections: summary (sales total, subscription total, store count), plan shares (sales, store count, percent), monthly sales and monthly subscription revenue.

## Audit log date filter

- `/admin/audit-logs` accepts `from` and `to` dates in addition to type and search.
- Filters are inclusive, combine with the other filters, stay in pagination links and in tab links, and can be cleared with “پاک کردن”.
- Invalid dates are ignored.

## Sidebar notification badge

- The “اعلان‌ها” sidebar item shows a red count badge with the sum of:
  - open or in-review tickets older than 3 days with no reply;
  - Pro stores expiring within 30 days or already expired.
- The badge title shows the two counts separately.
- The badge is hidden when the count is zero.
- `AdminAlerts` is shared by the sidebar and the notifications page.

## Tests

- `tests/Feature/Admin/AdminContentAndBillingExtrasTest.php`.
