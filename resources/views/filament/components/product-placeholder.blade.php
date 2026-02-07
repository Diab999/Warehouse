@if($image)
    <div class="flex items-center justify-center w-16 h-16 bg-gray-100 rounded-lg overflow-hidden">
        <img src="{{ Storage::url($image) }}" alt="{{ $name }}" class="w-full h-full object-cover">
    </div>
@else
    <div class="flex items-center justify-center w-16 h-16 bg-gray-100 rounded-lg">
        <div class="text-center">
            <svg class="w-6 h-6 text-gray-400 mx-auto mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
            </svg>
            <p class="text-xs text-gray-500">No Image</p>
        </div>
    </div>
@endif
