@extends('layouts.app')

@section('header')
<div class="bg-white border-b">
    <div class="max-w-7xl mx-auto px-6 py-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-gray-900">
                    Received Documents
                </h1>
            </div>
        </div>
    </div>
</div>
@endsection

@section('content')

<!-- CENTER WRAPPER -->
<div class="flex justify-center w-full py-6">

    <!-- CARD -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 w-full max-w-7xl">

        <!-- Table Wrapper -->
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-gray-700 border-collapse">

                <!-- Table Head -->
                <thead class="bg-gray-50 border-b border-gray-200 text-gray-600 uppercase text-xs tracking-wider">
                    <tr>
                        <th class="px-6 py-4 text-center">#</th>
                        <th class="px-6 py-4 text-left">Document No.</th>
                        <th class="px-6 py-4 text-center">Document Title</th>
                        <th class="px-6 py-4 text-center">Sender Unit</th>
                        <th class="px-6 py-4 text-center">Type</th>
                        <th class="px-6 py-4 text-center">Receiving Unit</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-center">Date</th>
                        <th class="px-6 py-4 text-center">Actions</th>
                    </tr>
                </thead>

                <!-- Table Body -->
                <tbody class="divide-y divide-gray-100">

                    @forelse ($documents as $document)
                        <tr class="hover:bg-gray-50 transition">

                            <!-- # -->
                            <td class="px-6 py-4 font-medium text-gray-800 text-center">
                                {{ $loop->iteration }}
                            </td>

                            <!-- Document No. -->
                            <td class="px-6 py-4 font-semibold text-gray-900 text-left">
                                {{ $document->document_number }}
                            </td>

                            <!-- Document Title -->
                            <td class="px-6 py-4 text-center">
                                {{ $document->title }}
                            </td>

                            <!-- Sender Unit -->
                            <td class="px-6 py-4 text-center">
                                {{ $document->senderUnit->name ?? '-' }}
                            </td>

                            <!-- Type -->
                            <td class="px-6 py-4 text-center">
                                <span class="px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-semibold">
                                    {{ $document->document_type }}
                                </span>
                            </td>

                            <!-- Receiving Unit -->
                            <td class="px-6 py-4 text-center">
                                {{ $document->receivingUnit->name ?? '-' }}
                            </td>

                            <!-- Status -->
                            <td class="px-6 py-4 text-center">
                                <span class="px-3 py-1 rounded-full bg-green-50 text-green-700 text-xs font-semibold">
                                    Received
                                </span>
                            </td>

                            <!-- Date -->
                            <td class="px-6 py-4 text-gray-600 text-center">
                                {{ $document->updated_at->format('M d, Y h:i A') }}
                            </td>

                            <!-- Actions -->
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-2" x-data>

                                    <a href="{{ route('documents.view', ['id' => $document->id]) }}"
                                       class="px-3 py-1.5 rounded-md bg-gray-100 text-gray-700 hover:bg-gray-200 transition text-xs font-semibold">
                                        View
                                    </a>

                                    <button
                                        @click="window.dispatchEvent(new CustomEvent('open-forward-modal', { 
                                            detail: { 
                                                documentId: {{ $document->id }}, 
                                                documentNumber: '{{ $document->document_number }}', 
                                                documentTitle: '{{ addslashes($document->title) }}' 
                                            } 
                                        }))"
                                        type="button"
                                        class="px-3 py-1.5 rounded-md bg-blue-100 text-blue-700 hover:bg-blue-200 transition text-xs font-semibold">
                                        Forward
                                    </button>

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-6 py-12 text-center text-gray-500">
                                <div class="flex flex-col items-center gap-2">
                                    <span class="text-lg">📄</span>
                                    <span>No received documents found</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- FLOATING UPLOAD BUTTON + MODAL -->
<div x-data="{ 
    open: false, 
    documentNumber: '',
    async openModal() {
        this.open = true;
        await this.fetchDocumentNumber();
    },
    async fetchDocumentNumber() {
        try {
            const response = await fetch('{{ route('documents.next-number') }}');
            const data = await response.json();
            this.documentNumber = data.document_number;
        } catch (error) {
            console.error('Error fetching document number:', error);
        }
    }
}">

    <!-- FLOATING BUTTON -->
    <button
        @click="openModal()"
        type="button"
        style="
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 9999;
            background-color: #0B1F3A;
            color: #ffffff;
            padding: 14px 22px;
            border-radius: 9999px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.35);
            font-weight: 600;
        "
    >
        ＋ Document
    </button>

    <!-- MODAL BACKDROP + MODAL (CENTERED) -->
    <div
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="open = false"
        class="fixed inset-0 z-[10000] flex items-center justify-center p-4"
        style="background-color: rgba(0, 0, 0, 0.6); backdrop-filter: blur(4px);"
    >

        <!-- MODAL CARD (PERFECTLY CENTERED - SQUARE) -->
        <div
            @click.stop
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-90"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-90"
            class="bg-white rounded-5xl shadow-2xl overflow-y-auto"
            style="width: 500px; max-height: 90vh; border-radius: 2rem;"
        >

            <!-- HEADER -->
            <div class="flex items-center justify-between px-2 py-2 border-b bg-gradient-to-r from-gray-50 to-white">
                <h2 class="text-l font-semibold text-gray-800 mb-0.5 px-4">
                    Upload New Document
                </h2>

                <button
                    @click="open = false"
                    type="button"
                    class="w-9 h-9 flex items-center justify-center rounded-full 
                           hover:bg-gray-200 text-gray-500 hover:text-gray-700 transition duration-200 mb-0.5 px-4"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- FORM -->
            <form
                action="{{ route('documents.store') }}"
                method="POST"
                enctype="multipart/form-data"
                class="px-6 py-4 space-y-2.5"
            >
            @csrf

            <!-- Document Number (Auto-generated, Read-only) -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                    Document Number <span class="text-red-500">*</span>
                </label>
                <input
                    name="document_number"
                    x-model="documentNumber"
                    required
                    readonly
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5
                           bg-gray-50 text-gray-600 cursor-not-allowed
                           focus:ring-2 focus:ring-blue-500 focus:border-blue-500 
                           outline-none text-sm transition duration-200"
                    placeholder="Loading..."
                >
                <p class="text-xs text-gray-500 mt-1">Auto-generated document number</p>
            </div>

            <!-- Document Title -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                    Document Title <span class="text-red-500">*</span>
                </label>
                <input
                    name="title"
                    required
                    placeholder="Enter descriptive title"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5
                           focus:ring-2 focus:ring-blue-500 focus:border-blue-500 
                           outline-none text-sm transition duration-200
                           hover:border-gray-400"
                >
            </div>

            <!-- Receiving Unit -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                    Receiving Unit <span class="text-red-500">*</span>
                </label>
                <select
                    name="receiving_unit_id"
                    required
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5
                           bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 
                           outline-none text-sm transition duration-200
                           hover:border-gray-400"
                >
                    <option value="">Select Receiving Unit</option>
                    @foreach($units as $unit)
                        @if($unit->id != auth()->user()->unit_id)
                            <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                        @endif
                    @endforeach
                </select>
                <p class="text-xs text-gray-500 mt-1">You cannot send to your own unit</p>
            </div>

            <!-- Document Type -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                    Document Type <span class="text-red-500">*</span>
                </label>
                <select
                    name="document_type"
                    required
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5
                           bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 
                           outline-none text-sm transition duration-200
                           hover:border-gray-400"
                >
                    <option value="">Select document type</option>
                    <option>Birth Certificate</option>
                    <option>Marriage Certificate</option>
                    <option>Clearance</option>
                    <option>Memorandum</option>
                    <option>Letter</option>
                    <option>Report</option>
                    <option>Others</option>
                </select>
            </div>

            <!-- File Upload -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                    Attach File <span class="text-red-500">*</span>
                </label>

                <div class="relative">
                    <input
                        type="file"
                        name="file"
                        required
                        accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                        class="block w-full text-sm text-gray-600
                               file:mr-4 file:rounded-lg file:border-0
                               file:bg-blue-50 file:text-blue-700
                               file:px-4 file:py-2 file:text-sm file:font-semibold
                               hover:file:bg-blue-100 transition duration-200
                               border border-gray-300 rounded-lg
                               focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                               cursor-pointer"
                    >
                </div>
                <p class="text-xs text-gray-500 mt-1">Accepted: PDF, DOC, DOCX, JPG, PNG (Max: 10MB)</p>
            </div>

            <!-- FOOTER -->
            <div class="flex justify-end gap-3 pt-4 border-t">

                <button
                    type="button"
                    @click="open = false"
                    class="px-6 py-2.5 rounded-lg border-2 border-gray-300
                           text-gray-700 hover:bg-gray-50 transition duration-200 
                           font-semibold text-sm"
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    class="px-6 py-2.5 rounded-lg text-white font-semibold text-sm
                           shadow-lg hover:shadow-xl transition duration-200
                           transform hover:-translate-y-0.5"
                    style="background-color:#0B1F3A;"
                >
                    Upload
                </button>

            </div>
            </form>

        </div>
    </div>

</div>

<!-- FORWARD DOCUMENT MODAL -->
<div x-data="{ 
    openForward: false,
    selectedDocumentId: null,
    selectedDocumentNumber: '',
    selectedDocumentTitle: '',
    selectedUnit: '',
    showSuccess: false,
    forwardedUnitName: '',
    
    async submitForward() {
        try {
            const form = document.getElementById('forward-form');
            const formData = new FormData(form);
            
            const unitSelect = form.querySelector('select[name=forward_to_unit_id]');
            this.forwardedUnitName = unitSelect.options[unitSelect.selectedIndex].text;
            
            const response = await fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            
            if (response.ok) {
                this.openForward = false;
                this.showSuccess = true;
                
                // Auto close success modal after 3 seconds
                setTimeout(() => {
                    this.showSuccess = false;
                    window.location.reload(); // Refresh to update the table
                }, 3000);
            } else {
                alert('Failed to forward document. Please try again.');
            }
        } catch (error) {
            console.error('Error forwarding document:', error);
            alert('An error occurred. Please try again.');
        }
    }
}"
@open-forward-modal.window="
    openForward = true; 
    selectedDocumentId = $event.detail.documentId;
    selectedDocumentNumber = $event.detail.documentNumber;
    selectedDocumentTitle = $event.detail.documentTitle;
    selectedUnit = '';
">

    <!-- FORWARD MODAL BACKDROP + MODAL (CENTERED) -->
    <div
        x-show="openForward"
        x-cloak
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="openForward = false"
        class="fixed inset-0 z-[10000] flex items-center justify-center p-4"
        style="background-color: rgba(0, 0, 0, 0.6); backdrop-filter: blur(4px);"
    >

        <!-- MODAL CARD -->
        <div
            @click.stop
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-90"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-90"
            class="bg-white rounded-2xl shadow-2xl overflow-hidden"
            style="width: 500px; max-height: 90vh;"
        >

            <!-- HEADER -->
            <div class="flex items-center justify-between px-6 py-4 border-b bg-gradient-to-r from-blue-50 to-white">
                <div>
                    <h2 class="text-lg font-semibold text-gray-800">
                        Forward Document
                    </h2>
                    <p class="text-xs text-gray-600 mt-0.5" x-text="selectedDocumentNumber"></p>
                </div>

                <button
                    @click="openForward = false"
                    type="button"
                    class="w-9 h-9 flex items-center justify-center rounded-full 
                           hover:bg-gray-200 text-gray-500 hover:text-gray-700 transition duration-200"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- FORM -->
            <form
                id="forward-form"
                :action="`/documents/${selectedDocumentId}/forward`"
                method="POST"
                @submit.prevent="submitForward"
                class="px-6 py-4 space-y-4"
            >
                @csrf

                <!-- Document Info -->
                <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                    <p class="text-xs font-semibold text-gray-600 uppercase mb-1">Document Title</p>
                    <p class="text-sm text-gray-800" x-text="selectedDocumentTitle"></p>
                </div>

                <!-- Select Unit to Forward -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Forward to Unit <span class="text-red-500">*</span>
                    </label>
                    <select
                        name="forward_to_unit_id"
                        x-model="selectedUnit"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-3
                               bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 
                               outline-none text-sm transition duration-200
                               hover:border-gray-400"
                    >
                        <option value="">Select unit to forward to</option>
                        @foreach($units as $unit)
                            @if($unit->id != auth()->user()->unit_id)
                                <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                            @endif
                        @endforeach
                    </select>
                    <p class="text-xs text-gray-500 mt-1.5">Choose the unit that will receive this document</p>
                </div>

                <!-- Optional Notes -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Notes (Optional)
                    </label>
                    <textarea
                        name="notes"
                        rows="3"
                        placeholder="Add any forwarding notes or instructions..."
                        class="w-full rounded-lg border border-gray-300 px-4 py-3
                               focus:ring-2 focus:ring-blue-500 focus:border-blue-500 
                               outline-none text-sm transition duration-200
                               hover:border-gray-400 resize-none"
                    ></textarea>
                </div>

                <!-- FOOTER -->
                <div class="flex justify-end gap-3 pt-4 border-t">
                    <button
                        type="button"
                        @click="openForward = false"
                        class="px-6 py-2.5 rounded-lg border-2 border-gray-300
                               text-gray-700 hover:bg-gray-50 transition duration-200 
                               font-semibold text-sm"
                    >
                        Cancel
                    </button>

                    <button
                        type="submit"
                        :disabled="!selectedUnit"
                        class="px-6 py-2.5 rounded-lg text-white font-semibold text-sm
                               shadow-lg hover:shadow-xl transition duration-200
                               transform hover:-translate-y-0.5
                               disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none"
                        style="background-color:#0B1F3A;"
                    >
                        <span class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                            </svg>
                            Forward
                        </span>
                    </button>
                </div>
            </form>

        </div>
    </div>

    <!-- SUCCESS MODAL -->
    <div
        x-show="showSuccess"
        x-cloak
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-[10001] flex items-center justify-center p-4"
        style="background-color: rgba(0, 0, 0, 0.6); backdrop-filter: blur(4px);"
    >
        <div
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-90"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-90"
            class="bg-white rounded-2xl shadow-2xl overflow-hidden"
            style="width: 400px;"
        >
            <!-- SUCCESS CONTENT -->
            <div class="p-8 text-center">
                <!-- Success Icon -->
                <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-100 mb-4">
                    <svg class="h-10 w-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>

                <!-- Success Message -->
                <h3 class="text-xl font-semibold text-gray-900 mb-2">
                    Document Forwarded!
                </h3>
                <p class="text-sm text-gray-600 mb-1">
                    <span class="font-semibold" x-text="selectedDocumentNumber"></span>
                </p>
                <p class="text-sm text-gray-600 mb-4">
                    has been successfully forwarded to
                    <span class="font-semibold" x-text="forwardedUnitName"></span>
                </p>

                <!-- Auto-close indicator -->
                <p class="text-xs text-gray-500">
                    This message will close automatically...
                </p>

                <!-- Close Button -->
                <button
                    @click="showSuccess = false; window.location.reload();"
                    class="mt-6 px-6 py-2.5 rounded-lg text-white font-semibold text-sm
                           shadow-lg hover:shadow-xl transition duration-200
                           transform hover:-translate-y-0.5"
                    style="background-color:#0B1F3A;"
                >
                    Close
                </button>
            </div>
        </div>
    </div>

</div>

<!-- Add this to your CSS or in a style tag -->
<style>
    [x-cloak] { 
        display: none !important; 
    }
</style>

@endsection