<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Certificate;
use App\Models\EventCheckin;
use App\Models\EventRegistration;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CertificateController extends Controller
{
    /**
     * Generate certificate for a user.
     */
    public function generate(Event $event)
    {
        // Check if user is registered and checked in
        $registration = EventRegistration::where('event_id', $event->id)
            ->where('attendee_id', Auth::id())
            ->whereIn('status', ['confirmed', 'registered'])
            ->first();

        if (!$registration) {
            return redirect()->back()
                ->with('error', 'You must be registered for this event to receive a certificate.');
        }

        $checkin = EventCheckin::where('event_id', $event->id)
            ->where('attendee_id', Auth::id())
            ->first();

        if (!$checkin) {
            return redirect()->back()
                ->with('error', 'You must be checked in to the event to receive a certificate.');
        }

        // Check if certificate already exists
        $certificate = Certificate::where('event_id', $event->id)
            ->where('user_id', Auth::id())
            ->first();

        if ($certificate) {
            return redirect()->route('certificates.show', $certificate);
        }

        // Generate certificate
        $certificateNumber = 'CERT-' . strtoupper(uniqid());
        $certificate = Certificate::create([
            'event_id' => $event->id,
            'user_id' => Auth::id(),
            'certificate_number' => $certificateNumber,
            'issued_at' => now(),
        ]);

        return redirect()->route('certificates.show', $certificate)
            ->with('success', 'Certificate generated successfully!');
    }

    /**
     * Redirect attendee to their certificate for the event if one exists.
     */
    public function myCertificate(Event $event)
    {
        $certificate = Certificate::where('event_id', $event->id)
            ->where('user_id', Auth::id())
            ->first();

        if ($certificate) {
            return redirect()->route('certificates.show', $certificate);
        }

        return redirect()->back()->with('error', 'No certificate found for you for this event. If you are checked in, you can generate one.');
    }

    /**
     * Organizer: generate certificate for a specific attendee (must be registered & checked-in)
     */
    public function generateForUser(Event $event, int $userId)
    {
        // Only organizer or admin can generate for arbitrary attendees
        $this->authorize('update', $event);

        $registration = EventRegistration::where('event_id', $event->id)
            ->where('attendee_id', $userId)
            ->whereIn('status', ['confirmed', 'registered'])
            ->first();

        if (!$registration) {
            return redirect()->back()->with('error', 'Attendee is not registered for this event.');
        }

        $checkin = EventCheckin::where('event_id', $event->id)
            ->where('attendee_id', $userId)
            ->first();

        if (!$checkin) {
            return redirect()->back()->with('error', 'Attendee is not checked in for this event.');
        }

        $certificate = Certificate::where('event_id', $event->id)
            ->where('user_id', $userId)
            ->first();

        if ($certificate) {
            return redirect()->back()->with('info', 'Certificate already exists for this attendee.');
        }

        $certificateNumber = 'CERT-' . strtoupper(uniqid());
        Certificate::create([
            'event_id' => $event->id,
            'user_id' => $userId,
            'certificate_number' => $certificateNumber,
            'issued_at' => now(),
        ]);

        return redirect()->route('certificates.list', $event)->with('success', 'Certificate generated for attendee.');
    }

    /**
     * List all certificates that belong to the authenticated user.
     */
    public function mine()
    {
        $certificates = Certificate::where('user_id', Auth::id())
            ->with('event')
            ->orderBy('issued_at', 'desc')
            ->paginate(20);

        return view('certificates.mine', compact('certificates'));
    }

    /**
     * Display the certificate.
     */
    public function show(Certificate $certificate)
    {
        $this->authorize('view', $certificate);

        $certificate->load(['event', 'user']);

        return view('certificates.show', compact('certificate'));
    }

    /**
     * List all certificates for an event (organizer view).
     */
    public function listByEvent(Event $event)
    {
        $this->authorize('update', $event);

        $certificates = Certificate::where('event_id', $event->id)
            ->with('user')
            ->orderBy('issued_at', 'desc')
            ->paginate(20);

        // Determine eligible checked-in attendees without certificates
        $checkedInIds = EventCheckin::where('event_id', $event->id)->pluck('attendee_id')->toArray();
        $existing = Certificate::where('event_id', $event->id)->pluck('user_id')->toArray();

        $eligibleAttendees = \App\Models\User::whereIn('id', $checkedInIds)
            ->whereNotIn('id', $existing)
            ->get();

        return view('certificates.list', compact('event', 'certificates', 'eligibleAttendees'));
    }

    /**
     * Download the certificate as an HTML file for printing or saving.
     */
    public function download(Certificate $certificate)
    {
        $this->authorize('view', $certificate);
        $certificate->load(['event', 'user']);

        $html = view('certificates.show', compact('certificate'))->render();

        return response($html, 200, [
            'Content-Type' => 'text/html',
            'Content-Disposition' => 'attachment; filename="certificate-' . $certificate->certificate_number . '.html"',
        ]);
    }
}
