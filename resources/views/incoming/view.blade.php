@extends('layouts.app')

@section('header')
<div class="bg-white border-b">
    <div class="max-w-7xl mx-auto px-6 py-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-gray-900">
                    Document Details
                </h1>
            </div>
            <a href="{{ route('incoming.index') }}" 
               class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition text-sm font-semibold">
                ← Back to Documents
            </a>
        </div>
    </div>
</div>
@endsection

@section('content')
<div class="max-w-4xl mx-auto py-8 px-6">
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        
        <!-- Document Header -->
        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 px-8 py-6 border-b">
            <div class="flex items-start justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">
                        {{ $document->title }}
                    </h2>
                    <p class="text-sm text-gray-600">
                        Document #{{ $document->document_number }}
                    </p>
                </div>
                <div>
                    @if($document->status == 'incoming')
                        <span class="px-4 py-2 rounded-full bg-yellow-100 text-yellow-800 text-sm font-semibold">
                            Pending
                        </span>
                    @elseif($document->status == 'received')
                        <span class="px-4 py-2 rounded-full bg-green-100 text-green-800 text-sm font-semibold">
                            Received
                        </span>
                    @else
                        <span class="px-4 py-2 rounded-full bg-gray-100 text-gray-800 text-sm font-semibold">
                            {{ ucfirst($document->status) }}
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Document Details -->
        <div class="px-8 py-6 space-y-6">
            
            <!-- Document Type -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Document Type</label>
                    <div class="px-4 py-3 bg-gray-50 rounded-lg border border-gray-200">
                        <span class="text-gray-900 font-medium">{{ $document->document_type }}</span>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Date Created</label>
                    <div class="px-4 py-3 bg-gray-50 rounded-lg border border-gray-200">
                        <span class="text-gray-900 font-medium">{{ $document->created_at->format('F d, Y h:i A') }}</span>
                    </div>
                </div>
            </div>

            <!-- Sender and Receiver -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Sender Unit</label>
                    <div class="px-4 py-3 bg-blue-50 rounded-lg border border-blue-200">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                            </svg>
                            <span class="text-blue-900 font-semibold">{{ $document->senderUnit->name ?? 'N/A' }}</span>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Receiving Unit</label>
                    <div class="px-4 py-3 bg-green-50 rounded-lg border border-green-200">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7l-4-4m0 0L8 7m4-4v12m0 6h.01M12 19a2 2 0 100-4 2 2 0 000 4z"/>
                            </svg>
                            <span class="text-green-900 font-semibold">{{ $document->receivingUnit->name ?? 'N/A' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- File Information -->
            @if($document->file_path)
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Attached File</label>
                <div class="px-4 py-4 bg-gray-50 rounded-lg border border-gray-200">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ basename($document->file_path) }}</p>
                                <p class="text-xs text-gray-500">Uploaded file</p>
                            </div>
                        </div>
                        <a href="{{ route('documents.download', ['id' => $document->id]) }}" 
                           class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition text-sm font-semibold">
                            Download
                        </a>
                    </div>
                </div>
            </div>
            @else
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Attached File</label>
                <div class="px-4 py-4 bg-gray-50 rounded-lg border border-gray-200 text-center text-gray-500">
                    No file attached
                </div>
            </div>
            @endif

        </div>

        <!-- Actions Footer -->
        <div class="px-8 py-4 bg-gray-50 border-t flex justify-between items-center">
            <a href="{{ route('incoming.index') }}" 
               class="px-4 py-2 text-gray-700 hover:text-gray-900 transition text-sm font-semibold">
                ← Back to List
            </a>
            
            @if($document->receiving_unit_id == auth()->user()->unit_id && $document->status == 'incoming')
            <form action="{{ route('documents.receive', ['id' => $document->id]) }}" method="POST">
                @csrf
                <button 
                    onclick="return confirm('Mark this document as received?')"
                    class="px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition text-sm font-semibold">
                    Mark as Received
                </button>
            </form>
            @endif
        </div>

    </div>
</div>
@endsection