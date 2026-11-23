<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center rounded-[10px] border border-transparent bg-[#a93b35] px-5 py-2.5 text-sm font-semibold tracking-wide text-white transition duration-150 ease-in-out hover:bg-[#8f302b] focus:outline-none focus:ring-2 focus:ring-[#a93b35] focus:ring-offset-2 active:translate-y-px']) }}>
    {{ $slot }}
</button>
