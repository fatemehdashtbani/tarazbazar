<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <title>پاسخ تیم پشتیبانی</title>
</head>
<body style="font-family: Tahoma, Arial, sans-serif; direction: rtl; text-align: right; color: #1e293b; line-height: 1.9;">
    <p>سلام {{ $ticket->name }}،</p>
    <p>تیم پشتیبانی تراز بازار به تیکت شما با موضوع «{{ $ticket->subject }}» پاسخ داد:</p>
    <div style="background: #ecfdf5; border: 1px solid #a7f3d0; border-radius: 8px; padding: 14px; white-space: pre-line;">{{ $ticket->reply }}</div>
    <p>کد رهگیری تیکت: <strong dir="ltr">{{ $ticket->tracking_code }}</strong></p>
    <p>
        <a href="{{ $trackUrl }}" style="display: inline-block; padding: 10px 18px; background: #0f172a; color: #ffffff; text-decoration: none; border-radius: 8px;">
            مشاهده و پیگیری تیکت
        </a>
    </p>
    <p>تراز بازار</p>
</body>
</html>
