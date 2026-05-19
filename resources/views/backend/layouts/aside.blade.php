<aside id="layout-menu" class="layout-menu-horizontal menu-horizontal menu flex-grow-0">
    <div class="container-xxl d-flex h-100">
        <ul class="menu-inner">

            <!-- Dashboard -->
            <li class="menu-item {{ request()->is('dashboard') ? 'active' : '' }}">
                <a href="{{ route('dashboard') }}" class="menu-link">
                    <i class="menu-icon icon-base bx bx-home-smile"></i>
                    <div data-i18n="{{ tr('dashboard') }}">{{ tr('dashboard') }}</div>
                </a>
            </li>

            @canAny(['view_blogs', 'create_blogs', 'update_blogs', 'delete_blogs'])
            <li class="menu-item {{ request()->is('blogs') ? 'active' : '' }}">
                <a href="{{ route('blogs.index') }}" class="menu-link">
                    <i class="menu-icon icon-base">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round"
                            class="icon icon-tabler icons-tabler-outline icon-tabler-brand-blogger">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path
                                d="M8 21h8a5 5 0 0 0 5 -5v-3a3 3 0 0 0 -3 -3h-1v-2a5 5 0 0 0 -5 -5h-4a5 5 0 0 0 -5 5v8a5 5 0 0 0 5 5z" />
                            <path
                                d="M7 7m0 1.5a1.5 1.5 0 0 1 1.5 -1.5h3a1.5 1.5 0 0 1 1.5 1.5v0a1.5 1.5 0 0 1 -1.5 1.5h-3a1.5 1.5 0 0 1 -1.5 -1.5z" />
                            <path
                                d="M7 14m0 1.5a1.5 1.5 0 0 1 1.5 -1.5h7a1.5 1.5 0 0 1 1.5 1.5v0a1.5 1.5 0 0 1 -1.5 1.5h-7a1.5 1.5 0 0 1 -1.5 -1.5z" />
                        </svg>
                    </i>
                    <div data-i18n="{{ tr('blogs') }}">{{ tr('blogs') }}</div>
                </a>
            </li>
            @endcan

            @canAny(['view_units', 'create_units', 'update_units', 'delete_units'])
                <li
                    class="menu-item {{ request()->is('*units*') || request()->is('*product-categories*') ? 'active' : '' }}">
                    <a href="javascript:void(0)" class="menu-link menu-toggle">
                        <i class="menu-icon icon-base bx bx-cog"></i>
                        <div data-i18n="{{ tr('configurations') }}">{{ tr('configurations') }}</div>
                    </a>
                    <ul class="menu-sub">
                        @canAny(['view_units', 'create_units', 'update_units', 'delete_units'])
                            <li class="menu-item {{ request()->is('*units*') ? 'active' : '' }}">
                                <a href="{{ route('units.index') }}" class="menu-link">
                                    {{-- <i class="menu-icon icon-base bx bx-user"></i> --}}
                                    <div data-i18n="{{ tr('units') }}">{{ tr('units') }}</div>
                                </a>
                            </li>
                        @endcan
                        @canAny(['view_product-categories', 'create_product-categories', 'update_product-categories',
                            'delete_product-categories'])
                            <li class="menu-item {{ request()->is('*product-categories*') ? 'active' : '' }}">
                                <a href="{{ route('product-categories.index') }}" class="menu-link">
                                    {{-- <i class="menu-icon icon-base bx bx-user"></i> --}}
                                    <div data-i18n="{{ tr('product-categories') }}">{{ tr('product_categories') }}</div>
                                </a>
                            </li>
                        @endcan
                    </ul>
                </li>
            @endcan

            <!-- Tourist Tickets -->
            @canAny(['view_tickets', 'create_tickets', 'update_tickets', 'delete_tickets', 'view_ticket-sales',
                'create_ticket-sales', 'update_ticket-sales', 'delete_ticket-sales'])
                <li class="menu-item {{ request()->is('*ticket*') ? 'active' : '' }}">
                    <a href="javascript:void(0)" class="menu-link menu-toggle">
                        <i class="menu-icon icon-base">
                            <svg width="24" height="24" fill="currentColor" viewBox="0 0 24 24" transform=""
                                id="injected-svg"><!--Boxicons v3.0 https://boxicons.com | License https://docs.boxicons.com/free-->
                                <path
                                    d="m21,8h-2V3c0-.33-.16-.64-.44-.83-.27-.18-.62-.22-.93-.1L2.63,8.07s0,0,0,0c-.09.04-.16.1-.24.16-.03.02-.06.03-.09.06-.04.04-.05.08-.08.12-.05.06-.1.12-.13.19-.01.02,0,.05-.02.08-.03.1-.06.2-.06.31,0,0,0,0,0,0v3.55c0,.48.33.89.8.98.69.14,1.2.76,1.2,1.47s-.5,1.33-1.2,1.47c-.47.09-.8.5-.8.98v3.55c0,.55.45,1,1,1h18c.55,0,1-.45,1-1v-3.55c0-.48-.33-.89-.8-.98-.69-.14-1.2-.76-1.2-1.47s.5-1.33,1.2-1.47c.47-.09.8-.5.8-.98v-3.55c0-.55-.45-1-1-1Zm-4,0h-8.81l8.81-3.52v3.52Zm3,3.84c-1.2.57-2,1.79-2,3.16s.8,2.59,2,3.16v1.84h-4v-2h-1v2H4v-1.84c1.2-.57,2-1.79,2-3.16s-.8-2.59-2-3.16v-1.84h11v1h1v-1h4v1.84Z">
                                </path>
                                <path d="M15 12H16V14H15z"></path>
                                <path d="M15 15H16V17H15z"></path>
                            </svg>
                        </i>
                        <div data-i18n="{{ tr('ticketing') }}">{{ tr('ticketing') }}</div>
                    </a>
                    <ul class="menu-sub">
                        @canAny(['view_tickets', 'create_tickets', 'update_tickets', 'delete_tickets'])
                            <li class="menu-item {{ request()->is('*tickets*') ? 'active' : '' }}">
                                <a href="{{ route('tickets.index') }}" class="menu-link">
                                    <div data-i18n="{{ tr('ticket_list') }}">{{ tr('ticket_list') }}</div>
                                </a>
                            </li>
                        @endcan
                        @canAny(['view_ticket-sales', 'create_ticket-sales', 'update_ticket-sales', 'delete_ticket-sales'])
                            <li class="menu-item {{ request()->is('*ticket-sales*') ? 'active' : '' }}">
                                <a href="{{ route('ticket-sales.index') }}" class="menu-link">
                                    <div data-i18n="{{ tr('ticket_sales') }}">{{ tr('ticket_sales') }}</div>
                                </a>
                            </li>
                        @endcan
                    </ul>
                </li>
            @endcan

            <!-- Water Usage -->
            @canAny(['view_water-usage-prices', 'create_water-usage-prices', 'update_water-usage-prices',
                'delete_water-usage-prices', 'view_water-usages', 'create_water-usages', 'update_water-usages',
                'delete_water-usages'])
                <li
                    class="menu-item {{ request()->is('*water-usage-prices*') || request()->is('*water-usages*') ? 'active' : '' }}">
                    <a href="javascript:void(0)" class="menu-link menu-toggle">
                        <i class="menu-icon icon-base bx bx-water"></i>
                        <div data-i18n="{{ tr('water_usage') }}">{{ tr('water_usage') }}</div>
                    </a>
                    <ul class="menu-sub">
                        {{-- @canAny(['view_water-usage-prices', 'create_water-usage-prices', 'update_water-usage-prices', 'delete_water-usage-prices'])
                            <li class="menu-item {{ request()->is('*water-usage-prices*') ? 'active' : '' }}">
                                <a href="{{ route('water-usage-prices.index') }}" class="menu-link">
                                    <div data-i18n="{{ tr('water_prices') }}">{{ tr('water_prices') }}</div>
                                </a>
                            </li>
                        @endcan --}}
                        @canAny(['view_water-usages', 'create_water-usages', 'update_water-usages', 'delete_water-usages'])
                            <li class="menu-item {{ request()->is('*water-usages*') ? 'active' : '' }}">
                                <a href="{{ route('water-usages.index') }}" class="menu-link">
                                    <div data-i18n="{{ tr('water_usages') }}">{{ tr('water_usages') }}</div>
                                </a>
                            </li>
                        @endcan
                    </ul>
                </li>
            @endcan

            <!-- UMKM Products -->
            @canAny(['view_umkm-products', 'create_umkm-products', 'update_umkm-products', 'delete_umkm-products',
                'view_umkm-users', 'create_umkm-users', 'update_umkm-users', 'delete_umkm-users', 'view_umkm-product-sales',
                'create_umkm-product-sales', 'update_umkm-product-sales', 'delete_umkm-product-sales', 'view_umkms', 'create_umkms', 'update_umkms', 'delete_umkms'])
                <li class="menu-item {{ request()->is('*umkm*') ? 'active' : '' }}">
                    <a href="javascript:void(0)" class="menu-link menu-toggle">
                        <i class="menu-icon icon-base bx bx-store-alt"></i>
                        <div data-i18n="{{ tr('umkm') }}">{{ tr('umkm') }}</div>
                    </a>
                    <ul class="menu-sub">
                        @canAny(['view_umkms', 'create_umkms', 'update_umkms', 'delete_umkms'])
                            <li class="menu-item {{ request()->is('*umkms*') ? 'active' : '' }}">
                                <a href="{{ route('umkms.index') }}" class="menu-link">
                                    <div data-i18n="{{ tr('umkm') }}">{{ tr('UMKM') }}</div>
                                </a>
                            </li>
                        @endcan
                        @canAny(['view_umkm-users', 'create_umkm-users', 'update_umkm-users', 'delete_umkm-users'])
                            <li class="menu-item {{ request()->is('*umkm-users*') ? 'active' : '' }}">
                                <a href="{{ route('umkm-users.index') }}" class="menu-link">
                                    <div data-i18n="{{ tr('umkm_users') }}">{{ tr('umkm_users') }}</div>
                                </a>
                            </li>
                        @endcan
                        @canAny(['view_umkm-products', 'create_umkm-products', 'update_umkm-products',
                            'delete_umkm-products'])
                            <li class="menu-item {{ request()->is('*umkm-products*') ? 'active' : '' }}">
                                <a href="{{ route('umkm-products.index') }}" class="menu-link">
                                    <div data-i18n="{{ tr('umkm_products') }}">{{ tr('umkm_products') }}</div>
                                </a>
                            </li>
                        @endcan
                        @canAny(['view_umkm-product-sales', 'create_umkm-product-sales', 'update_umkm-product-sales',
                            'delete_umkm-product-sales'])
                            <li class="menu-item {{ request()->is('*umkm-product-sales*') ? 'active' : '' }}">
                                <a href="{{ route('umkm-product-sales.index') }}" class="menu-link">
                                    <div data-i18n="{{ tr('umkm_product_sales') }}">{{ tr('umkm_product_sales') }}</div>
                                </a>
                            </li>
                        @endcan
                    </ul>
                </li>
            @endcan

            <!-- Roles & Permissions -->
            @canAny(['view_users', 'create_users', 'update_users', 'delete_users', 'view_role-permissions',
                'create_role-permissions', 'update_role-permissions', 'delete_role-permissions'])
                <li class="menu-item {{ request()->is('users*') || request()->is('*role-permissions*') ? 'active' : '' }}">
                    <a href="javascript:void(0)" class="menu-link menu-toggle">
                        <i class="menu-icon icon-base bx bx-user"></i>
                        <div data-i18n="{{ tr('user_role') }}">{{ tr('user_role') }}</div>
                    </a>
                    <ul class="menu-sub">
                        @canAny(['view_users', 'create_users', 'update_users', 'delete_users'])
                            <li class="menu-item {{ request()->is('users*') ? 'active' : '' }}">
                                <a href="{{ route('users.index') }}" class="menu-link">
                                    {{-- <i class="menu-icon icon-base bx bx-user"></i> --}}
                                    <div data-i18n="{{ tr('admin_management') }}">{{ tr('admin_management') }}</div>
                                </a>
                            </li>
                        @endcan
                        @canAny(['view_role-permissions', 'create_role-permissions', 'update_role-permissions',
                            'delete_role-permissions'])
                            <li class="menu-item {{ request()->is('*role-permissions*') ? 'active' : '' }}">
                                <a href="{{ route('role-permissions.index') }}" class="menu-link">
                                    {{-- <i class="menu-icon icon-base bx bx-shield"></i> --}}
                                    <div data-i18n="{{ tr('role_permissions') }}">{{ tr('role_permissions') }}</div>
                                </a>
                            </li>
                        @endcan
                    </ul>
                </li>
            @endcan
        </ul>
    </div>
</aside>
