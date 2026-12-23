<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2.5 min-h-[44px] bg-ipb border border-transparent rounded-[2px] font-semibold text-sm text-white hover:bg-ipb-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-ipb focus-visible:ring-offset-2 dark:focus-visible:ring-offset-night-surface transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
