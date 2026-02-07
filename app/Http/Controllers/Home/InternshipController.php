<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;
use App\Http\Requests\InternshipApplicantRequest;
use App\Mail\InternshipApplicationNotification;
use App\Models\InternshipApplicant;
use App\Models\InternshipInfo;
use App\Models\Menu;
use App\Models\Pengaturan;
use App\Models\Tautan;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class InternshipController extends Controller
{
    public function __construct()
    {
        $this->view = "home.pages.internship.";
    }

    public function index()
    {
        $internshipInfos = InternshipInfo::all();
        $table_menu = Menu::all();
        $table_pengaturan = Pengaturan::first();
        $table_tautan = Tautan::all();

        return view($this->view . "index", compact('internshipInfos', 'table_menu', 'table_pengaturan', 'table_tautan'));
    }

    public function store(InternshipApplicantRequest $request)
    {
        // Suppress any PHP notices/warnings from corrupting JSON
        error_reporting(E_ERROR | E_PARSE);

        // Check if AJAX request
        $isAjax = $request->ajax() || $request->wantsJson();

        try {
            // Rate limiting - max 3 submissions per IP per hour
            $key = 'internship-submit:' . $request->ip();

            if (RateLimiter::tooManyAttempts($key, 3)) {
                $seconds = RateLimiter::availableIn($key);
                Log::warning('Rate limit exceeded for internship submission', [
                    'ip' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                ]);

                if ($isAjax) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Terlalu banyak percobaan. Silakan coba lagi dalam ' . ceil($seconds / 60) . ' menit.'
                    ], 429);
                }

                alert()->error('Terlalu Banyak Percobaan', 'Silakan coba lagi dalam ' . ceil($seconds / 60) . ' menit.');
                return redirect()->back();
            }

            RateLimiter::hit($key, 3600); // 1 hour decay

            // Honeypot check - if filled, it's a bot
            if (!empty($request->website)) {
                Log::warning('Honeypot triggered on internship form', [
                    'ip' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                ]);

                // Fake success to confuse bots
                if ($isAjax) {
                    return response()->json(['success' => true]);
                }
                alert()->success('Berhasil', 'Pendaftaran berhasil dikirim.');
                return redirect()->back();
            }

            // Secure file upload
            $file = $request->file('document');

            // Additional file validation
            if (!$this->isValidFile($file)) {
                if ($isAjax) {
                    return response()->json([
                        'success' => false,
                        'message' => 'File tidak valid atau terdeteksi berbahaya.'
                    ], 422);
                }
                alert()->error('Error', 'File tidak valid atau terdeteksi berbahaya.');
                return redirect()->back();
            }

            // Generate secure filename
            $fileName = Str::uuid() . '_' . time() . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs('internship_documents', $fileName, 'public');

            // Create applicant record
            $applicant = InternshipApplicant::create([
                'name' => $request->name,
                'nim' => $request->nim,
                'university' => $request->university,
                'major' => $request->major,
                'semester' => $request->semester,
                'email' => $request->email,
                'phone' => $request->phone,
                'skills' => $request->skills,
                'expected_skills' => $request->expected_skills,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'duration' => $request->duration,
                'document_path' => $filePath,
                'status' => 'pending',
                'ip_address' => $request->ip(),
                'user_agent' => substr($request->userAgent(), 0, 255),
            ]);

            // Send email notification to admin
            // Wrapped in try-catch so email failure doesn't block the application
            try {
                $adminEmail = env('ADMIN_INTERNSHIP_EMAIL');
                if ($adminEmail) {
                    Mail::to($adminEmail)->send(new InternshipApplicationNotification($applicant));
                    Log::info('Email notification sent to admin', ['email' => $adminEmail]);
                }
            } catch (\Exception $emailError) {
                // Log but don't fail the submission
                Log::error('Failed to send email notification', [
                    'error' => $emailError->getMessage(),
                    'applicant_id' => $applicant->id,
                ]);
            }

            // Log successful submission
            Log::info('Internship application submitted', [
                'email' => $request->email,
                'ip' => $request->ip(),
            ]);

            // Return JSON for AJAX or redirect for normal form
            if ($isAjax) {
                return response()->json([
                    'success' => true,
                    'message' => 'Pendaftaran berhasil dikirim!'
                ]);
            }

            session()->flash('internship_success', true);
            return redirect()->back();
        } catch (\Exception $e) {
            Log::error('Error submitting internship application', [
                'error' => $e->getMessage(),
                'ip' => $request->ip(),
            ]);

            if ($isAjax) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan. Silakan coba lagi.'
                ], 500);
            }

            alert()->error('Error', 'Terjadi kesalahan. Silakan coba lagi.');
            return redirect()->back();
        }
    }

    /**
     * Validate file for security
     */
    private function isValidFile($file): bool
    {
        if (!$file || !$file->isValid()) {
            return false;
        }

        // Check real MIME type (not just extension)
        $allowedMimes = [
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ];

        $realMime = $file->getMimeType();
        if (!in_array($realMime, $allowedMimes)) {
            Log::warning('Invalid file MIME type attempted', [
                'mime' => $realMime,
                'original_name' => $file->getClientOriginalName(),
            ]);
            return false;
        }

        // Check file content for malicious signatures
        $content = file_get_contents($file->getRealPath(), false, null, 0, 1024);

        // Check for PHP code injection
        if (preg_match('/<\?php|<\?=|<%|<script/i', $content)) {
            Log::warning('Malicious file content detected', [
                'original_name' => $file->getClientOriginalName(),
            ]);
            return false;
        }

        // Check for executable signatures
        $dangerousSignatures = [
            "\x4D\x5A", // EXE
            "\x50\x4B\x03\x04", // ZIP (could contain executables)
            "\x7F\x45\x4C\x46", // ELF (Linux executable)
        ];

        foreach ($dangerousSignatures as $signature) {
            if (strpos($content, $signature) === 0) {
                Log::warning('Dangerous file signature detected', [
                    'original_name' => $file->getClientOriginalName(),
                ]);
                return false;
            }
        }

        return true;
    }
}
