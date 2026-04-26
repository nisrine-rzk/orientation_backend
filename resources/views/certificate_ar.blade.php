<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="utf-8">
    <title>شهادة إتمام</title>
    <style>
        @page { size: A4 landscape; margin: 0; }
        body { font-family: 'DejaVu Sans', 'Arial', sans-serif; margin: 0; padding: 0; background-color: #fff; direction: rtl; text-align: center; }
        .certificate-wrapper { padding: 30px; height: 520px; }
        .certificate-container { border: 4px solid #2563eb; padding: 4px; height: 100%; }
        .inner-border { border: 2px solid #cbd5e1; padding: 40px; height: 94%; position: relative; }
        .watermark { position: absolute; top: 40%; right: 5%; width: 90%; font-size: 120px; color: #f1f5f9; font-weight: bold; z-index: -1; letter-spacing: 5px; opacity: 0.5; }
        .title { font-size: 44px; color: #1e3a8a; font-weight: bold; margin-top: 20px; margin-bottom: 20px; }
        .certify-text { font-size: 18px; color: #64748b; margin-bottom: 25px; }
        .user-name { font-size: 48px; color: #f97316; font-weight: bold; margin-bottom: 5px; }
        .line { width: 350px; height: 2px; background-color: #cbd5e1; margin: 0 auto 25px auto; }
        .completed-text { font-size: 18px; color: #475569; margin-bottom: 10px; }
        .course-title { font-size: 32px; color: #2563eb; font-weight: bold; margin-bottom: 15px; }
        .description { font-size: 14px; color: #64748b; max-width: 700px; margin: 0 auto 50px auto; line-height: 1.6; }
        .footer { position: absolute; bottom: 40px; left: 60px; right: 60px; }
        .footer-table { width: 100%; border-collapse: collapse; direction: rtl; }
        .signature-box { text-align: center; width: 35%; vertical-align: bottom; }
        .signature-line { border-top: 1px solid #475569; margin-bottom: 8px; }
        .signature-name { font-size: 16px; font-weight: bold; color: #1e293b; }
        .signature-title { font-size: 14px; color: #64748b; }
    </style>
</head>
<body>
    <div class="certificate-wrapper">
        <div class="certificate-container">
            <div class="inner-border">
                <div class="watermark">معتمد</div>
                <div class="title">شهادة إتمام</div>
                <div class="certify-text">تشهد منصة التوجيه بأن</div>
                <div class="user-name">{{ $user_name }}</div>
                <div class="line"></div>
                <div class="completed-text">قد أكمل(ت) بنجاح التقييم الخاص بدورة:</div>
                <div class="course-title">{{ $formation_title }}</div>
                <div class="description">
                    بحصوله(ا) على درجات النجاح في التقييم النهائي.<br>
                    لقد أظهر(ت) المهارات والمعرفة والتفاني اللازمين لإتقان المادة العلمية بنجاح.
                </div>
                <div class="footer">
                    <table class="footer-table">
                        <tr>
                            <td class="signature-box">
                                <div class="signature-line"></div>
                                <div class="signature-name">{{ $date }}</div>
                                <div class="signature-title">تاريخ الإصدار</div>
                            </td>
                            <td style="width: 30%;"></td>
                            <td class="signature-box">
                                <div class="signature-line"></div>
                                <div class="signature-name">Orientation+</div>
                                <div class="signature-title">مدير المنصة</div>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
