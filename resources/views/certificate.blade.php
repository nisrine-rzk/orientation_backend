<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Certificat de Réussite</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            text-align: center;
            padding: 50px;
            background-color: #f0f2f5;
        }
        .certificate-container {
            border: 15px solid #6366f1;
            background-color: white;
            padding: 40px;
            position: relative;
            box-shadow: 0 0 30px rgba(0,0,0,0.1);
        }
        .header {
            font-size: 40px;
            color: #1f2937;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 5px;
        }
        .sub-header {
            font-size: 20px;
            color: #6b7280;
            margin-bottom: 40px;
        }
        .user-name {
            font-size: 35px;
            color: #4f46e5;
            font-weight: bold;
            margin-bottom: 20px;
            border-bottom: 2px solid #e5e7eb;
            display: inline-block;
            padding-bottom: 5px;
        }
        .message {
            font-size: 18px;
            color: #374151;
            line-height: 1.6;
            margin-bottom: 40px;
        }
        .formation-title {
            font-size: 24px;
            font-weight: bold;
            color: #111827;
        }
        .footer {
            margin-top: 50px;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }
        .signature {
            text-align: center;
            width: 200px;
        }
        .signature-line {
            border-top: 1px solid #000;
            margin-top: 10px;
            padding-top: 5px;
        }
        .details {
            font-size: 12px;
            color: #9ca3af;
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <div class="certificate-container">
        <div class="header">Certificat de Réussite</div>
        <div class="sub-header">Décerné à</div>
        
        <div class="user-name">{{ $user_name }}</div>
        
        <div class="message">
            Pour avoir complété avec succès la formation<br>
            <span class="formation-title">{{ $formation_title }}</span><br>
            sur la plateforme <strong>Orientation & E-learning</strong>.
        </div>
        
        <div class="footer">
            <div class="signature">
                <div class="signature-line">Directeur de Formation</div>
            </div>
            <div class="date">
                Fait le {{ $date }}
            </div>
        </div>
        
        <div class="details">
            Numéro de certificat : {{ $certificate_number }}<br>
            Vérifiez l'authenticité sur notre site web.
        </div>
    </div>
</body>
</html>
