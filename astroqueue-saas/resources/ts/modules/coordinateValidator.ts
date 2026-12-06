export interface ParsedCoordinates {
    raDeg: number;
    decDeg: number;
}

export function parseRaToDegrees(input: string): number | null {
    const trimmed = input.trim();
    if (!trimmed) return null;

    // Formato decimal directo (0 a <360)
    if (/^\d+(\.\d+)?$/.test(trimmed)) {
        const val = Number(trimmed);
        return val >= 0 && val < 360 ? Number(val.toFixed(6)) : null;
    }

    // Formato sexagesimal HH:MM:SS.s o HH MM SS
    const parts = trimmed.split(/[:\s]+/).map(Number);
    if (parts.length < 2 || parts.length > 3 || parts.some(Number.isNaN)) {
        return null;
    }

    const [hours, minutes, seconds = 0] = parts;
    if (hours < 0 || hours >= 24 || minutes < 0 || minutes >= 60 || seconds < 0 || seconds >= 60) {
        return null;
    }

    const degrees = (hours + minutes / 60 + seconds / 3600) * 15;
    return Number(degrees.toFixed(6));
}

export function parseDecToDegrees(input: string): number | null {
    const trimmed = input.trim();
    if (!trimmed) return null;

    // Formato decimal directo (-90 a +90)
    if (/^[+-]?\d+(\.\d+)?$/.test(trimmed)) {
        const val = Number(trimmed);
        return val >= -90 && val <= 90 ? Number(val.toFixed(6)) : null;
    }

    // Formato sexagesimal ±DD:MM:SS.s
    const sign = trimmed.startsWith('-') ? -1 : 1;
    const unsigned = trimmed.replace(/^[+-]/, '');
    const parts = unsigned.split(/[:\s]+/).map(Number);

    if (parts.length < 2 || parts.length > 3 || parts.some(Number.isNaN)) {
        return null;
    }

    const [deg, arcmin, arcsec = 0] = parts;
    if (deg < 0 || deg > 90 || arcmin < 0 || arcmin >= 60 || arcsec < 0 || arcsec >= 60) {
        return null;
    }

    const total = sign * (deg + arcmin / 60 + arcsec / 3600);
    return total >= -90 && total <= 90 ? Number(total.toFixed(6)) : null;
}

export function initCoordinateFormHelper(): void {
    const raSexa = document.querySelector<HTMLInputElement>('#ra_sexagesimal');
    const decSexa = document.querySelector<HTMLInputElement>('#dec_sexagesimal');
    const raDegInput = document.querySelector<HTMLInputElement>('#ra_deg');
    const decDegInput = document.querySelector<HTMLInputElement>('#dec_deg');
    const feedback = document.querySelector<HTMLElement>('#coord-feedback');

    if (!raSexa || !decSexa || !raDegInput || !decDegInput || !feedback) return;

    const sync = (): void => {
        const ra = parseRaToDegrees(raSexa.value);
        const dec = parseDecToDegrees(decSexa.value);

        if (ra !== null) raDegInput.value = String(ra);
        if (dec !== null) decDegInput.value = String(dec);

        if (ra !== null && dec !== null) {
            feedback.textContent = `Valid J2000 Coordinates → RA: ${ra.toFixed(4)}° | Dec: ${dec.toFixed(4)}°`;
            feedback.className = 'feedback-ok';
        } else {
            feedback.textContent = 'Enter RA (e.g. 10:45:03.6) and Dec (e.g. -59:41:04) or decimal degrees.';
            feedback.className = 'feedback-warn';
        }
    };

    raSexa.addEventListener('input', sync);
    decSexa.addEventListener('input', sync);
}