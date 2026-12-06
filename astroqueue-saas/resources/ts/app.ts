import { initCoordinateFormHelper } from './modules/coordinateValidator';
import { initQueueFilter } from './modules/queueFilter';
import { initNightTimelineCanvas } from './modules/nightTimelineCanvas';

document.addEventListener('DOMContentLoaded', () => {
    initCoordinateFormHelper();
    initQueueFilter();
    void initNightTimelineCanvas();
});