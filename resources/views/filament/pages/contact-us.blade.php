<div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
    <!-- Header -->
    <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
        <h3 class="text-lg font-semibold text-gray-900">
            {{ __('ms_lang.contact_details') }}
        </h3>
        <p class="mt-1 text-sm text-gray-600">
            {{ __('ms_lang.contact_info_details') }}
        </p>
    </div>

    <!-- Content -->
    <div class="p-6 space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="text-sm font-medium text-gray-700">{{ __('ms_lang.name') }}</label>
                <p class="mt-1 text-sm text-gray-900 bg-gray-50 p-2 rounded">{{ $record->name }}</p>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-700">{{ __('ms_lang.email') }}</label>
                <p class="mt-1 text-sm text-gray-900 bg-gray-50 p-2 rounded">
                    <a href="mailto:{{ $record->email }}" class="text-primary-600 hover:text-primary-500">
                        {{ $record->email }}
                    </a>
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="text-sm font-medium text-gray-700">{{ __('ms_lang.phone') }}</label>
                <p class="mt-1 text-sm text-gray-900 bg-gray-50 p-2 rounded">
                    <a href="tel:{{ $record->mobile }}" class="text-primary-600 hover:text-primary-500">
                        {{ $record->mobile }}
                    </a>
                </p>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-700">{{ __('ms_lang.subject') }}</label>
                <p class="mt-1 text-sm text-gray-900 bg-gray-50 p-2 rounded">{{ $record->subject }}</p>
            </div>
        </div>

        <div>
            <label class="text-sm font-medium text-gray-700">{{ __('ms_lang.message') }}</label>
            <div class="mt-1 text-sm text-gray-900 bg-gray-50 p-3 rounded-lg whitespace-pre-wrap max-h-60 overflow-y-auto">
                {{ $record->message }}
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-4 border-t">
            <div>
                <label class="text-sm font-medium text-gray-700">{{ __('ms_lang.created_at') }}</label>
                <p class="mt-1 text-sm text-gray-900">{{ $record->created_at->format('Y-m-d H:i') }}</p>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-700">{{ __('ms_lang.status') }}</label>
                <p class="mt-1">
                    @if($record->admin_view)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            {{ __('ms_lang.viewed') }}
                        </span>
                    @else
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                            {{ __('ms_lang.new') }}
                        </span>
                    @endif
                </p>
            </div>
            <div>
                <label class="text-sm font-medium text-gray-700">{{ __('ms_lang.ip_address') }}</label>
                <p class="mt-1 text-sm text-gray-900">{{ $record->ip_address ?? __('ms_lang.not_available') }}</p>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
        <div class="flex justify-end gap-2">
            <x-filament::button color="secondary" wire:click="$dispatch('close-modal')">
                {{ __('ms_lang.close') }}
            </x-filament::button>

            @if(!$record->admin_view)
            <x-filament::button wire:click="markAsRead" color="primary">
                {{ __('ms_lang.mark_as_read') }}
            </x-filament::button>
            @endif
        </div>
    </div>
</div>
