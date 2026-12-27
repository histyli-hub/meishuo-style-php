<?php
/**
 * Clean monochrome/gold industrial SVG icons for equipment categories & pillars.
 */
function render_equipment_icon(string $name): string {
    $icons = [
        'jaw' => '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="6" y="10" width="36" height="18" rx="2"/><path d="M12 10l8 18M36 10l-8 18M8 34h32M12 34a4 4 0 1 0 0 .1M36 34a4 4 0 1 0 0 .1"/><path d="M18 14l4 8" stroke="#FABE00"/></svg>',
        'impact' => '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="24" cy="22" r="11"/><circle cx="24" cy="22" r="3" fill="#FABE00" stroke="#FABE00"/><path d="M16 14l16 16M32 14L16 30M8 38h32"/></svg>',
        'cone' => '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 12h24l-6 18H18L12 12z"/><path d="M24 12v18" stroke="#FABE00"/><path d="M10 34h28M14 38h20"/></svg>',
        'vsi' => '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="12" y="10" width="24" height="20" rx="2"/><path d="M16 20h16M24 10v20" stroke="#FABE00"/><path d="M8 36h32"/></svg>',
        'complex' => '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="6" y="14" width="16" height="14" rx="1"/><rect x="26" y="18" width="16" height="10" rx="1"/><path d="M22 21h4" stroke="#FABE00"/><path d="M6 34h36M10 38h28"/></svg>',
        'screen' => '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M8 24l28-10 4 8-28 10z"/><path d="M12 29l24-9" stroke="#FABE00"/><path d="M10 38h28"/></svg>',
        'wheel' => '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="8" y="12" width="32" height="16" rx="2"/><circle cx="15" cy="34" r="5"/><circle cx="33" cy="34" r="5"/><path d="M15 34h18" stroke="#FABE00"/></svg>',
        'modular' => '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="8" y="22" width="14" height="14"/><rect x="26" y="22" width="14" height="14"/><rect x="17" y="10" width="14" height="12" stroke="#FABE00"/></svg>',
        'washing' => '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M8 20h32v10H8z"/><path d="M12 36c3-2 6 2 9 0s6-2 9 0 6 2 6 0" stroke="#FABE00"/><path d="M16 14l-2 6M24 12v8M32 14l2 6"/></svg>',
        'dust' => '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="12" y="10" width="24" height="24" rx="2"/><path d="M18 16v12M24 16v12M30 16v12" stroke="#FABE00"/><path d="M16 38h16"/></svg>',
        'conveyor' => '<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M8 32L36 14l4 6-28 18z"/><circle cx="10" cy="35" r="3" stroke="#FABE00"/><circle cx="38" cy="17" r="3" stroke="#FABE00"/></svg>',
    ];
    return $icons[$name] ?? $icons['complex'];
}
