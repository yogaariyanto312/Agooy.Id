{{--
    The robot is marked wire:ignore: its mood, eye position and head rotation
    are set from JavaScript as classes and inline custom properties, and a
    Livewire re-render (a failed sign-in, the second-factor step) would morph
    them straight back to what the server rendered.
--}}
{{--
    This view must have exactly one root element. Livewire adopts the first
    element it finds as the component root, so an @vite() call up here would
    hand it the <link> tag instead of the page — and every re-render, including
    the second-factor step, would morph that tag and leave the screen frozen.
    The assets are loaded from the panel's <head> instead (AdminPanelProvider).
--}}
<div class="robot-scene" data-robot-scene>
    <div class="robot-stage">
        <div class="robot" data-robot data-mood="idle" wire:ignore>
            <div class="bubble" data-robot-bubble role="status" aria-live="polite">
                <span data-robot-bubble-text>Halo. Aku Volt. Aku yang jaga panel ini.</span>
            </div>

            <div class="antenna" aria-hidden="true">
                <span class="antenna-rod"></span>
                <span class="antenna-tip"></span>
            </div>

            <div class="head3d" data-robot-head aria-hidden="true">
                <div class="head">
                    <span class="ear ear--l"></span>
                    <span class="ear ear--r"></span>

                    <div class="face face--front">
                        <div class="visor">
                            <div class="eyes" data-robot-eyes>
                                <span class="eye eye--l"></span>
                                <span class="eye eye--r"></span>
                            </div>
                            <span class="cheek cheek--l"></span>
                            <span class="cheek cheek--r"></span>
                            <span class="mouth"></span>
                        </div>
                    </div>

                    <div class="face face--back">
                        <div class="panel">
                            <span class="panel-lights"><i></i><i></i><i></i></span>
                            <div class="meter" data-robot-meter>
                                <i></i><i></i><i></i><i></i>
                            </div>
                            <p class="panel-label" data-robot-panel-label>TIDAK MELIHAT</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="robot-card" data-robot-card>
            <span class="hand hand--l" aria-hidden="true"></span>
            <span class="hand hand--r" aria-hidden="true"></span>

            <h1 class="robot-title">{{ $this->getHeading() }}</h1>

            {{ $this->content }}

            <span class="foot foot--l" aria-hidden="true"></span>
            <span class="foot foot--r" aria-hidden="true"></span>
        </div>
    </div>
</div>
