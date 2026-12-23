# Support Ticket Reply — Plan

1. Add `internal_note` to `support_tickets` and create `support_ticket_attachments`.
2. Add `SupportTicketAttachment` model and the `SupportTicket::attachments()` relation.
3. Add `SupportTicketReplyNotification` and its Persian email view.
4. Extend `UpdateSupportTicketRequest` with `internal_note` and attachment validation.
5. Update `Admin\SupportTicketController` to save notes, store attachments, send the reply email, serve admin downloads and include attachment counts in CSV export.
6. Add the public attachment download action with tracking code check.
7. Update admin ticket and public tracking views.
8. Add tests and docs.
