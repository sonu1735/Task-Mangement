<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Files') }}
        </h2>
    </x-slot>

    <div class="py-12" x-data="fileUpload()">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <!-- Upload Area -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-8">
                <div class="p-6 text-gray-900 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Upload New File</h3>
                    
                    <div 
                        class="border-2 border-dashed rounded-lg p-12 text-center hover:bg-gray-50 transition duration-150 cursor-pointer"
                        :class="{ 'border-indigo-500 bg-indigo-50': isDragging }"
                        @dragover.prevent="isDragging = true"
                        @dragleave.prevent="isDragging = false"
                        @drop.prevent="handleDrop"
                        @click="$refs.fileInput.click()"
                    >
                        <div class="flex flex-col items-center justify-center space-y-3">
                            <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <div class="flex text-sm text-gray-600">
                                <span class="relative cursor-pointer bg-white rounded-md font-medium text-indigo-600 hover:text-indigo-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-indigo-500">
                                    <span>Upload a file</span>
                                </span>
                                <p class="pl-1">or drag and drop</p>
                            </div>
                            <p class="text-xs text-gray-500">PNG, JPG, GIF up to 10MB</p>
                        </div>
                        <input type="file" x-ref="fileInput" class="hidden" @change="handleFileSelect" accept=".jpg,.jpeg,.png,.gif,.pdf">
                    </div>

                    <!-- Progress Bar -->
                    <div x-show="isUploading" class="mt-4" style="display: none;">
                        <div class="flex items-center justify-between text-sm text-gray-600 mb-1">
                            <span x-text="uploadFile?.name"></span>
                            <span x-text="progress + '%'"></span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-indigo-600 h-2 rounded-full" :style="'width: ' + progress + '%'"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Documents Grid -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium text-gray-900 mb-6">Your Files</h3>

                    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-6" id="documents-grid">
                        @forelse($documents as $document)
                            <div class="relative group border rounded-lg overflow-hidden hover:shadow-md transition">
                                <a href="{{ asset('storage/' . $document->path) }}" target="_blank" class="block aspect-w-1 aspect-h-1 w-full overflow-hidden bg-gray-200">
                                    @if(str_starts_with($document->mime_type, 'image/'))
                                        <img src="{{ asset('storage/' . $document->path) }}" alt="{{ $document->original_name }}" class="object-cover w-full h-32">
                                    @else
                                        <div class="flex items-center justify-center w-full h-32 bg-gray-100">
                                            <svg class="w-12 h-12 text-red-500" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"></path></svg>
                                        </div>
                                    @endif
                                </a>
                                <div class="p-2 bg-white">
                                    <p class="text-xs font-medium text-gray-900 truncate" title="{{ $document->original_name }}">{{ $document->original_name }}</p>
                                    <p class="text-xs text-gray-500">{{ number_format($document->size / 1024, 2) }} KB</p>
                                </div>
                                
                                <div class="absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition">
                                    <form method="POST" action="{{ route('documents.destroy', $document->id) }}" onsubmit="return confirm('Delete this file?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1 bg-red-600 text-white rounded-full hover:bg-red-700 shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-full py-8 text-center text-gray-500" id="no-files">
                                No files uploaded yet.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- AJAX Script with Alpine.js logic -->
    @push('scripts')
    <script>
        function fileUpload() {
            return {
                isDragging: false,
                isUploading: false,
                progress: 0,
                uploadFile: null,
                
                handleDrop(e) {
                    this.isDragging = false;
                    if (e.dataTransfer.files.length > 0) {
                        this.upload(e.dataTransfer.files[0]);
                    }
                },
                
                handleFileSelect(e) {
                    if (e.target.files.length > 0) {
                        this.upload(e.target.files[0]);
                    }
                },
                
                upload(file) {
                    this.uploadFile = file;
                    this.isUploading = true;
                    this.progress = 0;
                    
                    let formData = new FormData();
                    formData.append('file', file);
                    formData.append('_token', '{{ csrf_token() }}');
                    
                    let xhr = new XMLHttpRequest();
                    xhr.open('POST', '{{ route('documents.store') }}', true);
                    
                    xhr.upload.onprogress = (e) => {
                        if (e.lengthComputable) {
                            this.progress = Math.round((e.loaded / e.total) * 100);
                        }
                    };
                    
                    xhr.onload = () => {
                        this.isUploading = false;
                        if (xhr.status === 200) {
                            // Success! Reload the page to show the new file or append it dynamically
                            window.location.reload();
                        } else {
                            alert('Upload failed: ' + xhr.responseText);
                        }
                    };
                    
                    xhr.onerror = () => {
                        this.isUploading = false;
                        alert('Upload failed. Network error.');
                    };
                    
                    xhr.send(formData);
                }
            }
        }
    </script>
    @endpush
</x-app-layout>
