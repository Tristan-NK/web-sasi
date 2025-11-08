<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Confirmation d’inscription</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f6f9fc; padding: 20px;">
    <div style="background-color: white; border-radius: 8px; padding: 20px;">
        <h2>Bonjour {{ $nom }},</h2>
        <p>Merci pour votre inscription à la formation <strong>{{ $formation->titre }}</strong>.</p>
        <p>
            📅 Date : {{ \Carbon\Carbon::parse($formation->date_debut)->format('d/m/Y') }}
            @if($formation->date_fin)
                au {{ \Carbon\Carbon::parse($formation->date_fin)->format('d/m/Y') }}
            @endif
            <br>
            ⏳ Durée : {{ $formation->duree ?? 'Non précisée' }}
        </p>
        <p>Nous reviendrons vers vous très prochainement.</p>
        <p>— L’équipe SASI</p>
    </div>
</body>
</html>
