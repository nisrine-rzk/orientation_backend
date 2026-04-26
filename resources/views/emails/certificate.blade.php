<!DOCTYPE html>
<html>
<head>
    <title>Votre Certificat de Réussite</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 10px;">
        <h2 style="color: #6366f1; text-align: center;">Félicitations {{ $certificate->user->name }} ! 🎉</h2>
        
        <p>Nous sommes très heureux de vous annoncer que vous avez passé avec succès la formation :</p>
        <h3 style="text-align: center; color: #333;">"{{ $certificate->formation->title }}"</h3>
        
        <p>Vous trouverez ci-joint votre certificat officiel de réussite au format PDF.</p>
        
        <p>Numéro de certificat : <strong>{{ $certificate->certificate_number }}</strong></p>
        <p>Date d'obtention : <strong>{{ $certificate->issued_at->format('d/m/Y') }}</strong></p>
        
        <br>
        <p>Merci pour votre engagement et votre confiance.</p>
        <p><em>L'équipe Orientation</em></p>
    </div>
</body>
</html>
