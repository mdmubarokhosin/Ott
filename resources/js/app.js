import './bootstrap';
import { Livewire, Alpine } from '../../vendor/livewire/livewire/dist/livewire.esm';

import tippy from 'tippy.js';

import.meta.glob([
    '../img/**',
    '../fonts/**',
]);

Alpine.directive('clipboard', (el) => {
    let text = el.textContent

    el.addEventListener('click', () => {
        navigator.clipboard.writeText(text)
    })
})

// Note: the Livewire bundle already registers Alpine plugins
// (collapse, persist, focus, intersect, ...), so `x-collapse` works out of the box.
//
// Start Livewire exactly once. The bundle auto-starts on DOMContentLoaded
// when window.livewireScriptConfig is undefined at evaluation time;
// calling start() manually in that case would start it twice and throw
// "Cannot redefine property: $persist".
if (window.livewireScriptConfig !== undefined) {
    Livewire.start()
}

tippy('.tooltip', {
    theme: 'tailwind',
    animation: 'shift-toward',
    duration: 100,
    arrow: true,
});

