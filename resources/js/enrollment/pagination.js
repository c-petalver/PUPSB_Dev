// resources/js/enrollment/pagination.js
import { applyFiltersAjax } from './filters.js';

export function updatePagination(pagination) {
  const container = document.querySelector('.d-flex.justify-content-center.mt-4');
  if (!container) return;

  if (pagination.total === 0) {
    container.innerHTML = '';
    return;
  }

  let html = '<nav><ul class="pagination">';
  const addPage = (i, active = false) => {
    html += `<li class="page-item ${active ? 'active' : ''}">
      <a class="page-link" href="javascript:void(0)" onclick="window.loadPage(${i})">${i}</a>
    </li>`;
  };

  if (pagination.prev_page_url)
    html += `<li class="page-item"><a class="page-link" href="javascript:void(0)" onclick="window.loadPage(${pagination.current_page - 1})">&laquo;</a></li>`;
  else html += `<li class="page-item disabled"><span class="page-link">&laquo;</span></li>`;

  const start = Math.max(1, pagination.current_page - 2);
  const end = Math.min(pagination.last_page, pagination.current_page + 2);
  if (start > 1) addPage(1);

 for (let i = start; i <= end; i++) {
  const isActive = i === pagination.current_page;
  html += `<li class="page-item ${isActive ? 'active' : ''}">
    <a class="page-link" href="javascript:void(0)" 
       onclick="window.loadPage(${i})" 
       style="${isActive ? 'background-color:#800000;border-color:#800000;color:#fff;' : ''}">
       ${i}
    </a>
  </li>`;
}

  if (end < pagination.last_page) addPage(pagination.last_page);

  if (pagination.next_page_url)
    html += `<li class="page-item"><a class="page-link" href="javascript:void(0)" onclick="window.loadPage(${pagination.current_page + 1})">&raquo;</a></li>`;
  else html += `<li class="page-item disabled"><span class="page-link">&raquo;</span></li>`;

  html += '</ul></nav>';
  container.innerHTML = html;
}

window.loadPage = page => {
  applyFiltersAjax(page);
  window.scrollTo({ top: 0, behavior: 'smooth' });
};
