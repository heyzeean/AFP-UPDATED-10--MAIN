<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\DocumentForwardHistory;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Filesystem\FilesystemAdapter;

class DocumentController extends Controller
{
    /**
     * Get the next document number for auto-increment
     */
    public function getNextDocumentNumber()
    {
        /** @var User $user */
        $user = Auth::user();

        try {
            if (!$user->unit_id) {
                Log::warning('User attempting to get document number without unit assignment', [
                    'user_id' => $user->id,
                    'user_email' => $user->email
                ]);

                return response()->json([
                    'error' => 'User is not assigned to a unit',
                    'message' => 'Please contact your administrator to assign you to a unit.'
                ], 400);
            }

            /** @var Unit|null $unit */
            $unit = Unit::find($user->unit_id);

            if (!$unit) {
                return response()->json([
                    'error' => 'Unit not found',
                    'message' => 'The assigned unit no longer exists.'
                ], 400);
            }

            $year = now()->year;

            /** @var Document|null $lastDocument */
            $lastDocument = Document::where('sender_unit_id', $user->unit_id)
                ->whereYear('created_at', $year)
                ->orderBy('id', 'desc')
                ->first();

            $nextNumber = 1;

            if ($lastDocument && $lastDocument->document_number) {
                preg_match('/\d+$/', $lastDocument->document_number, $matches);
                $lastNumber = isset($matches[0]) ? (int)$matches[0] : 0;
                $nextNumber = $lastNumber + 1;
            }

            $unitCode = strtoupper(substr($unit->name, 0, 4)) ?: 'UNIT';
            $documentNumber = sprintf('%s-%s-%03d', $unitCode, $year, $nextNumber);

            return response()->json([
                'success' => true,
                'document_number' => $documentNumber
            ]);

        } catch (\Exception $e) {
            Log::error('Error generating document number: ' . $e->getMessage(), [
                'user_id' => $user->id,
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'error' => 'Failed to generate document number',
                'message' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }

    /**
     * Show the form for creating a new document
     */
    public function create()
    {
        /** @var User $user */
        $user = Auth::user();

        $units = Unit::visibleToUser($user);

        return view('documents.create', compact('units'));
    }

    /**
     * Store a new document
     */
    public function store(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$user->unit_id) {
            return back()->withErrors(['error' => 'You are not assigned to a unit.']);
        }

        $request->validate([
            'document_number' => 'required|unique:documents,document_number',
            'title' => 'required|string|max:255',
            'receiving_unit_id' => [
                'required',
                'exists:units,id',
                function ($attribute, $value, $fail) use ($user) {
                    if (!$user->isAdmin() && $value == Unit::ADMIN_UNIT_ID) {
                        $fail('You cannot send documents to this unit.');
                    }
                    if ($value == $user->unit_id) {
                        $fail('You cannot send a document to your own unit.');
                    }
                },
            ],
            'document_type' => 'required|string|max:255',
            'file' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
        ]);

        $filePath = null;
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('documents', $fileName, 'public');
        }

        Document::create([
            'document_number' => $request->document_number,
            'title' => $request->title,
            'document_type' => $request->document_type,
            'sender_unit_id' => $user->unit_id,
            'receiving_unit_id' => $request->receiving_unit_id,
            'file_path' => $filePath,
            'status' => 'incoming',
            'created_by' => $user->id, // NEW: Track who created it
        ]);

        return redirect()->route('incoming.index')
            ->with('success', 'Document sent successfully!');
    }

    /**
     * Mark document as received
     */
    public function receive(int $id)
    {
        /** @var User $user */
        $user = Auth::user();

        /** @var Document $document */
        $document = Document::findOrFail($id);

        if ($document->receiving_unit_id !== $user->unit_id && !$user->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        if ($document->status !== 'incoming') {
            return back()->with('error', 'Document cannot be received. Current status: ' . $document->status);
        }

        $document->update([
            'status' => 'received',
            'received_at' => now(),
            'received_by' => $user->id,
        ]);

        return back()->with('success', 'Document marked as received!');
    }

    /**
     * Mark document as rejected
     */
    public function reject(Request $request, int $id)
    {
        /** @var User $user */
        $user = Auth::user();

        /** @var Document $document */
        $document = Document::findOrFail($id);

        if ($document->receiving_unit_id !== $user->unit_id && !$user->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        if ($document->status !== 'incoming') {
            return back()->with('error', 'Document cannot be rejected. Current status: ' . $document->status);
        }

        // Validate rejection reason if provided in request
        $rejectionReason = $request->input('rejection_reason');

        $document->update([
            'status' => 'rejected',
            'rejected_at' => now(),
            'rejected_by' => $user->id,
            'rejection_reason' => $rejectionReason, // NEW: Store rejection reason
        ]);

        return back()->with('success', 'Document rejected successfully!');
    }

    /**
     * Forward document to another unit
     * UPDATED: Now uses forwarding history instead of creating new documents
     */
    public function forward(Request $request, int $id)
    {
        /** @var User $user */
        $user = Auth::user();

        $request->validate([
            'forward_to_unit_id' => 'required|exists:units,id',
            'notes' => 'nullable|string',
        ]);

        /** @var Document $document */
        $document = Document::findOrFail($id);

        if ($document->receiving_unit_id !== $user->unit_id && !$user->isAdmin()) {
            return redirect()->back()->with('error', 'You are not authorized to forward this document.');
        }

        if ($document->status !== 'received') {
            return back()->with('error', 'Only received documents can be forwarded.');
        }

        if ($request->forward_to_unit_id == $user->unit_id) {
            return back()->with('error', 'You cannot forward a document to your own unit.');
        }

        try {
            DB::beginTransaction();

            // Create forwarding history record
            DocumentForwardHistory::create([
                'document_id' => $document->id,
                'from_unit_id' => $user->unit_id,
                'to_unit_id' => $request->forward_to_unit_id,
                'forwarded_by_user_id' => $user->id,
                'notes' => $request->notes,
            ]);

            // Update document to reflect new receiving unit and status
            $document->update([
                'receiving_unit_id' => $request->forward_to_unit_id,
                'status' => 'incoming', // Reset to incoming for new recipient
                'forwarded_by' => $user->id,
                'forwarded_at' => now(),
            ]);

            DB::commit();

            return redirect()->back()->with('success', 'Document forwarded successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Error forwarding document: ' . $e->getMessage(), [
                'document_id' => $id,
                'user_id' => $user->id,
                'trace' => $e->getTraceAsString()
            ]);

            return back()->with('error', 'Failed to forward document. Please try again.');
        }
    }

    /**
     * View document details
     */
    public function view(int $id)
    {
        /** @var User $user */
        $user = Auth::user();

        /** @var Document $document */
        $document = Document::with([
            'senderUnit',
            'receivingUnit',
            'creator',
            'receivedBy',
            'rejectedBy',
            'forwardHistory.fromUnit',
            'forwardHistory.toUnit',
            'forwardHistory.forwardedBy'
        ])->findOrFail($id);

        if (!$user->isAdmin() &&
            $document->sender_unit_id !== $user->unit_id &&
            $document->receiving_unit_id !== $user->unit_id) {
            abort(403, 'You do not have access to view this document.');
        }

        return view('incoming.view', compact('document'));
    }

    /**
     * Download document file
     */
    public function download(int $id)
    {
        /** @var User $user */
        $user = Auth::user();

        /** @var Document $document */
        $document = Document::findOrFail($id);

        if (!$user->isAdmin() &&
            $document->sender_unit_id !== $user->unit_id &&
            $document->receiving_unit_id !== $user->unit_id) {
            abort(403, 'You do not have access to download this document.');
        }

        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk('public');

        if (!$document->file_path || !$disk->exists($document->file_path)) {
            abort(404, 'File not found.');
        }

        return $disk->download($document->file_path);
    }
}