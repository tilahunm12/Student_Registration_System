<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invalid Verification - SRMS University</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, sans-serif; background: #fff1f2; color: #172033; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px; }
        .panel { width: 100%; max-width: 560px; background: #fff; border: 1px solid #fecdd3; border-radius: 10px; overflow: hidden; box-shadow: 0 20px 60px rgba(127, 29, 29, .16); }
        .header { background: #be123c; color: #fff; padding: 30px; }
        .content { padding: 30px; }
        .message { background: #fff1f2; border: 1px solid #fecdd3; color: #9f1239; border-radius: 8px; padding: 16px; font-weight: 700; }
        li { margin: 10px 0; }
        .footer { padding: 18px 30px; background: #fff7f7; color: #64748b; font-size: 12px; }
    </style>
</head>
<body>
    <main class="panel">
        <section class="header">
            <h1 style="margin: 0;">Verification Failed</h1>
            <p style="margin: 8px 0 0;">This document could not be verified.</p>
        </section>
        <section class="content">
            <div class="message">The token is invalid, expired, revoked, or does not match an active official document.</div>
            <ul>
                <li>The verification token may have expired.</li>
                <li>The document may have been regenerated and the old token revoked.</li>
                <li>The QR code or URL may have been altered.</li>
            </ul>
        </section>
        <footer class="footer">Please contact the Registrar Office for manual verification.</footer>
    </main>
</body>
</html>
