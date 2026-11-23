<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center rounded-[10px] border border-transparent bg-ink px-5 py-2.5 text-sm font-semibold tracking-wide text-white transition duration-150 ease-in-out hover:bg-ink-hover focus:outline-none focus:ring-2 focus:ring-brass focus:ring-offset-2 active:translate-y-px']) }}>
    {{ $slot }}
</button>
