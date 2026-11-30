{{--
    Injected into the panel's <head> (see AdminPanelProvider). Kept as a view
    rather than a string inside the provider so it stays readable and greppable.

    The panel runs in SPA mode, so navigating swaps the page in place instead of
    reloading the document. That means a fresh .fi-main element lands in the DOM
    on every navigation, and the entry animation below runs each time.
--}}
<style>
    @media (prefers-reduced-motion: no-preference) {
        .fi-main {
            animation: fi-page-enter 260ms cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        @keyframes fi-page-enter {
            from {
                opacity: 0;
                transform: translateY(8px);
            }
        }

        .fi-sidebar-item-btn {
            transition:
                background-color 200ms ease,
                color 200ms ease;
        }
    }

    /* Livewire's navigation progress bar, in the panel's own accent colour
       rather than NProgress's default blue. */
    #nprogress .bar {
        height: 2px;
        background: var(--primary-500);
    }

    #nprogress .peg {
        box-shadow:
            0 0 10px var(--primary-500),
            0 0 5px var(--primary-500);
    }
</style>
