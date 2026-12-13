<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-6 py-3 bg-rose-600 rounded-xl font-bold text-sm text-white shadow-lg shadow-rose-200 hover:bg-rose-700 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:ring-offset-2 active:scale-[0.98] transition']) }}>
    {{ $slot }}
</button>