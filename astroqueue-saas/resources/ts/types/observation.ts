export type ObservationStatus =
    | 'draft'
    | 'queued'
    | 'scheduled'
    | 'capturing'
    | 'completed'
    | 'aborted';

export interface ObservationItem {
    id: number;
    target_name: string;
    ra_deg: number;
    dec_deg: number;
    filter: string;
    exposure_sec: number;
    subframes_count: number;
    total_integration_sec: number;
    priority: number;
    status: ObservationStatus;
    max_elevation_deg: number | null;
    scheduled_start: string | null;
    scheduled_end: string | null;
    telescope: {
        id: number;
        code: string;
        name: string;
    };
    requester: string;
}

export interface TimelineBlock {
    id: number;
    telescope_id: number;
    telescope_code: string;
    target_name: string;
    filter: string;
    priority: number;
    start_iso: string;
    end_iso: string;
}

export interface TimelinePayload {
    window_start_iso: string;
    window_end_iso: string;
    telescopes: Array<{ id: number; code: string; name: string; status: string }>;
    blocks: TimelineBlock[];
}