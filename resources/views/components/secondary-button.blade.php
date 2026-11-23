<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center rounded-[10px] border border-line-strong bg-white px-5 py-2.5 text-sm font-semibold tracking-wide text-ink transition duration-150 ease-in-out hover:bg-canvas focus:outline-none focus:ring-2 focus:ring-brass focus:ring-offset-2 disabled:opacity-25']) }}>
    {{ $slot }}
</button>
