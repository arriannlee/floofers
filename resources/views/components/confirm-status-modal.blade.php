@props([
    'action',
    'isActive',
    'itemType',
    'itemName',
    'description',
    'compact' => false,
])

<div x-data="{ showModal: false }"
    x-id="['status-modal-title']">

    {{-- TRIGGER BUTTON --}}
    <button type="button"
        @click="showModal = true"
        @class([
            'font-semibold transition-colors cursor-pointer',
            'px-5 py-3 rounded-xl' => !$compact,
            'text-sm' => $compact,
            'bg-red-50 text-red-600 hover:bg-red-100' => $isActive && !$compact,
            'bg-green-50 text-green-700 hover:bg-green-100' => !$isActive && !$compact,
            'text-red-600 hover:text-red-700' => $isActive && $compact,
            'text-green-600 hover:text-green-700' => !$isActive && $compact,
        ])>

        {{ $isActive ? 'Archive' : 'Restore' }}
        {{ $compact ? '' : $itemType }}

    </button>

    {{-- CONFIRMATION MODAL --}}
    <template x-teleport="body">

        <div x-show="showModal"
            x-cloak
            @keydown.escape.window="showModal = false"
            @click.self="showModal = false"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 px-4">

            <div role="dialog"
                aria-modal="true"
                x-bind:aria-labelledby="$id('status-modal-title')"
                class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-8 text-left">

                {{-- TITLE --}}
                <h2 x-bind:id="$id('status-modal-title')"
                    class="text-2xl font-bold text-gray-900 mb-3">

                    {{ $isActive ? 'Archive' : 'Restore' }}
                    {{ $itemType }}?

                </h2>

                {{-- DESCRIPTION --}}
                <p class="text-gray-600 leading-relaxed mb-8">

                    Are you sure you want to
                    {{ $isActive ? 'archive' : 'restore' }}

                    <strong>{{ $itemName }}</strong>?

                    {{ $description }}

                </p>

                {{-- ACTIONS --}}
                <div class="flex flex-wrap justify-end gap-3">

                    {{-- CANCEL --}}
                    <button type="button"
                        @click="showModal = false"
                        class="px-5 py-2.5 rounded-xl bg-gray-100
                        text-gray-700 font-semibold hover:bg-gray-200
                        transition-colors cursor-pointer">

                        Cancel

                    </button>

                    {{-- CONFIRM --}}
                    <form action="{{ $action }}" method="POST">

                        @csrf
                        @method('PATCH')

                        <button type="submit"
                            @class([
                                'px-5 py-2.5 rounded-xl text-white font-semibold transition-colors cursor-pointer',
                                'bg-red-600 hover:bg-red-700' => $isActive,
                                'bg-green-600 hover:bg-green-700' => !$isActive,
                            ])>

                            {{ $isActive ? 'Archive' : 'Restore' }}
                            {{ $itemType }}

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </template>

</div>
