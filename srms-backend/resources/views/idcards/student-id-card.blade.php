<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Digital Student ID Card</title>
    <style>
        @page { margin: 8px; }
        body { font-family: "DejaVu Sans", sans-serif; color: #111827; font-size: 9px; }
        .cards { width: 100%; border-collapse: collapse; }
        .card { width: 323px; height: 204px; border-radius: 10px; overflow: hidden; border: 1px solid #cbd5e1; }
        .front { background: #0f766e; color: #fff; }
        .back { background: #f8fafc; color: #172033; }
        .pad { padding: 12px; }
        .topline { font-size: 10px; letter-spacing: 1px; font-weight: 800; opacity: .9; }
        .name { font-size: 18px; font-weight: 800; margin-top: 14px; line-height: 1.1; }
        .muted { opacity: .78; }
        .photo { width: 78px; height: 96px; background: rgba(255,255,255,.18); border: 2px solid rgba(255,255,255,.78); text-align: center; vertical-align: middle; font-size: 9px; }
        .qr { width: 96px; height: 96px; background: #fff; padding: 5px; text-align: center; }
        .label { color: #64748b; font-weight: 700; width: 90px; }
        .value { font-weight: 700; }
        .strip { height: 28px; background: #111827; margin: 12px -12px; }
        .micro { font-size: 7px; color: #64748b; line-height: 1.35; }
        .barcode { margin-top: 8px; height: 24px; background: repeating-linear-gradient(90deg, #111827 0, #111827 2px, #fff 2px, #fff 5px); border: 1px solid #cbd5e1; }
    </style>
</head>
<body>
    <table class="cards">
        <tr>
            <td>
                <div class="card front">
                    <div class="pad">
                        <table style="width: 100%; border-collapse: collapse;">
                            <tr>
                                <td>
                                    <div class="topline">SRMS UNIVERSITY</div>
                                    <div class="muted">Official Digital Student ID</div>
                                </td>
                                <td style="text-align: right; font-size: 20px; font-weight: 800;">SRMS</td>
                            </tr>
                        </table>

                        <table style="width: 100%; margin-top: 12px; border-collapse: collapse;">
                            <tr>
                                <td class="photo">PHOTO</td>
                                <td style="padding-left: 12px; vertical-align: top;">
                                    <div class="name">{{ $student->full_name }}</div>
                                    <div style="margin-top: 8px;">ID: {{ $profile?->student_id ?? str_pad((string) $student->id, 8, '0', STR_PAD_LEFT) }}</div>
                                    <div>{{ $profile?->program?->department?->name ?? 'N/A' }}</div>
                                    <div class="muted">Valid until {{ $validUntil->format('M d, Y') }}</div>
                                </td>
                                <td class="qr">{!! $qrCode !!}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </td>
            <td style="width: 12px;"></td>
            <td>
                <div class="card back">
                    <div class="pad">
                        <div class="topline" style="color: #0f766e;">VERIFICATION AND EMERGENCY INFORMATION</div>
                        <div class="strip"></div>

                        <table style="width: 100%; border-collapse: collapse;">
                            <tr>
                                <td class="label">Program</td>
                                <td class="value">{{ $profile?->program?->name ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <td class="label">Status</td>
                                <td class="value">{{ ucfirst($profile?->status ?? ($student->is_active ? 'active' : 'inactive')) }}</td>
                            </tr>
                            <tr>
                                <td class="label">Issued</td>
                                <td class="value">{{ $issueDate->format('M d, Y') }}</td>
                            </tr>
                            <tr>
                                <td class="label">Emergency</td>
                                <td class="value">{{ $profile?->emergency_contact ?? 'Registrar Office' }}</td>
                            </tr>
                        </table>

                        <div class="barcode"></div>
                        <p class="micro">
                            This card remains property of SRMS University. If found, return it to the Registrar Office.
                            Verify authenticity at: {{ $verificationUrl }}
                        </p>
                    </div>
                </div>
            </td>
        </tr>
    </table>
</body>
</html>
