<!DOCTYPE html>
<html lang="ar" dir="rtl">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
  </head>
  <body dir="rtl" style="margin:0; padding:24px 12px; background:#f4f5f7; font-family:Tahoma, Arial, sans-serif; color:#22303c;">
    <table role="presentation" dir="rtl" align="center" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px; margin:0 auto; background:#ffffff; border:1px solid #e3e6ea; border-radius:8px;">
      <tr>
        <td colspan="2" style="padding:20px 24px; border-bottom:1px solid #e3e6ea; font-size:18px; font-weight:bold; text-align:right;">
          استفسار جديد من صفحة التواصل - EduMentra
        </td>
      </tr>
      @foreach ($details as $label => $value)
        <tr>
          <td width="35%" style="padding:12px 24px; border-bottom:1px solid #eef0f2; font-size:14px; color:#5d6b78; text-align:right; vertical-align:top;">{{ $label }}</td>
          <td style="padding:12px 24px; border-bottom:1px solid #eef0f2; font-size:15px; text-align:right; vertical-align:top; word-break:break-word;"><bdi>{{ $value }}</bdi></td>
        </tr>
      @endforeach
      <tr>
        <td colspan="2" style="padding:16px 24px 24px; text-align:right;">
          <div style="margin-bottom:8px; font-size:14px; color:#5d6b78;">الرسالة</div>
          <div dir="auto" style="font-size:15px; line-height:1.8; word-break:break-word;">{!! nl2br(e($contact->message)) !!}</div>
        </td>
      </tr>
    </table>
  </body>
</html>
