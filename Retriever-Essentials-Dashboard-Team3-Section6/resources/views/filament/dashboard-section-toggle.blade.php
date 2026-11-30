{{--
    Dashboard section toggle (All / Students / Student Orgs / ...), shown in the top navbar on the
    dashboard via topbar-page-title.blade.php. Each tab is a link that reloads the dashboard with
    ?filters[section]=..., see App\Filament\Pages\HomePage.
--}}
@php
    use App\Filament\Pages\HomePage;

    $current = HomePage::currentSection();
@endphp

<x-filament::tabs class="dashboard-section-toggle" label="Dashboard section">
    @foreach (HomePage::sectionOptions() as $key => $section)
        <x-filament::tabs.item
            tag="a"
            :href="HomePage::getUrl(['filters' => ['section' => $key]])"
            :active="$current === $key"
            :icon="$section['icon']"
        >
            {{ $section['label'] }}
        </x-filament::tabs.item>
    @endforeach
</x-filament::tabs>
