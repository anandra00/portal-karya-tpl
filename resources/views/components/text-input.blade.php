@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-rule dark:border-night-rule bg-white dark:bg-night-canvas text-ink dark:text-night-ink focus:border-ipb focus:ring-ipb rounded-[2px] min-h-[44px]']) }}>
