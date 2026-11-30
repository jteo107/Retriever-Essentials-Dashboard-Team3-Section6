{{--
    Wraps Filament's own chart widget view and pins an "Export" menu to the top-right of its card.
    Used by App\Filament\Widgets\Concerns\ExportsChart.
--}}
<div
    class="exportable-chart"
    style="position: relative"
    x-data="{
        downloadPng() {
            const source = this.$root.querySelector('canvas')
            if (! source) return

            // The chart canvas is transparent; paint it onto white so the PNG isn't see-through.
            const copy = document.createElement('canvas')
            copy.width = source.width
            copy.height = source.height
            const ctx = copy.getContext('2d')
            ctx.fillStyle = '#ffffff'
            ctx.fillRect(0, 0, copy.width, copy.height)
            ctx.drawImage(source, 0, 0)

            const link = document.createElement('a')
            {{-- The semicolon matters: PHP swallows the line break after @js(...), joining it to the next line. --}}
            link.download = @js($this->getExportFilename() . '.png');
            link.href = copy.toDataURL('image/png')
            link.click()
        },
    }"
>
    @unless ($this->isEmpty())
        <div style="position: absolute; top: 0.75rem; right: 1rem; z-index: 10">
            <x-filament::dropdown placement="bottom-end" width="xs">
                <x-slot name="trigger">
                    <x-filament::icon-button
                        icon="heroicon-o-arrow-down-tray"
                        color="gray"
                        label="Export chart"
                        tooltip="Export"
                    />
                </x-slot>

                <x-filament::dropdown.list>
                    <x-filament::dropdown.list.item
                        icon="heroicon-o-photo"
                        x-on:click="downloadPng(); close()"
                    >
                        Download PNG
                    </x-filament::dropdown.list.item>

                    <x-filament::dropdown.list.item
                        icon="heroicon-o-table-cells"
                        wire:click="exportCsv"
                        x-on:click="close()"
                    >
                        Download CSV
                    </x-filament::dropdown.list.item>
                </x-filament::dropdown.list>
            </x-filament::dropdown>
        </div>
    @endunless

    @include('filament-widgets::chart-widget')
</div>
