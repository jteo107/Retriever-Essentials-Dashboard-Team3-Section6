{{--
    "Hero" dashboard section: a slideshow with one slide per dashboard section (Students, Student Orgs,
    Services, ...), rotating every 30 seconds. Each slide shows the section's widgets together, laid out
    in rows (see HomePage::SECTIONS), and is sized to fill the space below the navbar - or the whole
    screen in fullscreen mode - so the page never scrolls.
    Used by App\Filament\Pages\HomePage when ?filters[section]=hero.

    @var array<int, array{label: string, icon: string, rows: array<int, array<class-string>>}> $slides
--}}
@php
    use Filament\Widgets\ChartWidget;

    $isChart = fn (string $widget): bool => is_subclass_of($widget, ChartWidget::class);
@endphp

<div
    class="hero-slideshow"
    x-data="{
        index: 0,
        count: {{ count($slides) }},
        paused: false,
        isFullscreen: false,
        // Seconds per slide. Timing and the progress bar are driven from JavaScript, frame by frame:
        // Filament switches CSS animations/transitions off when the OS has 'reduce motion' on
        // (e.g. Windows with animation effects turned off), which would freeze a CSS-animated bar.
        seconds: 30,
        elapsed: 0,
        lastFrame: null,
        frame: null,
        settleTimer: null,
        valueTimer: null,
        observers: [],
        lastHeights: new Map(),
        fitting: new Set(),
        refitQueued: new Set(),
        ready: false,

        init() {
            document.documentElement.classList.add('hero-mode')

            // Scrolling is off in Hero mode, so undo any scroll position the browser restored
            // (e.g. from the 'All' view); otherwise the slideshow can sit out of view.
            if ('scrollRestoration' in history) history.scrollRestoration = 'manual'
            window.scrollTo(0, 0)

            this.onResize = Alpine.debounce(() => this.layout(), 150)
            window.addEventListener('resize', this.onResize)

            this.onFullscreenChange = () => {
                this.isFullscreen = document.fullscreenElement === this.$root
                this.$nextTick(() => this.layout())
            }
            document.addEventListener('fullscreenchange', this.onFullscreenChange)

            // Refit a slide when its content changes height (e.g. a widget re-renders with new data).
            this.slides().forEach((slide) => {
                const observer = new ResizeObserver(() => {
                    // ResizeObserver also fires once straight away; wait for the first layout() so a
                    // slide is never fitted before the stage has a height.
                    if (! this.ready || this.fitting.has(slide)) return
                    const last = this.lastHeights.get(slide) ?? 0
                    if (Math.abs(slide.firstElementChild.offsetHeight - last) > 4) this.fit(slide)
                })
                observer.observe(slide.firstElementChild)
                this.observers.push(observer)
            })

            // Lay out now, and again once the page has settled (fonts, styles, the navbar title),
            // since the space available below the navbar can change while the page loads.
            this.$nextTick(() => this.layout())
            this.settleTimer = setTimeout(() => this.layout(), 600)
            if (document.readyState !== 'complete') {
                window.addEventListener('load', () => this.layout(), { once: true })
            }
            // Text widths change once the web font arrives, so fit the stat values again then.
            document.fonts?.ready.then(() => this.layout())

            // Widgets refresh themselves every few seconds, which resets their markup (and the font
            // sizes set by fitStatValues), so re-apply after each Livewire update.
            const refitValues = Alpine.debounce(() => this.fitStatValues(), 50)
            this.removeCommitHook = Livewire.hook('morphed', () => refitValues())
            // Cheap safety net for any other late layout change (only the stat value elements are touched).
            this.valueTimer = setInterval(() => this.fitStatValues(), 2000)

            this.frame = requestAnimationFrame((now) => this.tick(now))
        },

        // Runs every animation frame: advance the clock (unless paused), move to the next slide
        // when time is up, and draw the progress bar.
        tick(now) {
            if (this.lastFrame !== null && ! this.paused) {
                // Cap the step so returning to a background tab doesn't skip ahead.
                this.elapsed += Math.min(now - this.lastFrame, 100)
            }
            this.lastFrame = now

            const duration = this.seconds * 1000
            if (this.elapsed >= duration) this.next()

            this.$refs.progress.style.transform = `scaleX(${Math.min(1, this.elapsed / duration)})`
            this.frame = requestAnimationFrame((t) => this.tick(t))
        },

        destroy() {
            cancelAnimationFrame(this.frame)
            clearTimeout(this.settleTimer)
            clearInterval(this.valueTimer)
            if (typeof this.removeCommitHook === 'function') this.removeCommitHook()
            window.removeEventListener('resize', this.onResize)
            document.removeEventListener('fullscreenchange', this.onFullscreenChange)
            this.observers.forEach((o) => o.disconnect())
            document.documentElement.classList.remove('hero-mode')
            if ('scrollRestoration' in history) history.scrollRestoration = 'auto'
        },

        slides() {
            return [...this.$refs.stage.querySelectorAll(':scope > .hero-slide')]
        },

        go(i) {
            this.index = (i + this.count) % this.count
            this.elapsed = 0
            this.$nextTick(() => this.fitStatValues())
        },
        next() { this.go(this.index + 1) },
        prev() { this.go(this.index - 1) },

        toggleFullscreen() {
            if (document.fullscreenElement) {
                document.exitFullscreen()
            } else {
                this.$root.requestFullscreen?.()
            }
        },

        layout() {
            window.scrollTo(0, 0)
            this.sizeStage()
            this.fitStatValues()
            this.ready = true
            this.slides().forEach((slide) => this.fit(slide))
        },

        // Shrink any stat value that's too wide for its card (e.g. 'Black Student Union') so it
        // fits on one line; short values like '83%' keep the full size.
        fitStatValues() {
            this.$refs.stage.querySelectorAll('.fi-wi-stats-overview-stat-value').forEach((el) => {
                el.style.fontSize = ''
                if (el.scrollWidth <= el.clientWidth || ! el.clientWidth) return

                const size = parseFloat(getComputedStyle(el).fontSize)
                el.style.fontSize = Math.max(16, Math.floor(size * el.clientWidth / el.scrollWidth)) + 'px'
            })
        },

        // Make the stage fill the rest of the window below where it starts, above the controls.
        sizeStage() {
            const stage = this.$refs.stage
            const reserved = this.$refs.controls.offsetHeight + 12 + 24
            const height = Math.max(240, window.innerHeight - stage.getBoundingClientRect().top - reserved)
            stage.style.height = height + 'px'
        },

        wait(ms) {
            return new Promise((resolve) => setTimeout(resolve, ms))
        },

        // Fill the stage with one slide: the rows of charts share whatever height is left after the
        // stat rows. On a very small screen the whole slide is scaled down to fit.
        async fit(slide) {
            // Already fitting this slide: run again once it's done (the stage may have changed size),
            // rather than dropping the request.
            if (this.fitting.has(slide)) {
                this.refitQueued.add(slide)
                return
            }

            const stage = this.$refs.stage
            const availH = stage.clientHeight
            if (! availH) return

            this.fitting.add(slide)

            try {
                const inner = slide.firstElementChild
                const chartRows = inner.querySelectorAll('[data-chart-row]').length

                inner.style.transform = 'none'
                inner.style.marginTop = '0px'

                if (chartRows > 0) {
                    // Height of everything except the charts: the slide's height minus the tallest
                    // chart in each chart row. Measured without collapsing the charts, so they
                    // never blink out while a slide is refitted.
                    const chartsHeight = [...inner.querySelectorAll('[data-chart-row]')]
                        .reduce((sum, row) => sum + Math.max(0, ...[...row.querySelectorAll('.fi-wi-chart-frame')].map((f) => f.offsetHeight)), 0)
                    const fixed = inner.offsetHeight - chartsHeight
                    const chartHeight = Math.max(140, Math.floor((availH - fixed) / chartRows))

                    if (inner.style.getPropertyValue('--hero-chart-height') !== chartHeight + 'px') {
                        inner.style.setProperty('--hero-chart-height', chartHeight + 'px')

                        // Give Chart.js a moment to resize its canvases.
                        await this.wait(300)
                    }
                }

                const height = inner.offsetHeight
                const scale = height > availH ? availH / height : 1

                inner.style.transform = scale < 1 ? `scale(${scale})` : 'none'
                inner.style.marginTop = Math.max(0, (availH - height * scale) / 2) + 'px'
                this.lastHeights.set(slide, height)
            } finally {
                // Let the ResizeObserver callbacks from our own changes pass before listening again.
                await this.wait(50)
                this.fitting.delete(slide)

                if (this.refitQueued.delete(slide)) this.fit(slide)
            }
        },
    }"
    x-bind:class="{ 'is-fullscreen': isFullscreen }"
    {{-- The sizes below are set from JavaScript; wire:ignore.self stops Livewire re-renders from wiping them. --}}
    wire:ignore.self
>
    {{-- Current slide's title, above the progress bar. wire:ignore keeps Livewire re-renders from resetting it. --}}
    <header class="hero-header" wire:ignore>
        <div class="hero-titles">
            @foreach ($slides as $i => $slide)
                <h2 class="hero-slide-title" x-bind:class="{ 'is-active': index === {{ $i }} }">
                    <x-filament::icon :icon="$slide['icon']" class="hero-slide-title-icon" />
                    {{ $slide['label'] }}
                </h2>
            @endforeach
        </div>

        <span class="hero-brand">Retriever Essentials</span>
    </header>

    <div class="hero-progress" wire:ignore>
        <div class="hero-progress-bar" x-ref="progress"></div>
    </div>

    <div class="hero-stage" x-ref="stage" wire:ignore.self>
        @foreach ($slides as $i => $slide)
            <section
                class="hero-slide"
                x-bind:class="{ 'is-active': index === {{ $i }} }"
                wire:ignore.self
                x-bind:aria-hidden="index !== {{ $i }}"
                aria-label="{{ $slide['label'] }}"
            >
                <div class="hero-slide-inner" wire:ignore.self>
                    @foreach ($slide['rows'] as $row)
                        <div
                            class="hero-row"
                            style="grid-template-columns: repeat({{ count($row) }}, minmax(0, 1fr))"
                            @if (collect($row)->every($isChart)) data-chart-row @endif
                        >
                            @foreach ($row as $widget)
                                <div class="hero-cell">
                                    @livewire($widget, ['lazy' => false], key('hero-' . $widget))
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </section>
        @endforeach
    </div>

    <div class="hero-controls" x-ref="controls">
        <x-filament::icon-button icon="heroicon-m-chevron-left" color="gray" label="Previous slide" x-on:click="prev()" />

        <x-filament::icon-button
            icon="heroicon-m-pause"
            color="gray"
            label="Pause"
            x-show="! paused"
            x-on:click="paused = true"
        />
        <x-filament::icon-button
            icon="heroicon-m-play"
            color="gray"
            label="Play"
            x-show="paused"
            x-cloak
            x-on:click="paused = false"
        />

        <x-filament::icon-button icon="heroicon-m-chevron-right" color="gray" label="Next slide" x-on:click="next()" />

        <div class="hero-dots">
            @foreach ($slides as $i => $slide)
                <button
                    type="button"
                    class="hero-dot"
                    x-bind:class="{ 'is-active': index === {{ $i }} }"
                    x-on:click="go({{ $i }})"
                    aria-label="Show {{ $slide['label'] }}"
                    title="{{ $slide['label'] }}"
                ></button>
            @endforeach
        </div>

        <span class="hero-counter" x-text="`${index + 1} / ${count}`"></span>

        <x-filament::icon-button
            icon="heroicon-m-arrows-pointing-out"
            color="gray"
            label="Enter fullscreen"
            tooltip="Fullscreen"
            x-show="! isFullscreen"
            x-on:click="toggleFullscreen()"
            class="hero-fullscreen-btn"
        />
        <x-filament::icon-button
            icon="heroicon-m-arrows-pointing-in"
            color="gray"
            label="Exit fullscreen"
            tooltip="Exit fullscreen (Esc)"
            x-show="isFullscreen"
            x-cloak
            x-on:click="toggleFullscreen()"
            class="hero-fullscreen-btn"
        />
    </div>
</div>

<style>
    /* No page scrolling while the slideshow is open. */
    html.hero-mode,
    html.hero-mode body {
        overflow: hidden;
    }

    /* Give the slides as much height as possible: drop the (empty) page header and tighten padding. */
    .fi-page:has(.hero-slideshow) .fi-header {
        display: none;
    }

    .fi-page:has(.hero-slideshow) .fi-page-header-main-ctn {
        padding-block: 1rem;
    }

    .hero-slideshow {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    /* Fullscreen: the slideshow becomes the whole screen. */
    .hero-slideshow.is-fullscreen {
        background: var(--umbc-white, #fff);
        padding: 1.5rem 2rem;
        border-top: 6px solid var(--umbc-gold, #fdb515);
    }

    .hero-progress {
        height: 4px;
        border-radius: 9999px;
        background: var(--umbc-border, #e5e5e5);
        overflow: hidden;
    }

    /* Filled from empty to full over each slide's time by tick() in the script above. */
    .hero-progress-bar {
        height: 100%;
        width: 100%;
        background: var(--umbc-gold, #fdb515);
        transform-origin: left center;
        transform: scaleX(0);
        will-change: transform;
    }

    .hero-stage {
        position: relative;
        overflow: hidden;
    }

    .hero-slide {
        position: absolute;
        inset: 0;
        opacity: 0;
        visibility: hidden;
        transition: opacity 600ms ease, visibility 600ms;
    }

    .hero-slide.is-active {
        opacity: 1;
        visibility: visible;
    }

    .hero-slide-inner {
        display: flex;
        flex-direction: column;
        gap: 1rem;
        width: 100%;
        transform-origin: top center;
    }

    .hero-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
    }

    /* All titles share one spot and cross-fade with the slides. */
    .hero-titles {
        display: grid;
    }

    .hero-slide-title {
        grid-area: 1 / 1;
        display: flex;
        align-items: center;
        gap: 0.625rem;
        padding-left: 0.75rem;
        border-left: 6px solid var(--umbc-gold, #fdb515);
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--umbc-text, #1a1a1a);
        opacity: 0;
        visibility: hidden;
        transition: opacity 600ms ease, visibility 600ms;
    }

    .hero-slide-title.is-active {
        opacity: 1;
        visibility: visible;
    }

    .hero-slide-title-icon {
        width: 1.75rem;
        height: 1.75rem;
        color: var(--umbc-gold-dark, #d99a00);
    }

    /* The navbar already shows the name, so only show it in fullscreen. */
    .hero-brand {
        display: none;
        font-weight: 700;
        letter-spacing: 0.02em;
        color: var(--umbc-gray, #6b6b6b);
    }

    .is-fullscreen .hero-brand {
        display: block;
    }

    .hero-row {
        display: grid;
        gap: 1rem;
    }

    .hero-cell {
        min-width: 0;
    }

    /* Charts take the height the slideshow gives them instead of a fixed shape. */
    .hero-slide .fi-wi-chart-frame {
        aspect-ratio: auto !important;
        height: var(--hero-chart-height, 300px);
    }

    /* Text values (see .fi-stat-text-value in umbc-theme) at Hero size, still fitted to their card. */
    .hero-slide .fi-stat-text-value .fi-wi-stats-overview-stat-value {
        font-size: min(2.25rem, 9cqi);
    }

    /* The slide title already names the section, so hide a stats widget's own heading. */
    .hero-slide .fi-wi-stats-overview .fi-section-header {
        display: none;
    }

    /* Bigger numbers, for reading from a distance. Kept on one line; fitStatValues() shrinks
       long values (e.g. an org name) just enough to fit their card. */
    .hero-slide .fi-wi-stats-overview-stat-value {
        font-size: 2.25rem;
        line-height: 1.15;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .hero-controls {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.25rem;
    }

    .hero-dots {
        display: flex;
        gap: 0.375rem;
        margin-inline: 0.75rem;
    }

    .hero-dot {
        width: 0.625rem;
        height: 0.625rem;
        border-radius: 9999px;
        background: var(--umbc-border, #e5e5e5);
        transition: background 200ms, transform 200ms;
    }

    .hero-dot.is-active {
        background: var(--umbc-gold, #fdb515);
        transform: scale(1.3);
    }

    .hero-counter {
        font-size: 0.875rem;
        color: var(--umbc-gray, #6b6b6b);
        font-variant-numeric: tabular-nums;
    }

    .hero-fullscreen-btn {
        margin-inline-start: 0.75rem;
    }
</style>
