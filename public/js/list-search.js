const studentSearch = document.getElementById('student-search');
const isStudentList = studentSearch !== null;
const searchInput = studentSearch ?? document.getElementById('course-search');
const tableBody = document.getElementById(isStudentList ? 'student-table-body' : 'course-results');
const template = document.getElementById(isStudentList ? 'student-row' : 'course-row');
const status = document.getElementById(isStudentList ? 'student-status' : 'course-status');
const previousButton = document.getElementById('student-previous');
const nextButton = document.getElementById('student-next');
const pageLabel = document.getElementById('student-page');

let searchTimeoutId;
let controller = null;
let currentPage = 1;
let lastPage = 1;

function buildTableRow(record) {
    const row = template.content.firstElementChild.cloneNode(true);

    for (const cell of row.querySelectorAll('[data-field]')) {
        const field = cell.dataset.field;
        cell.textContent = record[field];
    }

    if (!isStudentList) {
        row.querySelector('[data-field="duration"]').textContent = `${record.duration} weeks`;
        row.querySelector('[data-field="fee"]').textContent = Number(record.fee)
            .toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        row.querySelector('[data-field="is_active"]').textContent = record.is_active ? 'Yes' : 'No';
    }

    for (const link of row.querySelectorAll('a')) {
        link.href = link.href.replace('RECORD_ID', encodeURIComponent(record.id));
    }

    const deleteForm = row.querySelector('form');
    deleteForm.action = deleteForm.action.replace('RECORD_ID', encodeURIComponent(record.id));

    return row;
}

function renderRows(records) {
    tableBody.replaceChildren(...records.map(buildTableRow));

    if (records.length === 0) {
        const cell = tableBody.insertRow().insertCell();
        cell.colSpan = template.content.firstElementChild.cells.length;
        cell.textContent = isStudentList ? 'No students found.' : 'No courses found.';
    }
}

function updatePagination(isLoading) {
    if (!isStudentList) {
        return;
    }

    previousButton.disabled = isLoading || currentPage <= 1;
    nextButton.disabled = isLoading || currentPage >= lastPage;
    pageLabel.textContent = `Page ${currentPage} of ${lastPage}`;
}

async function loadResults(page = 1) {
    controller?.abort();
    const requestController = new AbortController();
    controller = requestController;

    const params = new URLSearchParams({ search: searchInput.value.trim() });
    if (isStudentList) {
        params.set('page', page);
    }

    updatePagination(true);
    status.textContent = isStudentList ? 'Loading students…' : 'Searching courses…';

    try {
        const response = await fetch(`${searchInput.dataset.endpoint}?${params}`, {
            headers: { Accept: 'application/json' },
            signal: requestController.signal,
        });

        if (!response.ok) {
            throw new Error(`Request failed (${response.status})`);
        }

        const data = await response.json();
        if (requestController.signal.aborted) {
            return;
        }

        const records = isStudentList ? data.students : data;
        renderRows(records);

        if (isStudentList) {
            currentPage = data.current_page;
            lastPage = data.last_page;
        }

        const recordName = isStudentList ? 'student' : 'course';
        const resultLabel = records.length === 1 ? recordName : `${recordName}s`;
        status.textContent = records.length === 0
            ? tableBody.rows[0].textContent
            : `${records.length} ${resultLabel} shown.`;
    } catch (error) {
        if (error.name !== 'AbortError' && !requestController.signal.aborted) {
            status.textContent = isStudentList
                ? 'Could not load students. Try searching again or reload the page.'
                : 'Could not load courses. Try again or sign in if your session expired.';
            return;
        }
    } finally {
        if (!requestController.signal.aborted) {
            updatePagination(false);
        }
    }
}

searchInput.addEventListener('input', () => {
    clearTimeout(searchTimeoutId);
    controller?.abort();
    updatePagination(true);
    searchTimeoutId = setTimeout(() => loadResults(1), 300);
});

if (isStudentList) {
    previousButton.addEventListener('click', () => {
        if (currentPage > 1) {
            loadResults(currentPage - 1);
        }
    });
    nextButton.addEventListener('click', () => {
        if (currentPage < lastPage) {
            loadResults(currentPage + 1);
        }
    });
    loadResults();
}
