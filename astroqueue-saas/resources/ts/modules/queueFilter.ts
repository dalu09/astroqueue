import type { ObservationItem } from '../types/observation';

interface ApiResponse {
    observatory: string;
    count: number;
    data: ObservationItem[];
}

export function initQueueFilter(): void {
    const tableBody = document.querySelector<HTMLTableSectionElement>('#observations-tbody');
    const statusSelect = document.querySelector<HTMLSelectElement>('#filter-status');
    const telescopeSelect = document.querySelector<HTMLSelectElement>('#filter-telescope');
    const searchInput = document.querySelector<HTMLInputElement>('#filter-search');
    const countBadge = document.querySelector<HTMLElement>('#queue-count-badge');

    if (!tableBody || !statusSelect || !telescopeSelect || !searchInput) return;

    let debounceTimer: number | undefined;

    const fetchAndRender = async (): Promise<void> => {
        const params = new URLSearchParams();
        if (statusSelect.value) params.set('status', statusSelect.value);
        if (telescopeSelect.value) params.set('telescope_id', telescopeSelect.value);
        if (searchInput.value.trim()) params.set('search', searchInput.value.trim());

        const response = await fetch(`/api/internal/observations?${params.toString()}`, {
            headers: { Accept: 'application/json' },
        });

        if (!response.ok) return;

        const payload: ApiResponse = await response.json();
        if (countBadge) countBadge.textContent = `${payload.count} requests`;

        tableBody.innerHTML = payload.data
            .map(
                (item) => `
                <tr>
                    <td><span class="badge badge-p${item.priority}">P${item.priority}</span></td>
                    <td>
                        <strong>${escapeHtml(item.target_name)}</strong><br>
                        <small class="muted">RA ${item.ra_deg.toFixed(2)}° / Dec ${item.dec_deg.toFixed(2)}°</small>
                    </td>
                    <td><code>${escapeHtml(item.telescope.code)}</code></td>
                    <td><span class="chip">${escapeHtml(item.filter)}</span></td>
                    <td>${item.subframes_count} × ${item.exposure_sec}s (${Math.round(item.total_integration_sec / 60)}m)</td>
                    <td>${item.max_elevation_deg !== null ? `${item.max_elevation_deg}°` : '—'}</td>
                    <td><span class="status status-${item.status}">${item.status.toUpperCase()}</span></td>
                    <td>${escapeHtml(item.requester)}</td>
                </tr>`
            )
            .join('');
    };

    statusSelect.addEventListener('change', () => void fetchAndRender());
    telescopeSelect.addEventListener('change', () => void fetchAndRender());
    searchInput.addEventListener('input', () => {
        window.clearTimeout(debounceTimer);
        debounceTimer = window.setTimeout(() => void fetchAndRender(), 250);
    });
}

function escapeHtml(raw: string): string {
    return raw
        .replaceAll('&', '&amp;')
        .replaceAll('<', '&lt;')
        .replaceAll('>', '&gt;')
        .replaceAll('"', '&quot;');
}