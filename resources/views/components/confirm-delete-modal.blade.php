@props([
    'action',
    'itemType',
    'itemName',
    'description',
    'compact' => false,
])

<div x-data="{ showModal: false }"
    x-id="['delete-modal-title']">

    {{-- TRIGGER BUTTON --}}
    <button type="button"
        @click="showModal = true"
        @class([
            'font-semibold transition-colors cursor-pointer',
            'px-5 py-3 rounded-xl bg-red-50 text-red-600 hover:bg-red-100' => !$compact,
            'text-sm text-red-600 hover:text-red-700' => $compact,
        ])>

        Delete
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
                x-bind:aria-labelledby="$id('delete-modal-title')"
                class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-8 text-left">

                {{-- TITLE --}}
                <h2 x-bind:id="$id('delete-modal-title')"
                    class="text-2xl font-bold text-gray-900 mb-3">

                    Delete
                    {{ $itemType }}?

                </h2>

                {{-- DESCRIPTION --}}
                <p class="text-gray-600 leading-relaxed mb-8">

                    Are you sure you want to
                    delete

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
                        @method('DELETE')

                        <button type="submit"
                            class="px-5 py-2.5 rounded-xl text-white font-semibold transition-colors cursor-pointer
                            bg-red-600 hover:bg-red-700">

                            Delete
                            {{ $itemType }}

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </template>

</div>
