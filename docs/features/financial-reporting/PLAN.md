# Financial Reporting — Plan

1. Add date parsing and range logic to `Admin\ReportController`; add the `reports.export` route and CSV stream.
2. Add the report filter form and the financial CSV button to the report view; make month headings dynamic.
3. Add `from`/`to` filters, view fields, form inputs and preserved links to `Admin\AuditLogController` and its view.
4. Add `AdminAlerts::summary()` and show the badge in the admin sidebar; reuse its constants on the notifications page.
5. Add tests and docs.
