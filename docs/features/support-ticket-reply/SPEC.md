# Support Ticket Reply Email, Attachments and Internal Notes — Spec

## Reply email

- When an admin saves a new or changed reply and the ticket has an email address, the app sends `SupportTicketReplyNotification` by email.
- The email shows the sender name, subject, reply text, tracking code and a link to the public tracking page.
- Editing only the status or internal note does not send an email.
- Adding an attachment to a ticket that already has a reply sends the email again with all current attachments.

## Attachments

- The admin ticket form accepts up to 5 files per save; each file must be at most 5 MB and one of: jpg, jpeg, png, pdf, txt, zip, doc, docx.
- Files are stored on the private `local` disk under `support-tickets/{ticket id}` and recorded in `support_ticket_attachments` with original name, path, MIME type, size and uploader.
- Admins can download attachments from the ticket page (`admin.support-tickets.attachments.download`).
- Users can download reply attachments from the tracking page with the ticket tracking code (`support.track.attachment`); a wrong or missing code returns `404`.
- Reply attachments are attached to the reply email.
- Ticket CSV export includes an attachment count column.

## Internal notes

- Admin ticket page has an optional internal note field (`support_tickets.internal_note`).
- Internal notes are visible only on the admin ticket page.
- Internal notes are not shown on the public tracking page and are not included in the reply email.

## Tests

- `tests/Feature/Admin/AdminContentAndBillingExtrasTest.php`.
