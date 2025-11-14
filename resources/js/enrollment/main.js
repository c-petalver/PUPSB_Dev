// resources/js/enrollment/main.js
import { initFilters } from './filters.js';
import { attachDatasetCheckboxLogic } from './selection.js';
import { updateSelectedDatasetsSummary } from './summary.js';

document.addEventListener('DOMContentLoaded', () => {
  console.log('%cEnrollment dataset scripts initialized', 'color:#800000;font-weight:bold');
  initFilters();
  attachDatasetCheckboxLogic();
  updateSelectedDatasetsSummary();
});
