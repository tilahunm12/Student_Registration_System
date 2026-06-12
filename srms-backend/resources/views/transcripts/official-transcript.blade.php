<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Official Academic Transcript</title>
    <style>
        @page { margin: 28px; }
        body { font-family: "DejaVu Sans", sans-serif; color: #172033; font-size: 11px; line-height: 1.45; }
        .watermark { position: fixed; top: 42%; left: 7%; width: 86%; text-align: center; font-size: 58px; font-weight: 800; color: rgba(31, 41, 55, 0.08); transform: rotate(-28deg); z-index: -1; }
        .header { border-bottom: 4px solid #0f766e; padding-bottom: 14px; margin-bottom: 18px; }
        .brand-table, .info-table, .summary-table, .footer-table { width: 100%; border-collapse: collapse; }
        .seal { width: 72px; height: 72px; border-radius: 50%; background: #0f766e; color: #fff; text-align: center; font-size: 22px; font-weight: 800; line-height: 72px; }
        .university { font-size: 24px; font-weight: 800; letter-spacing: .5px; color: #0f172a; }
        .subtitle { color: #475569; font-size: 12px; margin-top: 2px; }
        .title { text-align: right; font-size: 18px; font-weight: 800; color: #b91c1c; letter-spacing: 1px; }
        .box { border: 1px solid #cbd5e1; border-radius: 6px; padding: 12px; margin-bottom: 16px; background: #f8fafc; }
        .section-title { background: #0f172a; color: #fff; font-weight: 700; padding: 8px 10px; margin: 16px 0 0; }
        .label { color: #475569; font-weight: 700; width: 120px; }
        .value { color: #111827; font-weight: 600; }
        .photo { width: 92px; height: 112px; border: 2px solid #94a3b8; background: #e2e8f0; text-align: center; color: #64748b; font-size: 10px; vertical-align: middle; }
        table.grades { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        table.grades th { background: #e2e8f0; color: #0f172a; border: 1px solid #cbd5e1; padding: 7px; text-align: left; }
        table.grades td { border: 1px solid #cbd5e1; padding: 7px; }
        .right { text-align: right; }
        .center { text-align: center; }
        .gpa { background: #ecfeff; border: 1px solid #67e8f9; padding: 10px; margin-top: 8px; font-weight: 700; }
        .qr-box { border: 1px solid #cbd5e1; padding: 12px; margin-top: 18px; background: #fff; }
        .qr { width: 140px; text-align: center; }
        .small { color: #64748b; font-size: 9px; word-break: break-all; }
        .signature { height: 58px; border-bottom: 1px solid #111827; margin: 0 36px 6px; }
        .footer-note { margin-top: 14px; color: #64748b; font-size: 9px; text-align: center; }
    </style>
</head>
<body>
    <div class="watermark">OFFICIAL TRANSCRIPT</div>

    <div class="header">
        <table class="brand-table">
            <tr>
                <td style="width: 86px;"><div class="seal">SRMS</div></td>
                <td>
                    <div class="university">SRMS University</div>
                    <div class="subtitle">Office of the Registrar | Student Registration Management System</div>
                    <div class="subtitle">Official academic record generated from approved registrar data</div>
                </td>
                <td class="title">OFFICIAL<br>TRANSCRIPT</td>
            </tr>
        </table>
    </div>

    <div class="box">
        <table class="info-table">
            <tr>
                <td class="photo" rowspan="6">STUDENT<br>PHOTO</td>
                <td class="label">Full Name</td>
                <td class="value">{{ $student->full_name }}</td>
                <td class="label">Student ID</td>
                <td class="value">{{ $profile?->student_id ?? str_pad((string) $student->id, 8, '0', STR_PAD_LEFT) }}</td>
            </tr>
            <tr>
                <td class="label">Email</td>
                <td>{{ $student->email }}</td>
                <td class="label">Status</td>
                <td>{{ ucfirst($profile?->status ?? ($student->is_active ? 'active' : 'inactive')) }}</td>
            </tr>
            <tr>
                <td class="label">Department</td>
                <td>{{ $profile?->program?->department?->name ?? 'N/A' }}</td>
                <td class="label">Program</td>
                <td>{{ $profile?->program?->name ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td class="label">Enrollment</td>
                <td>{{ $profile?->enrollment_year ?? 'N/A' }}</td>
                <td class="label">Current Year</td>
                <td>{{ $profile?->current_year ?? 'N/A' }}</td>
            </tr>
        </table>
    </div>

    @forelse ($transcript as $semester)
        <div class="section-title">{{ $semester['semester_name'] }} | Academic Year: {{ $semester['year'] ?? 'N/A' }}</div>
        <table class="grades">
            <thead>
                <tr>
                    <th style="width: 16%;">Course Code</th>
                    <th>Course Title</th>
                    <th class="center" style="width: 11%;">Credits</th>
                    <th class="center" style="width: 11%;">Grade</th>
                    <th class="center" style="width: 12%;">Points</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($semester['grades'] as $grade)
                    <tr>
                        <td>{{ $grade['course_code'] }}</td>
                        <td>{{ $grade['course_title'] }}</td>
                        <td class="center">{{ $grade['credit_hours'] }}</td>
                        <td class="center">{{ $grade['grade_letter'] ?? 'N/A' }}</td>
                        <td class="center">{{ $grade['grade_point'] ?? 'N/A' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="gpa">
            Semester Credit Hours: {{ $semester['semester_credit_hours'] }}
            <span style="float: right;">Semester GPA: {{ number_format((float) $semester['semester_gpa'], 2) }}</span>
        </div>
    @empty
        <div class="box">No approved, published academic results are available for this student yet.</div>
    @endforelse

    <table class="summary-table" style="margin-top: 18px;">
        <tr>
            <td class="box">
                <strong>Total Credit Hours:</strong> {{ $cumulativeGpa['total_credit_hours'] }}<br>
                <strong>Graded Courses:</strong> {{ $cumulativeGpa['graded_courses'] }}
            </td>
            <td class="box right">
                <span style="font-size: 12px; color: #475569;">Cumulative GPA</span><br>
                <span style="font-size: 28px; font-weight: 800; color: #0f766e;">{{ number_format((float) $cumulativeGpa['gpa'], 2) }}</span>
            </td>
        </tr>
    </table>

    <table class="qr-box">
        <tr>
            <td class="qr">{!! $qrCode !!}</td>
            <td>
                <strong>Digital Verification</strong><br>
                Scan this QR code to verify transcript authenticity, issue status, and expiration.<br><br>
                <span class="small">{{ $verificationUrl }}</span><br>
                <span class="small">Token: {{ substr($verification->verification_token, 0, 18) }}...</span>
            </td>
            <td class="right">
                <strong>Issued:</strong> {{ $issueDate->format('F d, Y') }}<br>
                <strong>Expires:</strong> {{ $verification->expires_at->format('F d, Y') }}
            </td>
        </tr>
    </table>

    <table class="footer-table" style="margin-top: 32px;">
        <tr>
            <td class="center">
                <div class="signature"></div>
                Registrar Signature
            </td>
            <td class="center">
                <div class="signature"></div>
                University Seal
            </td>
        </tr>
    </table>

    <div class="footer-note">
        This document is valid only when verified through the QR code or public verification URL.
    </div>
</body>
</html>
