<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OutgoingController extends Controller
{
    /**
     * Display outgoing documents (sent by user's unit)
     * Shows all statuses: incoming, received, rejected, forwarded
     * Includes both originally sent documents and forwarded documents
     */
    public function index()
    {
        $user = Auth::user();

        // Get all units for dropdowns or selection in the view
        $units = Unit::all();

        if ($user->isAdmin()) {
            // Admin sees all documents
            $documents = Document::with(['senderUnit', 'receivingUnit'])
                ->orderBy('created_at', 'desc')
                ->get();
        } else {
            // Users see only documents sent by their unit
            // This includes:
            // - Documents originally created by their unit
            // - Documents forwarded by their unit to other units
            $documents = Document::with(['senderUnit', 'receivingUnit'])
                ->where('sender_unit_id', $user->unit_id)
                ->whereIn('status', ['incoming', 'received', 'rejected', 'forwarded'])
                ->orderBy('created_at', 'desc')
                ->get();
        }

        // Pass both documents and units to the view
        return view('outgoing.outgoing', compact('documents', 'units'));
    }
}