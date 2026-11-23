@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'rounded-[10px] border-line-strong bg-white px-3.5 py-2.5 text-ink placeholder:text-gray-400 shadow-none focus:border-brass focus:ring-4 focus:ring-brass/20 disabled:bg-canvas']) }}>
