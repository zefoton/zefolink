@props(['name' => 'confirm'])

<div
    x-data
    x-cloak
    x-show="$store.confirm.open"
    class="fixed inset-0 z-[60] flex items-center justify-center p-4"
    @keydown.escape.window="$store.confirm.cancel()"
>
    <div
        x-show="$store.confirm.open"
        class="absolute inset-0 bg-black/60 backdrop-blur-sm"
        @click="$store.confirm.cancel()"
        x-transition:enter="ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
    ></div>

    <div
        x-show="$store.confirm.open"
        class="relative w-full max-w-md rounded-2xl border border-gray-600 bg-gray-800 p-6 shadow-morph-lg"
        x-transition:enter="ease-out duration-200"
        x-transition:enter-start="opacity-0 translate-y-4 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-4 scale-95"
    >
        <div class="flex items-start gap-3">
            <div
                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl"
                :class="$store.confirm.danger ? 'bg-red-900/40 text-red-400' : 'bg-morph-500/20 text-morph-300'"
            >
                <x-icon name="shield" class="h-5 w-5" />
            </div>
            <div class="min-w-0 flex-1">
                <h3 class="font-semibold text-gray-100" x-text="$store.confirm.title"></h3>
                <p class="mt-1 text-sm text-gray-400" x-text="$store.confirm.message" x-show="$store.confirm.message"></p>
                <template x-if="$store.confirm.inputLabel">
                    <div>
                        <label class="label mt-3" x-text="$store.confirm.inputLabel"></label>
                        <input id="confirm-input" type="text" class="input" x-bind:placeholder="$store.confirm.inputPlaceholder" @keydown.enter="$store.confirm.accept()">
                    </div>
                </template>
            </div>
        </div>
        <div class="mt-6 flex justify-end gap-2">
            <button type="button" class="btn-secondary" @click="$store.confirm.cancel()" x-text="$store.confirm.cancelText"></button>
            <button
                type="button"
                class="font-semibold text-white"
                :class="$store.confirm.danger ? 'bg-red-600 hover:bg-red-700' : 'bg-gradient-to-r from-morph-500 to-brand-500 hover:opacity-90'"
                @click="$store.confirm.accept()"
                x-text="$store.confirm.confirmText"
            ></button>
        </div>
    </div>
</div>
