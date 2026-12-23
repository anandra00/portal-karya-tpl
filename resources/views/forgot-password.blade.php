<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Atur Ulang Kata Sandi - Portal TRPL SV IPB</title>
  <style>
    body { font-family: "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif; margin:0; padding:0; background:#F6F5F0; color:#101B36; }
    .container { max-width:600px; margin:28px auto; background:#FFFFFF; border:1px solid #DCDAD1; border-radius:2px; padding:28px; }
    .header { padding-bottom:16px; border-bottom:2px solid #101B36; margin-bottom:20px; }
    .brand { font-size:18px; font-weight:700; color:#101B36; text-decoration:none; }
    .lead { margin:14px 0; font-size:15px; line-height:1.6; color:#101B36; }
    .btn { display:inline-block; padding:12px 22px; border-radius:2px; text-decoration:none; font-weight:600; background:#1E3A8A; color:#FFFFFF; }
    .muted { color:#4B5565; font-size:13px; line-height:1.5; word-break:break-all; }
    .footer { margin-top:24px; padding-top:16px; border-top:1px solid #DCDAD1; font-size:12px; color:#4B5565; }
  </style>
</head>
<body>
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#F6F5F0; width:100%;">
    <tr>
      <td align="center" style="padding:16px;">
        <div class="container">
          <div class="header">
            <a href="{{ route('home') }}" class="brand">Portal TRPL Sekolah Vokasi IPB</a>
          </div>
          <p class="lead">Halo {{ $name ?? 'Pengguna' }},</p>
          <p class="lead">
            Kami menerima permintaan untuk mengatur ulang kata sandi akun Anda. Tautan berikut hanya dapat dipakai satu kali dan berlaku selama <strong>{{ $expires ?? 60 }} menit</strong>.
          </p>
          <p style="margin:24px 0;">
            <a href="{{ $resetLink }}" class="btn">Atur Ulang Kata Sandi</a>
          </p>
          <p class="muted">
            Jika tombol di atas tidak berfungsi, salin tautan berikut ke peramban Anda:<br>
            <a href="{{ $resetLink }}" style="color:#1E3A8A;">{{ $resetLink }}</a>
          </p>
          <p class="muted">
            Abaikan email ini jika Anda tidak pernah meminta pengaturan ulang kata sandi.
          </p>
          <div class="footer">
            Tim Pengelola Portal TRPL, Sekolah Vokasi IPB University<br>
            {{ url('/') }}
          </div>
        </div>
      </td>
    </tr>
  </table>
</body>
</html>
