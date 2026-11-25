<?php

namespace App\Http\Controllers;

use App\Services\RomperMarquee\RomperMarqueeEmailService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class RomperMarqueeEmailController extends Controller
{
    public function index(RomperMarqueeEmailService $emails): View
    {
        return view('auth.admin.romper-marquee.email', [
            'contacts' => $emails->contacts(),
        ]);
    }

    public function preview(RomperMarqueeEmailService $emails): Response
    {
        return response($emails->renderHtml())
            ->header('Content-Type', 'text/html; charset=UTF-8');
    }

    public function send(Request $request, RomperMarqueeEmailService $emails): RedirectResponse
    {
        $validated = $request->validate([
            'to_ids' => 'required|array|min:1',
            'to_ids.*' => 'integer|exists:email_list,id',
            'subject' => 'required|string|max:255',
        ], [
            'to_ids.required' => 'Select at least one recipient.',
            'to_ids.min' => 'Select at least one recipient.',
        ]);

        $sent = $emails->send($validated['to_ids'], $validated['subject']);
        if ($sent === 0) {
            return back()->withInput()->withErrors(['to_ids' => 'Select at least one recipient.']);
        }

        return back()->with('sent', 'Sent to '.$sent.' recipient'.($sent === 1 ? '' : 's').'.');
    }
}
