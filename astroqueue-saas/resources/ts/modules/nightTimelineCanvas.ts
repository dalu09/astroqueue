import type { TimelinePayload } from '../types/observation';

export async function initNightTimelineCanvas(): Promise<void> {
    const canvas = document.querySelector<HTMLCanvasElement>('#night-timeline-canvas');
    if (!canvas) return;

    const ctx = canvas.getContext('2d');
    if (!ctx) return;

    const response = await fetch('/api/internal/timeline', {
        headers: { Accept: 'application/json' },
    });
    if (!response.ok) return;

    const payload: TimelinePayload = await response.json();
    const startMs = Date.parse(payload.window_start_iso);
    const endMs = Date.parse(payload.window_end_iso);
    const spanMs = Math.max(1, endMs - startMs);

    const leftPad = 130;
    const topPad = 34;
    const rowHeight = 46;
    const width = canvas.width;
    const height = Math.max(140, topPad + payload.telescopes.length * rowHeight + 20);
    canvas.height = height;

    // Fondo oscuro estilo consola astronómica
    ctx.fillStyle = '#0b1120';
    ctx.fillRect(0, 0, width, height);

    const chartWidth = width - leftPad - 20;

    // Marcas horarias UTC
    ctx.font = '11px monospace';
    ctx.fillStyle = '#94a3b8';
    ctx.strokeStyle = '#1e293b';
    for (let h = 0; h <= 12; h += 2) {
        const x = leftPad + (h / 12) * chartWidth;
        const tickDate = new Date(startMs + h * 3600 * 1000);
        const label = `${String(tickDate.getUTCHours()).padStart(2, '0')}:00Z`;
        ctx.fillText(label, x - 16, 20);
        ctx.beginPath();
        ctx.moveTo(x, topPad - 6);
        ctx.lineTo(x, height - 10);
        ctx.stroke();
    }

    // Filas por telescopio
    payload.telescopes.forEach((scope, idx) => {
        const y = topPad + idx * rowHeight;
        ctx.fillStyle = '#e2e8f0';
        ctx.font = 'bold 12px sans-serif';
        ctx.fillText(scope.code, 14, y + 24);

        ctx.strokeStyle = '#1e293b';
        ctx.strokeRect(leftPad, y + 4, chartWidth, rowHeight - 10);

        const blocks = payload.blocks.filter((b) => b.telescope_id === scope.id);
        blocks.forEach((block) => {
            const bStart = Math.max(startMs, Date.parse(block.start_iso));
            const bEnd = Math.min(endMs, Date.parse(block.end_iso));
            if (bEnd <= bStart) return;

            const bx = leftPad + ((bStart - startMs) / spanMs) * chartWidth;
            const bw = Math.max(24, ((bEnd - bStart) / spanMs) * chartWidth);

            ctx.fillStyle = block.priority === 1 ? '#0ea5e9' : '#6366f1';
            ctx.fillRect(bx, y + 7, bw, rowHeight - 16);

            ctx.fillStyle = '#ffffff';
            ctx.font = '11px sans-serif';
            ctx.fillText(`${block.target_name} [${block.filter}]`, bx + 6, y + 24, bw - 10);
        });
    });
}