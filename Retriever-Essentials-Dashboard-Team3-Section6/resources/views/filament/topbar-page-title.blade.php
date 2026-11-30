{{--
    Moves the current page's breadcrumbs and heading (and the dashboard's section toggle) into the
    top navbar, next to the logo. Rendered at the start of every panel page and teleported into the
    #topbar-page-title slot (see AdminPanelProvider). On desktop the page's own breadcrumbs/heading are
    hidden by umbc-theme.blade.php; on small screens, where that part of the navbar is hidden, they stay.

    @var \Filament\Pages\Page $page
--}}
@php
    $breadcrumbs = filament()->hasBreadcrumbs() ? $page->getBreadcrumbs() : [];
    $heading = $page->getHeading();
@endphp

<div x-data>
    <template x-teleport="#topbar-page-title">
        <div class="topbar-page-title">
            <div class="topbar-page-title-text">
                @if ($breadcrumbs)
                    <x-filament::breadcrumbs :breadcrumbs="$breadcrumbs" />
                @endif

                @if (filled($heading))
                    <span class="topbar-page-heading">{{ $heading }}</span>
                @endif
            </div>

            @if ($page instanceof \App\Filament\Pages\HomePage)
                @include('filament.dashboard-section-toggle')
            @endif
        </div>
    </template>
</div>
