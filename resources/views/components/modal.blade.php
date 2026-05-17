<div
    x-show="open"
    x-transition.opacity
    class="fixed inset-0 z-50 flex items-center justify-center
           bg-black/50 backdrop-blur-sm"
    style="display:none"
>
    <div
        x-transition.scale
        @click.outside="open=false"
        class="w-full max-w-lg bg-white
               rounded-xl shadow-xl overflow-hidden"
    >

        <!-- HEADER -->
        <div class="flex items-center justify-between
                    px-5 py-3 border-b">
            <div class="flex items-center gap-2">
                <span class="text-indigo-600 text-lg">🔐</span>
                <h2 class="text-sm font-semibold uppercase tracking-wide"
                    x-text="title">
                </h2>
            </div>

            <button
                @click="open=false"
                class="text-gray-400 hover:text-gray-600">
                ✕
            </button>
        </div>

        <!-- BODY -->
        <div class="p-5 space-y-4">
            {{ $slot }}
        </div>

        <!-- FOOTER -->
        <div class="flex justify-end gap-2
                    px-5 py-3 border-t bg-gray-50">
            <button
                type="button"
                @click="open=false"
                class="px-4 py-2 rounded
                       bg-gray-400 text-white
                       text-sm hover:bg-gray-500">
                CANCEL
            </button>

            <button
                type="submit"
                class="px-4 py-2 rounded
                       bg-blue-600 text-white
                       text-sm hover:bg-blue-700">
                SIGN UP
            </button>
        </div>

    </div>
</div>
