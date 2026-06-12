<?php

namespace App\Http\Controllers;

use App\Services\QRVerificationService;

class VerificationController extends Controller
{
    public function __construct(
        private QRVerificationService $verificationService,
    ) {}

    public function publicVerify(string $token)
    {
        $details = $this->verificationService->getVerificationDetails($token);

        if (! $details) {
            return view('verify.invalid-token');
        }

        return view('verify.transcript-verified', ['details' => $details]);
    }
}
