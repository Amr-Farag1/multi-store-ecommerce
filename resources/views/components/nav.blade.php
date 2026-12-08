<!-- Sidebar Menu -->
<nav class="mt-2">
    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

       @foreach ($items as $item)
    @if (
        ($item['title'] ?? '') === 'Roles' &&
        !auth('admin')->user()?->super_admin
    )
        @continue
    @endif

    <li class="nav-item">
        <a href="{{ route($item['route']) }}"
           class="nav-link {{ Route::is($item['active']) ? 'active' : '' }}">
            <i class="{{ $item['icon'] }}"></i>
            <p>
                {{ $item['title'] }}

                @if (isset($item['badge']))
                    <span class="right badge badge-danger">
                        {{ $item['badge'] }}
                    </span>
                @endif
            </p>
        </a>
    </li>
@endforeach


    </ul>
</nav>
<!-- /.sidebar-menu -->
