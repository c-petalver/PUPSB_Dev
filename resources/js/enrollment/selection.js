// resources/js/enrollment/selection.js
import { applyFiltersAjax, currentFilters } from './filters.js';
import { updateSelectedDatasetsSummary } from './summary.js';

const DATASET_STORAGE_KEY = 'selectedDatasetIds';
let cachedFilteredIds = [];
let cachedFiltersKey = '';
export let selectedDatasetIds = loadSelectedDatasetIds();

function loadSelectedDatasetIds() {
  try {
    const stored = localStorage.getItem(DATASET_STORAGE_KEY);
    if (stored) return new Set(JSON.parse(stored));
  } catch {}
  return new Set();
}

function saveSelectedDatasetIds() {
  try {
    localStorage.setItem(DATASET_STORAGE_KEY, JSON.stringify(Array.from(selectedDatasetIds)));
  } catch {}
}

export function updateDatasetsDisplay(datasetsHtml, paginationHtml) {
  const tbody = document.getElementById('dataset-table-body');
  const pagDiv = document.getElementById('dataset-pagination');
  if (tbody) tbody.innerHTML = datasetsHtml;
  if (pagDiv) pagDiv.innerHTML = paginationHtml;
  selectedDatasetIds = loadSelectedDatasetIds();
  restoreCheckedDatasets();
  attachDatasetCheckboxLogic();
  updateSelectedDatasetsSummary();
}

function restoreCheckedDatasets() {
  document.querySelectorAll('input.dataset-checkbox').forEach(cb => {
    cb.checked = selectedDatasetIds.has(String(cb.value));
  });
}

export function attachDatasetCheckboxLogic() {
  const selectAll = document.getElementById('select-all-datasets');
  const selectAllLabel = document.getElementById('select-all-label');
  const continueBtn = document.getElementById('continue-btn');

  function getFiltersKey() {
    return JSON.stringify(currentFilters);
  }

  async function fetchAllFilteredIds(force = false) {
    const filtersKey = getFiltersKey();
    if (!force && filtersKey === cachedFiltersKey && cachedFilteredIds.length > 0) {
      return cachedFilteredIds;
    }
    const params = new URLSearchParams();
    if (currentFilters.search) params.append('search', currentFilters.search);
    ['school_years', 'semesters', 'campuses'].forEach(key =>
      currentFilters[key]?.forEach(id => params.append(`${key}[]`, id))
    );
    try {
      const res = await fetch('/enrollmentdata/all-ids?' + params.toString(), {
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
      });
      const data = await res.json();
      if (data.ids) {
        cachedFilteredIds = data.ids.map(String);
        cachedFiltersKey = filtersKey;
        return cachedFilteredIds;
      }
    } catch {}
    cachedFilteredIds = [];
    cachedFiltersKey = filtersKey;
    return [];
  }

  function updateSelectAllLabel() {
    if (!selectAllLabel || !selectAll) return;
    selectAllLabel.textContent =
      selectAll.checked && !selectAll.indeterminate ? 'Unselect All' : 'Select All';
  }

  async function handleSelectAllChange() {
    let allIds = cachedFilteredIds;
    if (!allIds || allIds.length === 0) allIds = await fetchAllFilteredIds();
    const allSelected = allIds.every(id => selectedDatasetIds.has(id));
    if (!allSelected) selectedDatasetIds = new Set(allIds);
    else allIds.forEach(id => selectedDatasetIds.delete(id));

    saveSelectedDatasetIds();
    restoreCheckedDatasets();
    updateSelectedDatasetsSummary();
    updateContinueBtnState();
    updateSelectAllState();
  }

  function updateSelectAllState() {
    if (!selectAll) return;
    let allIds = cachedFilteredIds;
    if (!allIds || allIds.length === 0) {
      fetchAllFilteredIds().then(ids => {
        const allSelected = ids.every(id => selectedDatasetIds.has(id));
        const anySelected = ids.some(id => selectedDatasetIds.has(id));
        selectAll.checked = allSelected;
        selectAll.indeterminate = !allSelected && anySelected;
        updateSelectAllLabel();
      });
      return;
    }
    const allSelected = allIds.every(id => selectedDatasetIds.has(id));
    const anySelected = allIds.some(id => selectedDatasetIds.has(id));
    selectAll.checked = allSelected;
    selectAll.indeterminate = !allSelected && anySelected;
    updateSelectAllLabel();
  }

  function updateContinueBtnState() {
    const anyChecked = selectedDatasetIds.size > 0;
    if (continueBtn) {
      continueBtn.disabled = !anyChecked;
      continueBtn.classList.toggle('disabled', !anyChecked);
    }
  }

  if (selectAll) selectAll.onchange = handleSelectAllChange;

  document.querySelectorAll('input.dataset-checkbox').forEach(cb => {
    cb.addEventListener('change', () => {
      if (cb.checked) selectedDatasetIds.add(cb.value);
      else selectedDatasetIds.delete(cb.value);
      saveSelectedDatasetIds();
      updateSelectAllState();
      updateContinueBtnState();
      updateSelectedDatasetsSummary();
    });
    cb.checked = selectedDatasetIds.has(cb.value);
  });

  setTimeout(() => {
    fetchAllFilteredIds(true).then(() => updateSelectAllState());
  }, 0);

  updateContinueBtnState();
  updateSelectedDatasetsSummary();
}
