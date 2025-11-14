// resources/js/enrollment/summary.js
import { selectedDatasetIds } from './selection.js';

export async function updateSelectedDatasetsSummary() {
  const summaryDiv = document.getElementById('selected-datasets-summary');
  const list = document.getElementById('selected-datasets-list');
  const countSpan = document.getElementById('selected-datasets-count');
  const summaryMsg = document.getElementById('selected-datasets-summary-message');

  if (!summaryDiv || !list || !countSpan) return;
  const ids = Array.from(selectedDatasetIds);
  countSpan.textContent = ids.length;
  if (summaryMsg) summaryMsg.textContent = '';

  if (ids.length === 0) {
    summaryDiv.style.display = 'none';
    list.innerHTML = '';
    return;
  }

  list.innerHTML = '';
  ids.forEach(id => {
    const li = document.createElement('li');
    li.className = 'dataset-item';
    li.textContent = `Dataset ID ${id}`;
    list.appendChild(li);
  });

  summaryDiv.style.display = '';
}
