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
        class="absolute inset-0 bg-ink-950/70 backdrop-blur-sm"
        @click="$store.confirm.cancel()"
        x-transition:enter="ease-standard duration-fast"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
    ></div>

    <div
        x-show="$store.confirm.open"
        class="relative w-full max-w-md rounded-card bg-ink-800 p-6 shadow-hairline shadow-lift"
        x-transition:enter="ease-standard duration-base"
        x-transition:enter-start="opacity-0 translate-y-2 scale-[0.98]"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="ease-standard duration-fast"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-2 scale-[0.98]"
    >
        <div class="flex items-start gap-3">
            <div
                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-input"
                :class="$store.confirm.danger ? 'bg-red-400/12 text-red-300' : 'bg-ice-300/12 text-ice-300'"
            >
                <x-icon name="shield" class="h-5 w-5" />
            </div>
            <div class="min-w-0 flex-1">
                <h3 class="text-subhead text-ink-50" x-text="$store.confirm.title"></h3>
                <p class="mt-1 text-sm leading-relaxed text-ink-400" x-text="$store.confirm.message" x-show="$store.confirm.message"></p>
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
                class="btn"
                :class="$store.confirm.danger ? 'bg-red-500 text-white hover:bg-red-400' : 'bg-ink-50 text-ink-950 hover:bg-white'"
                @click="$store.confirm.accept()"
                x-text="$store.confirm.confirmText"
            ></button>
        </div>
    </div>
</div>
