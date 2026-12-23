<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center px-4 py-2.5 min-h-[44px] bg-white dark:bg-night-surface border border-rule dark:border-night-rule rounded-[2px] font-semibold text-sm text-ink dark:text-night-ink hover:bg-paper dark:hover:bg-night-canvas focus:outline-none focus-visible:ring-2 focus-visible:ring-ipb focus-visible:ring-offset-2 dark:focus-visible:ring-offset-night-surface disabled:opacity-25 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
