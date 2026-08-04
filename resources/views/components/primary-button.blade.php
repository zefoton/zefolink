<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-morph-500 to-brand-500 px-5 py-2.5 text-sm font-semibold text-white shadow-morph transition-all duration-300 hover:from-morph-600 hover:to-brand-600 hover:shadow-morph-lg focus:outline-none focus:ring-2 focus:ring-morph-400 focus:ring-offset-2 focus:ring-offset-gray-800 active:scale-[0.98]']) }}>
    {{ $slot }}
</button>
