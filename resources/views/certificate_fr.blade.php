<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Certificat de Réussite</title>
    <style>
        @page { size: A4 landscape; margin: 0; }
        body { font-family: 'Helvetica', 'Arial', sans-serif; margin: 0; padding: 0; background-color: #fff; }
        .certificate-wrapper { padding: 30px; height: 520px; }
        .certificate-container { border: 4px solid #2563eb; padding: 4px; height: 100%; }
        .inner-border { border: 2px solid #cbd5e1; padding: 40px; height: 94%; position: relative; text-align: center; }
        .watermark { position: absolute; top: 40%; left: 5%; width: 90%; font-size: 120px; color: #f1f5f9; font-weight: bold; z-index: -1; text-transform: uppercase; letter-spacing: 15px; opacity: 0.5; }
        .title { font-size: 44px; color: #1e3a8a; font-weight: bold; margin-top: 20px; margin-bottom: 20px; text-transform: uppercase; }
        .certify-text { font-size: 16px; color: #64748b; margin-bottom: 25px; }
        .user-name { font-size: 48px; color: #f97316; font-weight: bold; margin-bottom: 5px; text-transform: uppercase; }
        .line { width: 350px; height: 2px; background-color: #cbd5e1; margin: 0 auto 25px auto; }
        .completed-text { font-size: 16px; color: #475569; margin-bottom: 10px; }
        .course-title { font-size: 32px; color: #2563eb; font-weight: bold; margin-bottom: 15px; }
        .description { font-size: 13px; color: #64748b; max-width: 700px; margin: 0 auto 50px auto; line-height: 1.6; }
        .footer { position: absolute; bottom: 40px; left: 60px; right: 60px; }
        .footer-table { width: 100%; border-collapse: collapse; }
        .signature-box { text-align: center; width: 35%; vertical-align: bottom; }
        .signature-line { border-top: 1px solid #475569; margin-bottom: 8px; }
        .signature-name { font-size: 14px; font-weight: bold; color: #1e293b; }
        .signature-title { font-size: 12px; color: #64748b; }
    </style>
</head>
<body>
    <div class="certificate-wrapper">
        <div class="certificate-container">
            <div class="inner-border">
                <div class="watermark">CERTIFIÉ</div>
                <div class="title">CERTIFICAT DE RÉUSSITE</div>
                <div class="certify-text">Ce certificat est fièrement décerné à</div>
                <div class="user-name">{{ $user_name }}</div>
                <div class="line"></div>
                <div class="completed-text">pour avoir complété avec succès la formation :</div>
                <div class="course-title">{{ $formation_title }}</div>
                <div class="description">
                    Avec une note satisfaisante à l'évaluation finale.<br>
                    Cette personne a démontré les compétences, les connaissances et la détermination nécessaires pour maîtriser le sujet.
                </div>
                <div class="footer">
                    <table class="footer-table">
                        <tr>
                            <td class="signature-box">
                                <div class="signature-line"></div>
                                <div class="signature-name">{{ $date }}</div>
                                <div class="signature-title">Date d'émission</div>
                            </td>
                            <td style="width: 30%;"></td>
                            <td class="signature-box">
                                <div class="signature-line"></div>
                                <div class="signature-name">Orientation+</div>
                                <div class="signature-title">Administrateur de la Plateforme</div>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
