<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
</head>
<body style="background:#f3f4f6;padding:24px;font-family:Arial,Helvetica,sans-serif;">

  <div style="
        max-width:600px;
        margin:0 auto;
        background:#ffffff;
        border-radius:8px;
        padding:32px;
    ">

    <h1 style="font-size:22px;margin-bottom:16px;">
      Olá {{ $user->name }} 👋
    </h1>

    <p>
      Você <strong>{{ $contact['name'] }}</strong> acabou de se registrar no site tal...
    </p>

    <p style="
            background:#e5e7eb;
            padding:16px;
            border-radius:6px;
            margin:24px 0;
        ">
      Se não foi você que se cadastrou por favor desconsidere esse e-mail.
    </p>

    <p>
      Abraços,<br>
      Equipe {{ config('app.name') }}
    </p>

  </div>

</body>
</html>
