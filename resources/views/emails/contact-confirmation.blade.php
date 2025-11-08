<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmation de contact - SASI</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f9fafb; padding: 20px;">

    <div style="background-color: white; border-radius: 8px; padding: 20px; max-width: 600px; margin: auto;">
        <h2 style="color: #0f6fff;">Bonjour {{ $contactName ?? 'Utilisateur' }},</h2>
        <p>Nous avons bien reçu votre message. Merci d’avoir contacté <strong>SACI</strong>.</p>

        <p>Un membre de notre équipe vous répondra dans les plus brefs délais.</p>

        <p style="margin-top: 20px;">Cordialement,<br>L’équipe SACI</p>
    </div>

</body>
</html>
