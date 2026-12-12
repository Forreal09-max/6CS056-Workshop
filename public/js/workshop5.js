const debounceDelay = 300;

function searchableList(
    input,
    status,
    onResults,
    setBusy = () => {},
    initialPage,
) {
    let timer;
    let activeRequest;

    async function load(page = initialPage) {
        activeRequest?.abort();
        const request = new AbortController();
        activeRequest = request;

        const url = new URL(input.dataset.endpoint, window.location.href);
        url.search = new URLSearchParams({ search: input.value.trim() });
        if (page !== undefined) {
            url.searchParams.set("page", page);
        }

        status.textContent = "Loading…";
        setBusy(true);

        try {
            const response = await fetch(url, {
                headers: { Accept: "application/json" },
                signal: request.signal,
            });
            if (!response.ok) {
                throw new Error(`Request failed (${response.status})`);
            }

            const data = await response.json();
            if (!request.signal.aborted) {
                onResults(data);
                status.textContent = "";
            }
        } catch {
            if (!request.signal.aborted) {
                status.textContent =
                    "Could not load results. Please try again.";
            }
        } finally {
            if (!request.signal.aborted) {
                setBusy(false);
            }
        }
    }

    input.addEventListener("input", () => {
        clearTimeout(timer);
        activeRequest?.abort();
        setBusy(true);
        status.textContent = "Loading…";
        timer = setTimeout(() => load(), debounceDelay);
    });

    return load;
}

function buildTableRow(values, record, deleteTemplate) {
    const row = document.createElement("tr");
    for (const value of values) {
        row.insertCell().textContent = value;
    }
    const actions = row.insertCell();
    for (const [label, url] of [
        ["View", record.show_url],
        ["Edit", record.edit_url],
    ]) {
        const link = document.createElement("a");
        link.href = url;
        link.textContent = label;
        actions.append(link, " ");
    }
    const form = deleteTemplate.content.firstElementChild.cloneNode(true);
    form.action = record.show_url;
    actions.append(form);
    return row;
}

function showRows(body, rows, columns, emptyMessage) {
    body.replaceChildren(...rows);
    if (rows.length === 0) {
        const cell = body.insertRow().insertCell();
        cell.colSpan = columns;
        cell.textContent = emptyMessage;
    }
}

const courseSearch = document.querySelector("#course-search");
if (courseSearch) {
    const body = document.querySelector("#course-results");
    const showOwner = body.dataset.showOwner === "1";
    const deleteTemplate = document.querySelector("#course-delete");

    searchableList(
        courseSearch,
        document.querySelector("#course-status"),
        (courses) => {
            const rows = courses.map((course) =>
                buildTableRow(
                    [
                        course.name,
                        ...(showOwner ? [course.owner ?? ""] : []),
                        `${course.duration} weeks`,
                        course.fee,
                        course.difficulty,
                        course.is_active ? "Yes" : "No",
                    ],
                    course,
                    deleteTemplate,
                ),
            );
            showRows(body, rows, showOwner ? 7 : 6, "No courses found.");
        },
    );
}

const studentSearch = document.querySelector("#student-search");
if (studentSearch) {
    const body = document.querySelector("#student-table-body");
    const previous = document.querySelector("#student-previous");
    const next = document.querySelector("#student-next");
    const label = document.querySelector("#student-page");
    const deleteTemplate = document.querySelector("#student-delete");
    let currentPage = 1;
    let lastPage = 1;
    let appliedSearch;

    const loadStudents = searchableList(
        studentSearch,
        document.querySelector("#student-status"),
        (data) => {
            const rows = data.students.map((student) =>
                buildTableRow(
                    [student.id, student.name, student.email, student.phone],
                    student,
                    deleteTemplate,
                ),
            );
            showRows(body, rows, 5, "No students found.");

            appliedSearch = studentSearch.value.trim();
            currentPage = data.current_page;
            lastPage = data.last_page;
            label.textContent = `Page ${currentPage} of ${lastPage}`;
        },
        (busy) => {
            const canPage =
                !busy && appliedSearch === studentSearch.value.trim();
            previous.disabled = !canPage || currentPage <= 1;
            next.disabled = !canPage || currentPage >= lastPage;
        },
        1,
    );

    previous.addEventListener("click", () => loadStudents(currentPage - 1));
    next.addEventListener("click", () => loadStudents(currentPage + 1));
    loadStudents(1);
}
