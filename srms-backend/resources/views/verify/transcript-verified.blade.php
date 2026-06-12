<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document Verification - SRMS University</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, sans-serif; background: #f1f5f9; color: #172033; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px; }
        .panel { width: 100%; max-width: 760px; background: #fff; border: 1px solid #cbd5e1; border-radius: 10px; overflow: hidden; box-shadow: 0 20px 60px rgba(15, 23, 42, .15); }
        .header { background: #0f766e; color: #fff; padding: 30px; }
        .badge { display: inline-block; margin-top: 12px; padding: 7px 12px; border-radius: 999px; background: rgba(255,255,255,.16); font-size: 12px; font-weight: 700; letter-spacing: .6px; }
        .content { padding: 30px; }
        .grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
        .item { border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px; background: #f8fafc; }
        .label { font-size: 11px; text-transform: uppercase; color: #64748b; font-weight: 700; letter-spacing: .5px; }
        .value { margin-top: 5px; font-size: 15px; font-weight: 700; word-break: break-word; }
        .status { margin-top: 22px; border-left: 4px solid #0f766e; padding: 12px 16px; background: #ecfdf5; }
        .footer { padding: 18px 30px; background: #f8fafc; color: #64748b; font-size: 12px; }
        .actions { margin-top: 22px; }
        button { background: #0f766e; color: #fff; border: 0; border-radius: 8px; padding: 10px 16px; cursor: pointer; font-weight: 700; }
        @media (max-width: 640px) { .grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <main class="panel">
        <section class="header">
            <h1 style="margin: 0;">Verified Official Document</h1>
            <p style="margin: 8px 0 0;">This {{ str_replace('_', ' ', $details['document_type']) }} was issued by SRMS University.</p>
            <span class="badge">AUTHENTIC AND ACTIVE</span>
        </section>

        <section class="content">
            <div class="grid">
                <div class="item">
                    <div class="label">Student Name</div>
                    <div class="value">{{ $details['student']['name'] }}</div>
                </div>
                <div class="item">
                    <div class="label">Student ID</div>
                    <div class="value">{{ $details['student']['student_id'] }}</div>
                </div>
                <div class="item">
                    <div class="label">Department</div>
                    <div class="value">{{ $details['student']['department'] }}</div>
                </div>
                <div class="item">
                    <div class="label">Program</div>
                    <div class="value">{{ $details['student']['program'] }}</div>
                </div>
                <div class="item">
                    <div class="label">Student Status</div>
                    <div class="value">{{ ucfirst($details['student']['status']) }}</div>
                </div>
                <div class="item">
                    <div class="label">Verification Scans</div>
                    <div class="value">{{ $details['document']['scans'] }}</div>
                </div>
            </div>

            <div class="status">
                <strong>Issue Status:</strong> {{ ucfirst($details['document']['issue_status']) }}<br>
                <strong>Issued:</strong> {{ $details['document']['issued_date'] }}<br>
                <strong>Expires:</strong> {{ $details['document']['expires_date'] }}
            </div>

            <div class="actions">
                <button onclick="window.print()">Print Verification</button>
            </div>
        </section>

        <footer class="footer">
            Verified on {{ now()->format('F d, Y H:i') }}. Contact the Registrar Office if any detail does not match the presented document.
        </footer>
    </main>
</body>
</html>
