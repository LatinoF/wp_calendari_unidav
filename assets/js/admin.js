(function () {
    'use strict';

    function bindCopyButton(button) {
        button.addEventListener('click', function () {
            var target = document.getElementById(button.getAttribute('data-copy-target'));
            if (!target) {
                return;
            }

            target.select();
            navigator.clipboard.writeText(target.value).then(function () {
                var icon = button.querySelector('.ti');
                button.classList.add('is-copied');
                button.title = 'Copiato';
                if (icon) {
                    icon.classList.remove('ti-copy');
                    icon.classList.add('ti-check');
                }
                window.setTimeout(function () {
                    button.classList.remove('is-copied');
                    button.title = 'Copia';
                    if (icon) {
                        icon.classList.remove('ti-check');
                        icon.classList.add('ti-copy');
                    }
                }, 1400);
            });
        });
    }

    document.querySelectorAll('[data-copy-target]').forEach(bindCopyButton);

    document.querySelectorAll('[data-file-picker]').forEach(function (picker) {
        var input = picker.querySelector('input[type="file"]');
        var fileName = picker.querySelector('[data-file-picker-name]');
        if (!input || !fileName) {
            return;
        }

        input.addEventListener('change', function () {
            var file = input.files && input.files[0];
            var selectedName = file ? file.name : 'Nessun file selezionato';
            if ('value' in fileName) {
                fileName.value = selectedName;
            } else {
                fileName.textContent = selectedName;
            }
        });
    });

    var dataDangerDialog = document.querySelector('[data-data-danger-dialog]');
    if (dataDangerDialog) {
        var dangerForm = dataDangerDialog.querySelector('[data-danger-form]');
        var dangerInput = dataDangerDialog.querySelector('[data-danger-confirm]');
        var dangerSubmit = dataDangerDialog.querySelector('[data-danger-submit]');
        var dangerNonce = dataDangerDialog.querySelector('[data-danger-nonce]');
        var dangerDescription = dataDangerDialog.querySelector('[data-danger-description]');
        var dangerExamsAction = dataDangerDialog.querySelector('[data-danger-exams-action]');
        var dangerDegreeAction = dataDangerDialog.querySelector('[data-danger-degree-action]');

        function resetDangerDialog() {
            if (dangerInput) {
                dangerInput.value = '';
            }
            if (dangerSubmit) {
                dangerSubmit.disabled = true;
            }
            if (dangerNonce) {
                dangerNonce.value = '';
            }
            if (dangerExamsAction) {
                dangerExamsAction.value = '';
            }
            if (dangerDegreeAction) {
                dangerDegreeAction.value = '';
            }
        }

        document.querySelectorAll('[data-open-data-danger]').forEach(function (button) {
            button.addEventListener('click', function () {
                var action = button.getAttribute('data-danger-action') || '';
                var description = button.getAttribute('data-danger-description') || '';
                if (!dangerForm || !dangerInput || !dangerSubmit) {
                    return;
                }

                resetDangerDialog();
                if (dangerDescription) {
                    dangerDescription.textContent = description;
                }
                if (dangerNonce) {
                    dangerNonce.value = button.getAttribute('data-danger-nonce') || '';
                }
                if (dangerExamsAction) {
                    dangerExamsAction.value = 'exams' === action ? '1' : '';
                }
                if (dangerDegreeAction) {
                    dangerDegreeAction.value = 'degree' === action ? '1' : '';
                }

                if (typeof dataDangerDialog.showModal === 'function') {
                    dataDangerDialog.showModal();
                } else {
                    dataDangerDialog.setAttribute('open', '');
                }
                dangerInput.focus({ preventScroll: true });
            });
        });

        if (dangerInput && dangerSubmit) {
            dangerInput.addEventListener('input', function () {
                dangerSubmit.disabled = 'CANCELLA' !== dangerInput.value;
            });
        }

        if (dangerForm && dangerInput) {
            dangerForm.addEventListener('submit', function (event) {
                if ('CANCELLA' !== dangerInput.value) {
                    event.preventDefault();
                }
            });
        }

        var dangerCancel = dataDangerDialog.querySelector('[data-danger-cancel]');
        if (dangerCancel) {
            dangerCancel.addEventListener('click', function () {
                if (typeof dataDangerDialog.close === 'function') {
                    dataDangerDialog.close();
                } else {
                    dataDangerDialog.removeAttribute('open');
                }
            });
        }

        dataDangerDialog.addEventListener('close', resetDangerDialog);
    }

    function cancelNoticeDismissal(notice) {
        if (notice && notice.calendariDismissTimer) {
            window.clearTimeout(notice.calendariDismissTimer);
            notice.calendariDismissTimer = null;
        }
    }

    function dismissNotice(notice) {
        cancelNoticeDismissal(notice);
        if (!notice || !notice.parentNode) {
            return;
        }

        notice.classList.add('is-dismissing');
        window.setTimeout(function () {
            if (notice.parentNode) {
                notice.parentNode.removeChild(notice);
            }
        }, 240);
    }

    function scheduleNoticeDismissal(notice, delay) {
        cancelNoticeDismissal(notice);
        notice.classList.remove('is-dismissing');
        notice.calendariDismissTimer = window.setTimeout(function () {
            dismissNotice(notice);
        }, delay);
    }

    document.querySelectorAll('[data-calendari-auto-dismiss]').forEach(function (notice) {
        var delay = parseInt(notice.getAttribute('data-calendari-auto-dismiss'), 10);
        scheduleNoticeDismissal(notice, Number.isFinite(delay) && delay > 0 ? delay : 5000);
    });

    var filterRequestId = 0;
    var infiniteScrollObserver = 'IntersectionObserver' in window
        ? new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) {
                    return;
                }
                var results = entry.target.closest('[data-filter-results]');
                var form = entry.target.calendariFilterForm;
                if (results && form) {
                    loadNextFilterPage(form, results);
                }
            });
        }, { rootMargin: '320px 0px' })
        : null;

    function updateClearFilterButton(form) {
        var button = form.querySelector('[data-clear-filters]');
        if (!button) {
            return;
        }

        var hasActiveFilters = Array.prototype.slice.call(form.querySelectorAll('[data-dropdown-value]')).some(function (input) {
            return input.value !== (input.getAttribute('data-default-value') || '');
        });
        button.disabled = !hasActiveFilters;
    }

    function updateFilterAddress(form) {
        if (!window.history || !window.URL) {
            return;
        }

        var url = new URL(window.location.href);
        var tab = form.querySelector('[name="tab"]');
        if (tab) {
            url.searchParams.set('tab', tab.value);
        }
        form.querySelectorAll('[data-dropdown-value]').forEach(function (input) {
            var defaultValue = input.getAttribute('data-default-value') || '';
            if (input.value === defaultValue || '' === input.value) {
                url.searchParams.delete(input.name);
            } else {
                url.searchParams.set(input.name, input.value);
            }
        });
        url.searchParams.delete('paged');
        window.history.replaceState(null, '', url.href);
    }

    function observeFilterSentinel(form, results) {
        var sentinel = results.querySelector('[data-infinite-scroll-sentinel]');
        if (!sentinel) {
            return;
        }
        sentinel.calendariFilterForm = form;
        if (!infiniteScrollObserver) {
            return;
        }
        infiniteScrollObserver.unobserve(sentinel);
        if ('1' === results.getAttribute('data-has-more') && '1' !== results.getAttribute('data-restoring')) {
            infiniteScrollObserver.observe(sentinel);
        }
    }

    function loadNextFilterPage(form, results) {
        if ('1' !== results.getAttribute('data-has-more')
            || '1' === results.getAttribute('data-loading')
            || '1' === results.getAttribute('data-restoring')
        ) {
            return;
        }
        var nextPage = Math.max(2, parseInt(results.getAttribute('data-next-page'), 10) || 2);
        submitAjaxFilters(form, nextPage, true);
    }

    function finishFilterRestore(form, results) {
        var scrollPosition = Math.max(0, parseInt(results.getAttribute('data-restore-scroll'), 10) || 0);
        results.removeAttribute('data-restoring');
        results.removeAttribute('data-restore-pages');
        results.removeAttribute('data-restore-scroll');
        updateFilterAddress(form);
        window.requestAnimationFrame(function () {
            window.scrollTo(0, scrollPosition);
            observeFilterSentinel(form, results);
        });
    }

    function beginFilterRestore(form, results) {
        var targetPages = Math.max(1, parseInt(results.getAttribute('data-restore-pages'), 10) || 1);
        var scrollPosition = Math.max(0, parseInt(results.getAttribute('data-restore-scroll'), 10) || 0);
        if (targetPages <= 1 && scrollPosition <= 0) {
            observeFilterSentinel(form, results);
            return;
        }

        results.setAttribute('data-restoring', '1');
        if (targetPages <= 1 || '1' !== results.getAttribute('data-has-more')) {
            finishFilterRestore(form, results);
            return;
        }

        submitAjaxFilters(form, 2, true);
    }

    function checkFallbackInfiniteScroll() {
        if (infiniteScrollObserver) {
            return;
        }
        document.querySelectorAll('form[data-ajax-filters]').forEach(function (form) {
            var card = form.closest('.calendari-card');
            var results = card ? card.querySelector('[data-filter-results]') : null;
            var sentinel = results ? results.querySelector('[data-infinite-scroll-sentinel]') : null;
            if (!sentinel || !sentinel.getClientRects().length) {
                return;
            }
            if (sentinel.getBoundingClientRect().top < window.innerHeight + 320) {
                loadNextFilterPage(form, results);
            }
        });
    }

    function appendFilterPage(items, html) {
        var pageContainer = document.createElement('div');
        pageContainer.innerHTML = html || '';
        var currentBody = items.querySelector('.calendari-admin-table tbody');
        var pageRows = pageContainer.querySelectorAll('.calendari-admin-table tbody tr');

        if (currentBody && pageRows.length) {
            Array.prototype.forEach.call(pageRows, function (row) {
                currentBody.appendChild(row);
            });
            return;
        }

        items.insertAdjacentHTML('beforeend', html || '');
    }

    function insertRecordRow(items, row) {
        var tbody = items.querySelector('.calendari-admin-table tbody');
        if (!tbody) {
            items.innerHTML = '';
            var tableContainer = document.createElement('div');
            tableContainer.innerHTML = row.parentNode && row.parentNode.parentNode && row.parentNode.parentNode.parentNode
                ? row.parentNode.parentNode.parentNode.outerHTML
                : '';
            var table = tableContainer.querySelector('.calendari-admin-table');
            if (table) {
                var tableBody = table.querySelector('tbody');
                if (tableBody) {
                    tableBody.innerHTML = '';
                    tableBody.appendChild(row);
                    items.appendChild(tableContainer.firstElementChild);
                    return;
                }
            }
            return;
        }

        var rowDate = row.getAttribute('data-sort-date') || '';
        var rowId = parseInt(row.getAttribute('data-record-id'), 10) || 0;
        var beforeRow = Array.prototype.find.call(tbody.querySelectorAll('tr[data-record-id]'), function (candidate) {
            var candidateDate = candidate.getAttribute('data-sort-date') || '';
            var candidateId = parseInt(candidate.getAttribute('data-record-id'), 10) || 0;
            return rowDate < candidateDate || (rowDate === candidateDate && rowId < candidateId);
        });
        tbody.insertBefore(row, beforeRow || null);
    }

    function updateSavedRecord(form, data) {
        var card = form.closest('.calendari-card');
        var items = card ? card.querySelector('[data-filter-items]') : null;
        if (!items) {
            return;
        }

        var currentRow = items.querySelector('tr[data-record-id="' + String(data.id) + '"]');
        if (currentRow && !data.matches_filters) {
            currentRow.remove();
        } else if (data.matches_filters && data.html) {
            var updatedContainer = document.createElement('div');
            updatedContainer.innerHTML = data.html;
            var updatedRow = updatedContainer.querySelector('.calendari-admin-table tbody tr[data-record-id]');
            if (updatedRow) {
                if (currentRow) {
                    currentRow.replaceWith(updatedRow);
                } else if (data.is_new) {
                    insertRecordRow(items, updatedRow);
                }
            }
        }

        var status = card.querySelector('[data-filter-status]');
        if (status) {
            status.textContent = data.message || '';
        }
    }

    function submitAdminModal(form, closeModal, action) {
        var settings = window.CalendariAdmin || {};
        var errorStatus = form.querySelector('[data-modal-save-status]');
        var saveButton = form.querySelector('button[type="submit"]');
        var scrollPosition = Math.max(0, Math.round(window.scrollY || window.pageYOffset || 0));
        var payload = new FormData(form);
        payload.delete('calendari_save');
        payload.delete('calendari_degree_save');
        payload.set('action', action);
        if (errorStatus) {
            errorStatus.hidden = true;
            errorStatus.textContent = '';
        }
        if (saveButton) {
            saveButton.disabled = true;
        }
        form.setAttribute('aria-busy', 'true');

        fetch(settings.ajaxUrl, {
            method: 'POST',
            credentials: 'same-origin',
            body: payload,
        }).then(function (response) {
            return response.json().then(function (data) {
                if (!response.ok || !data.success) {
                    throw new Error(data && data.data && data.data.message ? data.data.message : (settings.modalSaveError || 'Unable to save the record.'));
                }
                return data.data;
            });
        }).then(function (data) {
            updateSavedRecord(form, data);
            if (typeof closeModal === 'function') {
                closeModal();
            }
            window.requestAnimationFrame(function () {
                window.scrollTo(0, scrollPosition);
            });
        }).catch(function (error) {
            if (errorStatus) {
                errorStatus.textContent = error.message || settings.modalSaveError || 'Unable to save the record.';
                errorStatus.hidden = false;
            }
        }).finally(function () {
            if (saveButton) {
                saveButton.disabled = false;
            }
            form.removeAttribute('aria-busy');
        });
    }

    function initializeDatePickers() {
        var settings = window.CalendariAdmin || {};
        var locale = document.documentElement.lang || navigator.language || 'en-GB';
        var format = settings.dateFormat || 'd/m/Y';

        function parseIsoDate(value) {
            var match = /^(\d{4})-(\d{2})-(\d{2})$/.exec(value || '');
            if (!match) {
                return null;
            }
            var date = new Date(Number(match[1]), Number(match[2]) - 1, Number(match[3]));
            return date.getFullYear() === Number(match[1])
                && date.getMonth() === Number(match[2]) - 1
                && date.getDate() === Number(match[3])
                ? date
                : null;
        }

        function isoDate(date) {
            return date.getFullYear() + '-'
                + String(date.getMonth() + 1).padStart(2, '0') + '-'
                + String(date.getDate()).padStart(2, '0');
        }

        function formatDisplayDate(date) {
            var day = String(date.getDate()).padStart(2, '0');
            var month = String(date.getMonth() + 1).padStart(2, '0');
            var year = String(date.getFullYear());
            if ('d-m-Y' === format) {
                return day + '-' + month + '-' + year;
            }
            if ('Y-m-d' === format) {
                return year + '-' + month + '-' + day;
            }
            if ('m/d/Y' === format) {
                return month + '/' + day + '/' + year;
            }
            if ('long_italian' === format) {
                return new Intl.DateTimeFormat(locale, { day: 'numeric', month: 'long', year: 'numeric' }).format(date);
            }
            return day + '/' + month + '/' + year;
        }

        function placeholderForFormat() {
            return {
                'd-m-Y': 'GG-MM-AAAA',
                'Y-m-d': 'AAAA-MM-GG',
                'm/d/Y': 'MM/GG/AAAA',
            }[format] || 'GG/MM/AAAA';
        }

        var italianMonths = ['gennaio', 'febbraio', 'marzo', 'aprile', 'maggio', 'giugno', 'luglio', 'agosto', 'settembre', 'ottobre', 'novembre', 'dicembre'];

        function buildDate(year, month, day) {
            if (year < 100) {
                year += 2000;
            }
            var date = new Date(year, month - 1, day);
            return date.getFullYear() === year && date.getMonth() === month - 1 && date.getDate() === day ? date : null;
        }

        function parseTypedDate(text) {
            var clean = (text || '').trim().toLowerCase();
            var match;
            if (!clean) {
                return null;
            }
            if ((match = /^(\d{4})[-\/.](\d{1,2})[-\/.](\d{1,2})$/.exec(clean))) {
                return buildDate(Number(match[1]), Number(match[2]), Number(match[3]));
            }
            if ((match = /^(\d{1,2})[-\/.\s](\d{1,2})[-\/.\s](\d{2}|\d{4})$/.exec(clean))) {
                var first = Number(match[1]);
                var second = Number(match[2]);
                return 'm/d/Y' === format
                    ? buildDate(Number(match[3]), first, second)
                    : buildDate(Number(match[3]), second, first);
            }
            if ((match = /^(\d{1,2})\s+([a-zà-ù]+)\s+(\d{4})$/.exec(clean))) {
                var monthIndex = italianMonths.indexOf(match[2]);
                return monthIndex >= 0 ? buildDate(Number(match[3]), monthIndex + 1, Number(match[1])) : null;
            }
            return null;
        }

        function syncDatePickerDisplays(container) {
            var scope = container || document;
            scope.querySelectorAll('[data-date-picker]').forEach(function (picker) {
                if (picker.calendariSyncDisplay) {
                    picker.calendariSyncDisplay();
                }
            });
        }

        document.querySelectorAll('[data-date-picker]').forEach(function (picker) {
            var display = picker.querySelector('[data-date-display]');
            var value = picker.querySelector('[data-date-value]');
            var toggle = picker.querySelector('[data-date-toggle]');
            var popover = picker.querySelector('[data-date-popover]');
            var monthLabel = picker.querySelector('[data-date-month-year]');
            var weekdays = picker.querySelector('[data-date-weekdays]');
            var days = picker.querySelector('[data-date-days]');
            var previous = picker.querySelector('[data-date-prev]');
            var next = picker.querySelector('[data-date-next]');
            var removeDate = picker.querySelector('[data-date-remove]');
            var cancelDate = picker.querySelector('[data-date-cancel]');
            if (!display || !value || !toggle || !popover || !monthLabel || !weekdays || !days) {
                return;
            }

            var today = new Date();
            var selected = parseIsoDate(value.value);
            var visibleMonth = selected
                ? new Date(selected.getFullYear(), selected.getMonth(), 1)
                : new Date(today.getFullYear(), today.getMonth(), 1);
            var weekdayFormatter = new Intl.DateTimeFormat(locale, { weekday: 'short' });
            var accessibleDateFormatter = new Intl.DateTimeFormat(locale, { dateStyle: 'full' });

            function positionPopover() {
                var anchor = picker.getBoundingClientRect();
                var panel = popover.getBoundingClientRect();
                var left = Math.max(8, Math.min(anchor.left, window.innerWidth - panel.width - 8));
                var top = anchor.bottom + 6;
                if (top + panel.height > window.innerHeight - 8) {
                    top = anchor.top - panel.height - 6;
                }
                popover.style.left = Math.max(8, left) + 'px';
                popover.style.top = Math.max(8, top) + 'px';
            }

            function syncDisplay() {
                var date = parseIsoDate(value.value);
                display.value = date ? formatDisplayDate(date) : '';
                display.placeholder = placeholderForFormat();
                display.removeAttribute('aria-invalid');
            }

            function activeMarkers() {
                var list = [];
                try {
                    list = JSON.parse(picker.getAttribute('data-date-markers') || '[]');
                } catch (error) {
                    list = [];
                }
                return list.map(function (marker) {
                    var input = document.getElementById(marker.id);
                    return input && parseIsoDate(input.value) ? { iso: input.value, type: marker.type, label: marker.label } : null;
                }).filter(Boolean);
            }

            function markerIso() {
                var markers = activeMarkers();
                var exam = markers.filter(function (marker) { return 'exam' === marker.type; })[0];
                return exam ? exam.iso : (markers[0] ? markers[0].iso : '');
            }

            function commitTypedDate() {
                var text = display.value.trim();
                if (!text) {
                    if ('1' === picker.getAttribute('data-date-required') && value.value) {
                        syncDisplay();
                        return;
                    }
                    if (value.value) {
                        value.value = '';
                        value.dispatchEvent(new Event('input', { bubbles: true }));
                        value.dispatchEvent(new Event('change', { bubbles: true }));
                    }
                    syncDisplay();
                    return;
                }
                var date = parseTypedDate(text);
                if (!date) {
                    syncDisplay();
                    display.setAttribute('aria-invalid', 'true');
                    return;
                }
                if (isoDate(date) !== value.value) {
                    value.value = isoDate(date);
                    value.dispatchEvent(new Event('input', { bubbles: true }));
                    value.dispatchEvent(new Event('change', { bubbles: true }));
                }
                syncDisplay();
            }

            function closePicker(returnFocus) {
                if (typeof popover.hidePopover === 'function' && popover.matches(':popover-open')) {
                    popover.hidePopover();
                }
                popover.hidden = true;
                display.setAttribute('aria-expanded', 'false');
                toggle.setAttribute('aria-expanded', 'false');
                window.removeEventListener('resize', positionPopover);
                window.removeEventListener('scroll', positionPopover, true);
                if (returnFocus) {
                    display.focus();
                }
            }

            function chooseDate(date) {
                value.value = isoDate(date);
                syncDisplay();
                value.dispatchEvent(new Event('input', { bubbles: true }));
                value.dispatchEvent(new Event('change', { bubbles: true }));
                closePicker(true);
            }

            function focusDate(date) {
                var button = days.querySelector('[data-date-value="' + isoDate(date) + '"]');
                if (button) {
                    button.focus({ preventScroll: true });
                }
            }

            function renderCalendar(focusIso) {
                var markers = activeMarkers();
                monthLabel.textContent = new Intl.DateTimeFormat(locale, { month: 'long', year: 'numeric' }).format(visibleMonth);
                weekdays.replaceChildren();
                days.replaceChildren();

                for (var weekday = 0; weekday < 7; weekday++) {
                    var weekdayDate = new Date(2024, 0, 1 + weekday);
                    var weekdayLabel = document.createElement('span');
                    weekdayLabel.setAttribute('role', 'columnheader');
                    weekdayLabel.textContent = weekdayFormatter.format(weekdayDate);
                    weekdays.appendChild(weekdayLabel);
                }

                var year = visibleMonth.getFullYear();
                var month = visibleMonth.getMonth();
                var firstWeekday = (new Date(year, month, 1).getDay() + 6) % 7;
                var daysInMonth = new Date(year, month + 1, 0).getDate();
                for (var blank = 0; blank < firstWeekday; blank++) {
                    var emptyCell = document.createElement('span');
                    emptyCell.className = 'calendari-date-picker-empty';
                    emptyCell.setAttribute('aria-hidden', 'true');
                    days.appendChild(emptyCell);
                }

                for (var dayNumber = 1; dayNumber <= daysInMonth; dayNumber++) {
                    var date = new Date(year, month, dayNumber);
                    var dayValue = isoDate(date);
                    var dayButton = document.createElement('button');
                    dayButton.type = 'button';
                    dayButton.className = 'calendari-date-picker-day';
                    dayButton.setAttribute('role', 'gridcell');
                    dayButton.setAttribute('data-date-value', dayValue);
                    dayButton.setAttribute('aria-label', accessibleDateFormatter.format(date));
                    dayButton.setAttribute('aria-selected', value.value === dayValue ? 'true' : 'false');
                    dayButton.tabIndex = value.value === dayValue ? 0 : -1;
                    dayButton.textContent = String(dayNumber);
                    if (dayValue === isoDate(today)) {
                        dayButton.classList.add('is-today');
                    }
                    if (value.value === dayValue) {
                        dayButton.classList.add('is-selected');
                    }
                    var dayMarkers = markers.filter(function (marker) { return marker.iso === dayValue; });
                    if (dayMarkers.length) {
                        var labels = dayMarkers.map(function (marker) { return marker.label; }).join(', ');
                        var dots = document.createElement('span');
                        dots.className = 'calendari-date-picker-dots';
                        dots.setAttribute('aria-hidden', 'true');
                        dayMarkers.forEach(function (marker) {
                            var dot = document.createElement('i');
                            dot.className = 'calendari-date-picker-dot is-' + marker.type;
                            dots.appendChild(dot);
                        });
                        dayButton.appendChild(dots);
                        dayButton.setAttribute('aria-label', accessibleDateFormatter.format(date) + ' - ' + labels);
                        dayButton.title = labels;
                    }
                    dayButton.addEventListener('click', function (event) {
                        chooseDate(parseIsoDate(event.currentTarget.getAttribute('data-date-value')));
                    });
                    dayButton.addEventListener('keydown', function (event) {
                        var offsets = { ArrowLeft: -1, ArrowRight: 1, ArrowUp: -7, ArrowDown: 7 };
                        if (!offsets[event.key]) {
                            if ('Escape' === event.key) {
                                event.preventDefault();
                                closePicker(true);
                            }
                            return;
                        }
                        event.preventDefault();
                        var currentDate = parseIsoDate(event.currentTarget.getAttribute('data-date-value'));
                        currentDate.setDate(currentDate.getDate() + offsets[event.key]);
                        visibleMonth = new Date(currentDate.getFullYear(), currentDate.getMonth(), 1);
                        renderCalendar(isoDate(currentDate));
                    });
                    days.appendChild(dayButton);
                }

                var trailingBlanks = (7 - (days.children.length % 7)) % 7;
                for (var trailing = 0; trailing < trailingBlanks; trailing++) {
                    var trailingCell = document.createElement('span');
                    trailingCell.className = 'calendari-date-picker-empty';
                    trailingCell.setAttribute('aria-hidden', 'true');
                    days.appendChild(trailingCell);
                }

                var target = focusIso || value.value || isoDate(new Date(year, month, Math.min(today.getDate(), daysInMonth)));
                focusDate(parseIsoDate(target));
            }

            function openPicker() {
                selected = parseIsoDate(value.value) || parseIsoDate(markerIso());
                visibleMonth = selected
                    ? new Date(selected.getFullYear(), selected.getMonth(), 1)
                    : new Date(today.getFullYear(), today.getMonth(), 1);
                popover.hidden = false;
                if (typeof popover.showPopover === 'function' && !popover.matches(':popover-open')) {
                    popover.showPopover();
                }
                display.setAttribute('aria-expanded', 'true');
                toggle.setAttribute('aria-expanded', 'true');
                renderCalendar();
                positionPopover();
                window.addEventListener('resize', positionPopover);
                window.addEventListener('scroll', positionPopover, true);
            }

            picker.calendariSyncDisplay = syncDisplay;
            syncDisplay();
            display.addEventListener('change', commitTypedDate);
            display.addEventListener('input', function () {
                display.removeAttribute('aria-invalid');
            });
            toggle.addEventListener('click', function () {
                if (popover.hidden) {
                    openPicker();
                } else {
                    closePicker(false);
                }
            });
            popover.addEventListener('keydown', function (event) {
                if ('Escape' === event.key) {
                    event.preventDefault();
                    closePicker(true);
                }
            });
            if (previous) {
                previous.addEventListener('click', function () {
                    visibleMonth = new Date(visibleMonth.getFullYear(), visibleMonth.getMonth() - 1, 1);
                    renderCalendar();
                });
            }
            if (next) {
                next.addEventListener('click', function () {
                    visibleMonth = new Date(visibleMonth.getFullYear(), visibleMonth.getMonth() + 1, 1);
                    renderCalendar();
                });
            }
            if (removeDate) {
                removeDate.addEventListener('click', function () {
                    value.value = '';
                    syncDisplay();
                    value.dispatchEvent(new Event('input', { bubbles: true }));
                    value.dispatchEvent(new Event('change', { bubbles: true }));
                    closePicker(true);
                });
            }
            if (cancelDate) {
                cancelDate.addEventListener('click', function () {
                    closePicker(true);
                });
            }
            document.addEventListener('click', function (event) {
                if (!picker.contains(event.target) && !popover.hidden) {
                    closePicker(false);
                }
            });
        });

        return syncDatePickerDisplays;
    }

    var syncDatePickerDisplays = initializeDatePickers();

    var customSelectId = 0;
    var activeAdminSelectClose = null;

    function syncAdminSelect(select) {
        if (select && select.calendariSyncDropdown) {
            select.calendariSyncDropdown();
        }
    }

    function syncAdminSelects(container) {
        (container || document).querySelectorAll('select').forEach(syncAdminSelect);
    }

    function initializeAdminSelects() {
        document.querySelectorAll('.calendari-admin select').forEach(function (select) {
            if (select.calendariSyncDropdown) {
                return;
            }

            var label = select.closest('label');
            var labelText = label && label.querySelector('span') ? label.querySelector('span').textContent.trim() : 'Select an option';
            var originalRequired = select.required;
            select.required = false;
            select.tabIndex = -1;
            select.setAttribute('aria-hidden', 'true');
            select.classList.add('calendari-native-select-value');

            var wrapper = document.createElement('div');
            wrapper.className = 'calendari-custom-select';
            select.parentNode.insertBefore(wrapper, select);
            wrapper.appendChild(select);

            customSelectId++;
            var trigger = document.createElement('button');
            trigger.type = 'button';
            trigger.className = 'calendari-select-trigger';
            trigger.id = select.id ? select.id + '-trigger' : 'calendari-select-trigger-' + customSelectId;
            trigger.setAttribute('role', 'combobox');
            trigger.setAttribute('aria-haspopup', 'listbox');
            trigger.setAttribute('aria-expanded', 'false');
            trigger.setAttribute('aria-controls', 'calendari-select-options-' + customSelectId);
            trigger.setAttribute('aria-label', labelText);
            var currentLabel = document.createElement('span');
            currentLabel.className = 'calendari-select-current';
            var arrow = document.createElement('i');
            arrow.className = 'ti ti-chevron-down';
            arrow.setAttribute('aria-hidden', 'true');
            trigger.appendChild(currentLabel);
            trigger.appendChild(arrow);

            var panel = document.createElement('div');
            panel.className = 'calendari-select-popover';
            panel.id = 'calendari-select-options-' + customSelectId;
            panel.setAttribute('popover', 'manual');
            panel.setAttribute('role', 'listbox');
            panel.setAttribute('aria-label', labelText);
            panel.hidden = true;
            wrapper.appendChild(trigger);
            wrapper.appendChild(panel);

            if (label) {
                label.htmlFor = trigger.id;
            }

            function closeSelect(returnFocus) {
                if (typeof panel.hidePopover === 'function' && panel.matches(':popover-open')) {
                    panel.hidePopover();
                }
                panel.hidden = true;
                trigger.setAttribute('aria-expanded', 'false');
                if (activeAdminSelectClose === closeSelect) {
                    activeAdminSelectClose = null;
                }
                window.removeEventListener('resize', positionPanel);
                window.removeEventListener('scroll', positionPanel, true);
                if (returnFocus) {
                    trigger.focus({ preventScroll: true });
                }
            }

            function positionPanel() {
                var anchor = trigger.getBoundingClientRect();
                var panelRect = panel.getBoundingClientRect();
                var width = Math.min(Math.max(anchor.width, 220), window.innerWidth - 16);
                var left = Math.max(8, Math.min(anchor.left, window.innerWidth - width - 8));
                var top = anchor.bottom + 6;
                if (top + panelRect.height > window.innerHeight - 8) {
                    top = anchor.top - panelRect.height - 6;
                }
                panel.style.width = width + 'px';
                panel.style.left = left + 'px';
                panel.style.top = Math.max(8, top) + 'px';
            }

            function enabledOptions() {
                return Array.prototype.slice.call(panel.querySelectorAll('.calendari-select-option:not(:disabled)'));
            }

            function sync() {
                var selectedOption = select.options[select.selectedIndex] || select.options[0];
                currentLabel.textContent = selectedOption ? selectedOption.textContent.trim() : '';
                trigger.disabled = select.disabled;
                trigger.setAttribute('aria-disabled', select.disabled ? 'true' : 'false');
                if (select.hasAttribute('aria-invalid')) {
                    trigger.setAttribute('aria-invalid', select.getAttribute('aria-invalid'));
                } else {
                    trigger.removeAttribute('aria-invalid');
                }
                if (select.hasAttribute('aria-describedby')) {
                    trigger.setAttribute('aria-describedby', select.getAttribute('aria-describedby'));
                } else {
                    trigger.removeAttribute('aria-describedby');
                }
                panel.querySelectorAll('.calendari-select-option').forEach(function (option) {
                    option.setAttribute('aria-selected', option.getAttribute('data-select-value') === select.value ? 'true' : 'false');
                });
            }

            function chooseOption(option) {
                if (!option || option.disabled) {
                    return;
                }
                select.value = option.getAttribute('data-select-value');
                select.dispatchEvent(new Event('change', { bubbles: true }));
                sync();
                var validationStatus = select.form ? select.form.querySelector('[data-modal-save-status][data-select-validation-error]') : null;
                if (validationStatus) {
                    validationStatus.textContent = '';
                    validationStatus.hidden = true;
                    validationStatus.removeAttribute('data-select-validation-error');
                }
                closeSelect(true);
            }

            function renderOptions() {
                panel.replaceChildren();
                Array.prototype.forEach.call(select.options, function (nativeOption) {
                    var option = document.createElement('button');
                    option.type = 'button';
                    option.className = 'calendari-select-option';
                    option.setAttribute('role', 'option');
                    option.setAttribute('data-select-value', nativeOption.value);
                    option.textContent = nativeOption.textContent.trim();
                    option.disabled = nativeOption.disabled;
                    option.setAttribute('aria-selected', nativeOption.value === select.value ? 'true' : 'false');
                    option.tabIndex = -1;
                    option.addEventListener('click', function (event) {
                        event.preventDefault();
                        chooseOption(option);
                    });
                    option.addEventListener('keydown', function (event) {
                        var available = enabledOptions();
                        var index = available.indexOf(option);
                        if ('Escape' === event.key) {
                            event.preventDefault();
                            closeSelect(true);
                        } else if ('ArrowDown' === event.key && index < available.length - 1) {
                            event.preventDefault();
                            available[index + 1].focus();
                        } else if ('ArrowUp' === event.key && index > 0) {
                            event.preventDefault();
                            available[index - 1].focus();
                        } else if ('Home' === event.key && available.length) {
                            event.preventDefault();
                            available[0].focus();
                        } else if ('End' === event.key && available.length) {
                            event.preventDefault();
                            available[available.length - 1].focus();
                        }
                    });
                    panel.appendChild(option);
                });
                sync();
            }

            function openSelect() {
                if (activeAdminSelectClose && activeAdminSelectClose !== closeSelect) {
                    activeAdminSelectClose(false);
                }
                renderOptions();
                panel.hidden = false;
                if (typeof panel.showPopover === 'function' && !panel.matches(':popover-open')) {
                    panel.showPopover();
                }
                activeAdminSelectClose = closeSelect;
                trigger.setAttribute('aria-expanded', 'true');
                positionPanel();
                window.addEventListener('resize', positionPanel);
                window.addEventListener('scroll', positionPanel, true);
                var selected = panel.querySelector('.calendari-select-option[aria-selected="true"]:not(:disabled)');
                var firstOption = enabledOptions()[0];
                var focusTarget = selected || firstOption;
                if (focusTarget) {
                    focusTarget.focus({ preventScroll: true });
                }
            }

            trigger.addEventListener('click', function (event) {
                event.preventDefault();
                event.stopPropagation();
                if (panel.hidden) {
                    openSelect();
                } else {
                    closeSelect(false);
                }
            });
            trigger.addEventListener('keydown', function (event) {
                if ('ArrowDown' === event.key || 'ArrowUp' === event.key || 'Enter' === event.key || ' ' === event.key) {
                    event.preventDefault();
                    openSelect();
                }
            });
            select.addEventListener('change', sync);
            if (select.form) {
                select.form.addEventListener('reset', function () {
                    window.requestAnimationFrame(sync);
                });
            }
            document.addEventListener('click', function (event) {
                if (!wrapper.contains(event.target) && !panel.hidden) {
                    closeSelect(false);
                }
            });
            var observer = new MutationObserver(function () {
                renderOptions();
            });
            observer.observe(select, { attributes: true, childList: true, subtree: true, attributeFilter: ['disabled', 'selected'] });

            select.calendariSyncDropdown = sync;
            select.calendariCustomTrigger = trigger;
            if (originalRequired && select.form) {
                select.form.addEventListener('submit', function (event) {
                    if (select.disabled || '' !== select.value) {
                        return;
                    }
                    event.preventDefault();
                    event.stopImmediatePropagation();
                    trigger.setAttribute('aria-invalid', 'true');
                    trigger.focus({ preventScroll: true });
                    var status = select.form.querySelector('[data-modal-save-status]');
                    if (status) {
                        status.textContent = 'Select an option before saving.';
                        status.hidden = false;
                        status.setAttribute('data-select-validation-error', '1');
                    }
                    openSelect();
                });
            }
            sync();
        });
    }

    initializeAdminSelects();

    function initializeLauncherBuilder() {
        var root = document.getElementById('calendari-launcher-builder');
        if (!root) {
            return;
        }

        var config = {};
        try {
            config = JSON.parse(root.getAttribute('data-config') || '{}');
        } catch (error) {
            config = {};
        }
        var storageKey = 'calendariLauncherDraft';
        var yearSelect = root.querySelector('[data-launcher-year]');
        var list = root.querySelector('[data-launcher-list]');
        var emptyNote = root.querySelector('[data-launcher-empty]');
        var addButton = root.querySelector('[data-launcher-add]');
        var codeInput = root.querySelector('[data-launcher-code]');
        var copyButton = root.querySelector('[data-launcher-copy]');
        var messageNode = root.querySelector('[data-launcher-message]');
        var previewCard = document.querySelector('[data-launcher-preview-card]');
        var previewNode = document.querySelector('[data-launcher-preview]');
        var modal = root.querySelector('#calendari-launcher-modal');
        var modalFields = modal.querySelector('[data-modal-fields]');
        var modalPreview = modal.querySelector('[data-modal-preview]');
        var modalStatus = modal.querySelector('[data-modal-status]');
        var modalTitle = modal.querySelector('[data-modal-title]');
        var state = { aa: '', cards: [] };
        var editing = null;
        var draft = null;
        var iconTouched = false;
        var iconSelectNode = null;
        var typeIcons = { esami: 'check', laurea: 'graduation', link: 'link', disabled: 'calendar' };
        var allToken = 0;
        var cardToken = 0;
        var allTimer = 0;
        var cardTimer = 0;
        var labels = { types: {}, icons: {} };
        (config.types || []).forEach(function (item) { labels.types[item.value] = item.label; });
        (config.icons || []).forEach(function (item) { labels.icons[item.value] = item.label; });

        function el(tag, className, text) {
            var node = document.createElement(tag);
            if (className) {
                node.className = className;
            }
            if (text) {
                node.textContent = text;
            }
            return node;
        }

        function isDatabase(type) {
            return 'esami' === type || 'laurea' === type;
        }

        function autoTitle(card) {
            var titles = config.autoTitles || {};
            if ('laurea' === card.type && titles.laurea) {
                return titles.laurea;
            }
            if ('esami' === card.type && titles.esami && titles.esami[courseOf(card)]) {
                return titles.esami[courseOf(card)];
            }
            return ['', ''];
        }

        function newCard(source) {
            var card = source || {};
            var sections = config.sections || [];
            var legacyOff = 'disabled' === card.type;
            var section = card.section || '';
            if (!sections.some(function (item) { return item.value === section; })) {
                section = sections.length ? sections[0].value : '';
            }
            return {
                off: legacyOff || !!card.off,
                type: legacyOff ? 'link' : (card.type || 'link'),
                section: section,
                icon: card.icon || 'calendar',
                title: card.title || '',
                title2: card.title2 || '',
                url: card.url || '',
                param: card.param || '',
                note: card.note || ''
            };
        }

        function courseOf(card) {
            return 'esami' === card.type ? (card.param || 'CDS') : '';
        }

        function cardPayload(card) {
            var copy = newCard(card);
            if ('esami' === copy.type) {
                copy.param = courseOf(copy);
            } else if ('link' !== copy.type) {
                copy.param = '';
            }
            return copy;
        }

        function saveDraft() {
            try {
                window.localStorage.setItem(storageKey, JSON.stringify(state));
            } catch (error) {
                return;
            }
        }

        function request(mode, cards) {
            var body = new FormData();
            body.append('action', 'calendari_launcher_preview');
            body.append('nonce', CalendariAdmin.builderNonce);
            body.append('mode', mode);
            body.append('aa', state.aa);
            body.append('cards', JSON.stringify(cards.map(cardPayload)));
            return window.fetch(CalendariAdmin.ajaxUrl, { method: 'POST', credentials: 'same-origin', body: body })
                .then(function (response) { return response.json(); })
                .then(function (json) {
                    if (!json || !json.success) {
                        throw new Error('request');
                    }
                    return json.data;
                });
        }

        function refreshAll() {
            window.clearTimeout(allTimer);
            allTimer = window.setTimeout(function () {
                var token = ++allToken;
                request('all', state.cards).then(function (data) {
                    if (token !== allToken) {
                        return;
                    }
                    codeInput.value = data.shortcode || '';
                    copyButton.disabled = !data.shortcode;
                    messageNode.textContent = data.message || '';
                    messageNode.classList.toggle('is-error', !!data.message && state.cards.length > 0);
                    previewNode.innerHTML = data.html || '';
                    previewCard.hidden = !data.html;
                    if (data.html && window.calendariInitContent) {
                        window.calendariInitContent(previewNode);
                    }
                }).catch(function () {
                    if (token === allToken) {
                        messageNode.textContent = 'Impossibile aggiornare l’anteprima. Riprova.';
                        messageNode.classList.add('is-error');
                    }
                });
            }, 120);
        }

        function iconButton(icon, label, handler, disabled) {
            var button = el('button', 'button calendari-icon-button');
            button.type = 'button';
            button.setAttribute('aria-label', label);
            button.title = label;
            button.disabled = !!disabled;
            var glyph = el('i', 'ti ' + icon);
            glyph.setAttribute('aria-hidden', 'true');
            button.appendChild(glyph);
            button.addEventListener('click', handler);
            return button;
        }

        function renderList() {
            list.textContent = '';
            state.cards.forEach(function (card, index) {
                var item = el('div', 'calendari-launcher-item');
                var text = el('div', 'calendari-launcher-item-text');
                var shown = isDatabase(card.type) ? autoTitle(card) : [card.title, card.title2];
                text.appendChild(el('strong', '', shown[0] + (shown[1] ? ' · ' + shown[1] : '')));
                var meta = [card.section || 'Senza sezione', labels.types[card.type] || ''];
                if (card.off) {
                    meta.push('Non disponibile');
                }
                text.appendChild(el('span', '', meta.join(' · ')));
                item.appendChild(text);
                var actions = el('div', 'calendari-launcher-item-actions');
                actions.appendChild(iconButton('ti-pencil', 'Modifica card', function () { openModal(index); }));
                actions.appendChild(iconButton('ti-arrow-up', 'Sposta su', function () {
                    state.cards.splice(index - 1, 0, state.cards.splice(index, 1)[0]);
                    changed();
                }, 0 === index));
                actions.appendChild(iconButton('ti-arrow-down', 'Sposta giù', function () {
                    state.cards.splice(index + 1, 0, state.cards.splice(index, 1)[0]);
                    changed();
                }, index === state.cards.length - 1));
                actions.appendChild(iconButton('ti-trash', 'Elimina card', function () {
                    state.cards.splice(index, 1);
                    changed();
                }));
                item.appendChild(actions);
                list.appendChild(item);
            });
            emptyNote.hidden = state.cards.length > 0;
        }

        function changed() {
            renderList();
            saveDraft();
            refreshAll();
        }

        function field(labelText, control, className) {
            var label = el('label', className || '');
            label.appendChild(el('span', '', labelText));
            label.appendChild(control);
            return label;
        }

        function textInput(key, placeholder) {
            var input = el('input');
            input.type = 'url' === key ? 'url' : 'text';
            input.value = draft[key] || '';
            input.placeholder = placeholder || '';
            input.maxLength = 'url' === key ? 500 : 160;
            input.addEventListener('input', function () {
                draft[key] = input.value;
                refreshModalPreview();
            });
            return input;
        }

        function selectInput(key, options) {
            var select = el('select');
            options.forEach(function (item) {
                var option = el('option', '', item.label);
                option.value = item.value;
                select.appendChild(option);
            });
            select.value = draft[key] || options[0].value;
            draft[key] = select.value;
            select.addEventListener('change', function () {
                draft[key] = select.value;
                if ('type' === key) {
                    if ('esami' === draft.type && !/^(AF|CP|CDS|CO|M)$/.test(draft.param || '')) {
                        draft.param = 'CDS';
                    } else if ('esami' !== draft.type && 'link' !== draft.type) {
                        draft.param = '';
                    } else if ('link' === draft.type && 'blank' !== draft.param) {
                        draft.param = '';
                    }
                    if (!iconTouched && iconSelectNode) {
                        draft.icon = typeIcons[draft.type] || 'calendar';
                        iconSelectNode.value = draft.icon;
                        if (iconSelectNode.calendariSyncDropdown) {
                            iconSelectNode.calendariSyncDropdown();
                        }
                    }
                    applyModalVisibility();
                }
                refreshModalPreview();
            });
            return select;
        }

        function applyModalVisibility() {
            var type = draft.type;
            var db = isDatabase(type);
            var show = {
                title: !db,
                url: !draft.off,
                course: 'esami' === type,
                blank: 'link' === type && !draft.off
            };
            Object.keys(show).forEach(function (name) {
                modalFields.querySelectorAll('[data-launcher-field="' + name + '"]').forEach(function (node) {
                    node.hidden = !show[name];
                });
            });
        }

        function setModalStatus(message) {
            modalStatus.textContent = message || '';
            modalStatus.hidden = !message;
            modalStatus.classList.toggle('is-error', !!message);
        }

        function refreshModalPreview() {
            window.clearTimeout(cardTimer);
            cardTimer = window.setTimeout(function () {
                var token = ++cardToken;
                request('card', [draft]).then(function (data) {
                    if (token !== cardToken) {
                        return;
                    }
                    modalPreview.innerHTML = data.html || '<p class="calendari-launcher-modal-empty">Compila il titolo per vedere la card.</p>';
                    modal.setAttribute('data-card-message', data.message || '');
                    if (modalStatus.classList.contains('is-error')) {
                        setModalStatus(data.message || '');
                    }
                });
            }, 160);
        }

        function buildModalFields() {
            modalFields.textContent = '';
            modalFields.appendChild(field('Sezione', selectInput('section', config.sections || []), 'is-wide'));
            modalFields.appendChild(field('Tipo', selectInput('type', config.types || [])));
            iconSelectNode = selectInput('icon', config.icons || []);
            iconSelectNode.addEventListener('change', function () {
                iconTouched = true;
            });
            modalFields.appendChild(field('Icona', iconSelectNode));
            var title = field('Titolo', textInput('title', 'Calendario Esami CdS'));
            title.setAttribute('data-launcher-field', 'title');
            modalFields.appendChild(title);
            var title2 = field('Seconda riga del titolo', textInput('title2', 'Facoltativa'));
            title2.setAttribute('data-launcher-field', 'title');
            modalFields.appendChild(title2);
            var courseSelect = el('select');
            (config.courses || []).forEach(function (item) {
                var option = el('option', '', item.label);
                option.value = item.value;
                courseSelect.appendChild(option);
            });
            if ('esami' === draft.type && !draft.param) {
                draft.param = 'CDS';
            }
            courseSelect.value = 'esami' === draft.type ? draft.param : 'CDS';
            courseSelect.addEventListener('change', function () {
                draft.param = courseSelect.value;
                refreshModalPreview();
            });
            var course = field('Tipo corso', courseSelect, 'is-wide');
            course.setAttribute('data-launcher-field', 'course');
            modalFields.appendChild(course);
            var url = field('Indirizzo', textInput('url', 'https://'), 'is-wide');
            url.setAttribute('data-launcher-field', 'url');
            modalFields.appendChild(url);
            modalFields.appendChild(checkbox('Apri in una nuova scheda', 'blank', 'link' === draft.type && 'blank' === draft.param, function (checked) {
                draft.param = checked ? 'blank' : '';
            }));
            modalFields.appendChild(checkbox('Card non disponibile (disabilitata)', 'off', !!draft.off, function (checked) {
                draft.off = checked;
                applyModalVisibility();
            }));
            applyModalVisibility();
            initializeAdminSelects();
        }

        function checkbox(labelText, name, checked, onChange) {
            var label = el('label', 'calendari-column-view-option calendari-launcher-check');
            var input = el('input', 'calendari-column-checkbox');
            input.type = 'checkbox';
            input.checked = checked;
            input.addEventListener('change', function () {
                onChange(input.checked);
                refreshModalPreview();
            });
            label.appendChild(input);
            label.appendChild(el('span', '', labelText));
            if ('blank' === name) {
                label.setAttribute('data-launcher-field', 'blank');
            }
            return label;
        }

        function openModal(index) {
            editing = index;
            draft = newCard(null === index ? { section: state.cards.length ? state.cards[state.cards.length - 1].section : '', icon: typeIcons.link } : state.cards[index]);
            draft.param = draft.param || '';
            iconTouched = null !== index;
            modalTitle.textContent = null === index ? 'Nuova card' : 'Modifica card';
            setModalStatus('');
            modal.removeAttribute('data-card-message');
            modalPreview.innerHTML = '';
            buildModalFields();
            if (!modal.open) {
                modal.showModal();
            }
            refreshModalPreview();
            var first = modalFields.querySelector('input');
            if (first) {
                first.focus();
            }
        }

        function closeModal() {
            if (modal.open) {
                modal.close();
            }
            editing = null;
            draft = null;
        }

        function saveModal() {
            var token = ++cardToken;
            window.clearTimeout(cardTimer);
            request('card', [draft]).then(function (data) {
                if (token !== cardToken) {
                    return;
                }
                if (data.message) {
                    setModalStatus(data.message);
                    return;
                }
                var clean = cardPayload(draft);
                if (isDatabase(clean.type)) {
                    var auto = autoTitle(clean);
                    clean.title = auto[0];
                    clean.title2 = auto[1];
                }
                if (null === editing) {
                    state.cards.push(clean);
                } else {
                    state.cards[editing] = clean;
                }
                closeModal();
                changed();
            }).catch(function () {
                setModalStatus('Impossibile salvare la card. Riprova.');
            });
        }

        modal.querySelector('[data-modal-cancel]').addEventListener('click', closeModal);
        modal.querySelector('[data-modal-save]').addEventListener('click', saveModal);
        modal.addEventListener('cancel', function () {
            editing = null;
            draft = null;
        });
        addButton.addEventListener('click', function () { openModal(null); });
        yearSelect.addEventListener('change', function () {
            state.aa = yearSelect.value;
            saveDraft();
            refreshAll();
        });

        try {
            var stored = JSON.parse(window.localStorage.getItem(storageKey) || 'null');
            if (stored && Array.isArray(stored.cards)) {
                state.aa = /^\d{4}$/.test(stored.aa || '') ? stored.aa : '';
                state.cards = stored.cards.map(newCard);
            }
        } catch (error) {
            state = { aa: '', cards: [] };
        }
        function applyState(aa, cards) {
            state = { aa: /^\d{4}$/.test(aa || '') ? aa : '', cards: (cards || []).map(newCard) };
            yearSelect.value = state.aa;
            if (yearSelect.calendariSyncDropdown) {
                yearSelect.calendariSyncDropdown();
            }
            changed();
        }

        root.addEventListener('calendari-launcher-import', function (event) {
            applyState(event.detail.aa, event.detail.cards);
        });

        var resetDialog = root.querySelector('[data-launcher-reset-dialog]');
        root.querySelector('[data-launcher-reset]').addEventListener('click', function () {
            resetDialog.showModal();
        });
        resetDialog.querySelector('[data-launcher-reset-cancel]').addEventListener('click', function () {
            resetDialog.close();
        });
        resetDialog.querySelector('[data-launcher-reset-confirm]').addEventListener('click', function () {
            try {
                window.localStorage.removeItem(storageKey);
            } catch (error) {
                // Storage not available: the state is cleared anyway.
            }
            resetDialog.close();
            applyState('', []);
        });

        yearSelect.value = state.aa;
        if (yearSelect.calendariSyncDropdown) {
            yearSelect.calendariSyncDropdown();
        }
        renderList();
        refreshAll();
    }

    function initializeShortcodeImport() {
        document.querySelectorAll('[data-import-open]').forEach(function (button) {
            var kind = button.getAttribute('data-import-open');
            var dialog = document.querySelector('[data-import-dialog="' + kind + '"]');
            if (!dialog) {
                return;
            }
            var area = dialog.querySelector('[data-import-code]');
            var status = dialog.querySelector('[data-import-status]');
            var confirm = dialog.querySelector('[data-import-confirm]');
            function setStatus(message) {
                status.textContent = message || '';
                status.hidden = !message;
                status.classList.toggle('is-error', !!message);
            }
            button.addEventListener('click', function () {
                area.value = '';
                setStatus('');
                dialog.showModal();
                area.focus();
            });
            dialog.querySelector('[data-import-cancel]').addEventListener('click', function () {
                dialog.close();
            });
            confirm.addEventListener('click', function () {
                var body = new FormData();
                body.append('action', 'calendari_shortcode_import');
                body.append('nonce', CalendariAdmin.builderNonce);
                body.append('kind', kind);
                body.append('code', area.value);
                confirm.disabled = true;
                window.fetch(CalendariAdmin.ajaxUrl, { method: 'POST', credentials: 'same-origin', body: body })
                    .then(function (response) { return response.json(); })
                    .then(function (json) {
                        confirm.disabled = false;
                        if (!json || !json.success) {
                            setStatus(json && json.data && json.data.message ? json.data.message : 'Importazione non riuscita.');
                            return;
                        }
                        if ('builder' === kind) {
                            window.location.href = json.data.url;
                            return;
                        }
                        dialog.close();
                        document.getElementById('calendari-launcher-builder').dispatchEvent(new CustomEvent('calendari-launcher-import', { detail: json.data }));
                    })
                    .catch(function () {
                        confirm.disabled = false;
                        setStatus('Importazione non riuscita. Riprova.');
                    });
            });
        });
    }

    initializeLauncherBuilder();
    initializeShortcodeImport();

    function initializeGraphicsSettings() {
        var settingsForm = document.querySelector('.calendari-settings-form');
        if (!settingsForm) {
            return;
        }

        var dialog = document.querySelector('[data-reset-dialog]');
        var resetDescription = dialog ? dialog.querySelector('[data-reset-description]') : null;
        var resetError = dialog ? dialog.querySelector('[data-reset-error]') : null;
        var resetConfirm = dialog ? dialog.querySelector('[data-reset-confirm]') : null;
        var resetCancel = dialog ? dialog.querySelector('[data-reset-cancel]') : null;
        var activeResetButton = null;

        function removeResetToast() {
            var toast = document.querySelector('[data-settings-reset-toast]');
            if (toast) {
                cancelNoticeDismissal(toast);
                toast.remove();
            }
        }

        function showResetToast(message) {
            removeResetToast();
            var admin = settingsForm.closest('.calendari-admin') || document.body;
            var toast = document.createElement('div');
            var paragraph = document.createElement('p');
            toast.className = 'calendari-status-notice';
            toast.setAttribute('data-settings-reset-toast', '');
            toast.setAttribute('role', 'status');
            toast.setAttribute('aria-live', 'polite');
            paragraph.textContent = message;
            toast.appendChild(paragraph);
            admin.appendChild(toast);
            scheduleNoticeDismissal(toast, 5000);
        }

        function closeResetDialog(returnFocus) {
            if (!dialog) {
                return;
            }
            if (typeof dialog.close === 'function' && dialog.open) {
                dialog.close();
            } else {
                dialog.removeAttribute('open');
            }
            dialog.removeAttribute('aria-busy');
            if (resetError) {
                resetError.hidden = true;
                resetError.textContent = '';
            }
            if (resetConfirm) {
                resetConfirm.disabled = false;
            }
            if (returnFocus && activeResetButton) {
                activeResetButton.focus({ preventScroll: true });
            }
            activeResetButton = null;
        }

        function openResetDialog(button) {
            if (!dialog || !resetConfirm) {
                return;
            }
            activeResetButton = button;
            if (resetDescription) {
                var settingLabel = button.getAttribute('data-reset-label') || 'il campo selezionato';
                resetDescription.textContent = 'Confermi il reset di ' + settingLabel + ' ai valori predefiniti?';
            }
            if (resetError) {
                resetError.hidden = true;
                resetError.textContent = '';
            }
            removeResetToast();
            resetConfirm.disabled = false;
            if (typeof dialog.showModal === 'function') {
                dialog.showModal();
            } else {
                dialog.setAttribute('open', '');
            }
            if (resetCancel) {
                resetCancel.focus({ preventScroll: true });
            }
        }

        function updateResetField(field, value) {
            var control = settingsForm.querySelector('[name="' + field + '"]');
            if (!control) {
                return;
            }
            if (('accent_color' === field || 'note_accent_color' === field) && typeof control.calendariSetColor === 'function') {
                control.calendariSetColor(value);
            } else {
                control.value = value;
                control.dispatchEvent(new Event('input', { bubbles: true }));
                control.dispatchEvent(new Event('change', { bubbles: true }));
            }
        }

        function resetCurrentField() {
            if (!activeResetButton || !resetConfirm) {
                return;
            }
            var nonce = settingsForm.querySelector('[name="calendari_graphics_nonce"]');
            var settings = window.CalendariAdmin || {};
            if (!nonce || !settings.ajaxUrl) {
                if (resetError) {
                    resetError.textContent = 'Impossibile eseguire il reset. Ricarica la pagina e riprova.';
                    resetError.hidden = false;
                }
                return;
            }

            var field = activeResetButton.getAttribute('data-reset-field') || '';
            var payload = new URLSearchParams();
            payload.set('action', 'calendari_reset_graphics');
            payload.set('nonce', nonce.value);
            payload.set('field', field);
            resetConfirm.disabled = true;
            dialog.setAttribute('aria-busy', 'true');

            fetch(settings.ajaxUrl, {
                method: 'POST',
                credentials: 'same-origin',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
                body: payload.toString(),
            }).then(function (response) {
                return response.json().then(function (data) {
                    if (!response.ok || !data.success) {
                        throw new Error(data && data.data && data.data.message
                            ? data.data.message
                            : 'Impossibile eseguire il reset. Riprova.');
                    }
                    return data.data;
                });
            }).then(function (data) {
                updateResetField(data.field, data.value);
                closeResetDialog(false);
                showResetToast(data.message || 'Reset completato.');
            }).catch(function (error) {
                if (resetError) {
                    resetError.textContent = error.message || 'Impossibile eseguire il reset. Riprova.';
                    resetError.hidden = false;
                }
                resetConfirm.disabled = false;
                dialog.removeAttribute('aria-busy');
            });
        }

        settingsForm.querySelectorAll('[data-reset-field]').forEach(function (button) {
            button.addEventListener('click', function () {
                openResetDialog(button);
            });
        });

        if (resetCancel) {
            resetCancel.addEventListener('click', function () {
                closeResetDialog(true);
            });
        }
        if (resetConfirm) {
            resetConfirm.addEventListener('click', resetCurrentField);
        }
        if (dialog) {
            dialog.addEventListener('cancel', function () {
                closeResetDialog(true);
            });
        }

        document.querySelectorAll('[data-color-picker]').forEach(function (picker) {
            var trigger = picker.querySelector('[data-color-trigger]');
            var popover = picker.querySelector('[data-color-popover]');
            var spectrum = picker.querySelector('[data-color-spectrum]');
            var thumb = picker.querySelector('[data-color-thumb]');
            var hueInput = picker.querySelector('[data-color-hue]');
            var hexInput = picker.querySelector('[data-color-hex]');
            var hiddenInput = picker.querySelector('[data-color-value]');
            var preview = picker.querySelector('[data-color-preview]');
            var modalPreview = picker.querySelector('[data-color-modal-preview]');
            var valueLabel = picker.querySelector('[data-color-value-label]');
            var cancelButtons = picker.querySelectorAll('[data-color-cancel]');
            var applyButton = picker.querySelector('[data-color-apply]');
            if (!trigger || !popover || !spectrum || !thumb || !hueInput || !hexInput || !hiddenInput || !preview || !modalPreview || !valueLabel) {
                return;
            }

            var hue = 195;
            var saturation = 1;
            var brightness = 1;
            var colorBeforeOpen = hiddenInput.value;

            function parseHex(value) {
                var match = /^#?([0-9a-f]{6})$/i.exec((value || '').trim());
                if (!match) {
                    return null;
                }
                var hex = match[1];
                return {
                    red: parseInt(hex.slice(0, 2), 16) / 255,
                    green: parseInt(hex.slice(2, 4), 16) / 255,
                    blue: parseInt(hex.slice(4, 6), 16) / 255,
                };
            }

            function rgbToHsv(rgb) {
                var red = rgb.red;
                var green = rgb.green;
                var blue = rgb.blue;
                var maximum = Math.max(red, green, blue);
                var minimum = Math.min(red, green, blue);
                var delta = maximum - minimum;
                var nextHue = 0;
                if (delta) {
                    if (maximum === red) {
                        nextHue = 60 * (((green - blue) / delta) % 6);
                    } else if (maximum === green) {
                        nextHue = 60 * ((blue - red) / delta + 2);
                    } else {
                        nextHue = 60 * ((red - green) / delta + 4);
                    }
                }
                return {
                    hue: (nextHue + 360) % 360,
                    saturation: maximum ? delta / maximum : 0,
                    brightness: maximum,
                };
            }

            function hsvToHex() {
                var chroma = brightness * saturation;
                var secondary = chroma * (1 - Math.abs(((hue / 60) % 2) - 1));
                var offset = brightness - chroma;
                var rgb;
                if (hue < 60) {
                    rgb = [chroma, secondary, 0];
                } else if (hue < 120) {
                    rgb = [secondary, chroma, 0];
                } else if (hue < 180) {
                    rgb = [0, chroma, secondary];
                } else if (hue < 240) {
                    rgb = [0, secondary, chroma];
                } else if (hue < 300) {
                    rgb = [secondary, 0, chroma];
                } else {
                    rgb = [chroma, 0, secondary];
                }
                return '#' + rgb.map(function (component) {
                    return Math.round((component + offset) * 255).toString(16).padStart(2, '0');
                }).join('');
            }

            function renderColor() {
                var color = hsvToHex();
                modalPreview.style.setProperty('--calendari-picked-color', color);
                document.dispatchEvent(new CustomEvent('calendari:color-preview', { detail: { color: color, field: hiddenInput.name } }));
                hexInput.value = color.toUpperCase();
                hexInput.removeAttribute('aria-invalid');
                spectrum.style.setProperty('--calendari-picker-hue', 'hsl(' + hue + ' 100% 50%)');
                thumb.style.left = (saturation * 100) + '%';
                thumb.style.top = ((1 - brightness) * 100) + '%';
                spectrum.setAttribute('aria-valuenow', String(Math.round(((saturation + brightness) / 2) * 100)));
                spectrum.setAttribute('aria-valuetext', color.toUpperCase());
                hueInput.value = String(Math.round(hue));
                picker.querySelectorAll('[data-color-preset]').forEach(function (preset) {
                    var selected = preset.getAttribute('data-color-preset').toLowerCase() === color;
                    preset.setAttribute('aria-pressed', selected ? 'true' : 'false');
                });
            }

            function setDraftColor(value) {
                var rgb = parseHex(value);
                if (!rgb) {
                    return false;
                }
                var hsv = rgbToHsv(rgb);
                hue = hsv.hue;
                saturation = hsv.saturation;
                brightness = hsv.brightness;
                renderColor();
                return true;
            }

            function commitDraftColor() {
                var color = hsvToHex();
                hiddenInput.value = color;
                preview.style.setProperty('--calendari-picked-color', color);
                valueLabel.textContent = 'Accent ' + color.toUpperCase();
                hiddenInput.dispatchEvent(new Event('input', { bubbles: true }));
                hiddenInput.dispatchEvent(new Event('change', { bubbles: true }));
                return color;
            }

            function setSavedColor(value) {
                if (!setDraftColor(value)) {
                    return false;
                }
                commitDraftColor();
                return true;
            }

            function setColorFromPointer(event) {
                var bounds = spectrum.getBoundingClientRect();
                if (!bounds.width || !bounds.height) {
                    return;
                }
                saturation = Math.max(0, Math.min(1, (event.clientX - bounds.left) / bounds.width));
                brightness = 1 - Math.max(0, Math.min(1, (event.clientY - bounds.top) / bounds.height));
                renderColor();
            }

            function closePicker(returnFocus, revertChanges) {
                if (revertChanges) {
                    setDraftColor(colorBeforeOpen);
                }
                if (typeof popover.close === 'function' && popover.open) {
                    popover.close();
                } else {
                    popover.removeAttribute('open');
                }
                trigger.setAttribute('aria-expanded', 'false');
                if (returnFocus) {
                    trigger.focus({ preventScroll: true });
                }
            }

            function openPicker() {
                colorBeforeOpen = hiddenInput.value;
                setDraftColor(colorBeforeOpen);
                if (typeof popover.showModal === 'function') {
                    popover.showModal();
                } else {
                    popover.setAttribute('open', '');
                }
                trigger.setAttribute('aria-expanded', 'true');
                spectrum.focus({ preventScroll: true });
            }

            trigger.addEventListener('click', function () {
                if (!popover.open && !popover.hasAttribute('open')) {
                    openPicker();
                } else {
                    closePicker(false, true);
                }
            });
            cancelButtons.forEach(function (button) {
                button.addEventListener('click', function () {
                    closePicker(true, true);
                });
            });
            if (applyButton) {
                applyButton.addEventListener('click', function () {
                    if (hexInput.getAttribute('aria-invalid') === 'true') {
                        hexInput.focus();
                        return;
                    }
                    commitDraftColor();
                    closePicker(true, false);
                });
            }
            popover.addEventListener('cancel', function (event) {
                event.preventDefault();
                closePicker(true, true);
            });
            hueInput.addEventListener('input', function () {
                hue = Number(hueInput.value);
                renderColor();
            });
            spectrum.addEventListener('pointerdown', function (event) {
                event.preventDefault();
                spectrum.setPointerCapture(event.pointerId);
                setColorFromPointer(event);
            });
            spectrum.addEventListener('pointermove', function (event) {
                if (spectrum.hasPointerCapture(event.pointerId)) {
                    setColorFromPointer(event);
                }
            });
            spectrum.addEventListener('keydown', function (event) {
                var step = event.shiftKey ? .1 : .03;
                if ('ArrowLeft' === event.key) {
                    saturation = Math.max(0, saturation - step);
                } else if ('ArrowRight' === event.key) {
                    saturation = Math.min(1, saturation + step);
                } else if ('ArrowUp' === event.key) {
                    brightness = Math.min(1, brightness + step);
                } else if ('ArrowDown' === event.key) {
                    brightness = Math.max(0, brightness - step);
                } else if ('Escape' === event.key) {
                    event.preventDefault();
                    closePicker(true, true);
                    return;
                } else {
                    return;
                }
                event.preventDefault();
                renderColor();
            });
            hexInput.addEventListener('input', function () {
                var rgb = parseHex(hexInput.value);
                if (!rgb) {
                    hexInput.setAttribute('aria-invalid', 'true');
                    return;
                }
                hexInput.removeAttribute('aria-invalid');
                setDraftColor(hexInput.value);
            });
            picker.querySelectorAll('[data-color-preset]').forEach(function (preset) {
                preset.addEventListener('click', function () {
                    setDraftColor(preset.getAttribute('data-color-preset'));
                });
            });
            hiddenInput.calendariSetColor = setSavedColor;
            var initialColor = parseHex(hiddenInput.value);
            if (initialColor) {
                var initialHsv = rgbToHsv(initialColor);
                hue = initialHsv.hue;
                saturation = initialHsv.saturation;
                brightness = initialHsv.brightness;
            }
            renderColor();

        });
    }

    initializeGraphicsSettings();

    function initializeGeneratedPreview() {
        var form = document.querySelector('.calendari-settings-form');
        var preview = document.querySelector('[data-format-preview]');
        if (!form || !preview) {
            return;
        }

        var accentInput = form.querySelector('[name="accent_color"]');
        var radiusInput = form.querySelector('[name="border_radius"]');
        var fontInput = form.querySelector('[name="font_family"]');
        var sizeInput = form.querySelector('[name="table_font_size"]');
        var dateFormatInput = form.querySelector('[name="date_format"]');
        var noteAccentInput = form.querySelector('[name="note_accent_color"]');
        var noteWeightInput = form.querySelector('[name="note_font_weight"]');
        var draftAccentColor = '';
        var draftNoteColor = '';
        var monthNames = [
            'gennaio', 'febbraio', 'marzo', 'aprile', 'maggio', 'giugno',
            'luglio', 'agosto', 'settembre', 'ottobre', 'novembre', 'dicembre'
        ];
        var fontFamilies = {
            inherit: 'inherit',
            Nunito: '"Nunito", system-ui, sans-serif',
            'system-ui': 'system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif',
            Arial: 'Arial, Helvetica, sans-serif',
            Helvetica: 'Helvetica, Arial, sans-serif',
            Verdana: 'Verdana, sans-serif',
            Tahoma: 'Tahoma, sans-serif',
            'Trebuchet MS': '"Trebuchet MS", sans-serif',
            Georgia: 'Georgia, serif',
            'Times New Roman': '"Times New Roman", Times, serif',
            'Courier New': '"Courier New", Courier, monospace'
        };

        function mixColor(hex, target, amount) {
            var source = [
                parseInt(hex.slice(1, 3), 16),
                parseInt(hex.slice(3, 5), 16),
                parseInt(hex.slice(5, 7), 16)
            ];
            return '#' + source.map(function (channel, index) {
                return Math.round(channel + ((target[index] - channel) * amount)).toString(16).padStart(2, '0');
            }).join('');
        }

        function derivePreviewColors(value) {
            var hex = /^#[0-9a-f]{6}$/i.test(value || '') ? value.toLowerCase() : '#037aa4';
            var red = parseInt(hex.slice(1, 3), 16);
            var green = parseInt(hex.slice(3, 5), 16);
            var blue = parseInt(hex.slice(5, 7), 16);
            var luminance = ((red * 299) + (green * 587) + (blue * 114)) / 255000;
            var gray = Math.round(((red * 299) + (green * 587) + (blue * 114)) / 1000);

            return {
                accent: hex,
                header: hex,
                deep: mixColor(hex, [0, 0, 0], .3),
                soft: mixColor(hex, [255, 255, 255], .86),
                row: mixColor(hex, [255, 255, 255], .9),
                surface: mixColor(hex, [255, 255, 255], .95),
                card: mixColor(hex, [255, 255, 255], .985),
                ink: mixColor(hex, [0, 0, 0], .82),
                muted: mixColor(hex, [gray, gray, gray], .55),
                line: mixColor(hex, [255, 255, 255], .82),
                border: mixColor(hex, [255, 255, 255], .2),
                contrast: luminance > .55
                    ? mixColor(hex, [0, 0, 0], .88)
                    : mixColor(hex, [255, 255, 255], .96)
            };
        }

        function deriveNoteColors(value) {
            var hex = /^#[0-9a-f]{6}$/i.test(value || '') ? value.toLowerCase() : '#e9b949';
            return {
                bg: mixColor(hex, [255, 255, 255], .88),
                border: mixColor(hex, [255, 255, 255], .65),
                ink: mixColor(hex, [0, 0, 0], .5)
            };
        }

        function formatPreviewDate(isoDate, format) {
            var parts = /^(\d{4})-(\d{2})-(\d{2})$/.exec(isoDate || '');
            if (!parts) {
                return isoDate || '';
            }

            var year = parts[1];
            var month = parts[2];
            var day = parts[3];
            if ('long_italian' === format) {
                return String(Number(day)) + ' ' + monthNames[Number(month) - 1] + ' ' + year;
            }
            if ('d-m-Y' === format) {
                return day + '-' + month + '-' + year;
            }
            if ('Y-m-d' === format) {
                return year + '-' + month + '-' + day;
            }
            if ('m/d/Y' === format) {
                return month + '/' + day + '/' + year;
            }

            return day + '/' + month + '/' + year;
        }

        function updatePreview() {
            var color = draftAccentColor || (accentInput ? accentInput.value : '');
            var colors = derivePreviewColors(color);
            var radius = radiusInput && '' !== radiusInput.value && Number.isFinite(Number(radiusInput.value))
                ? Math.max(0, Math.min(40, Number(radiusInput.value)))
                : 10;
            var fontSize = sizeInput && '' !== sizeInput.value && Number.isFinite(Number(sizeInput.value))
                ? Math.max(.75, Math.min(1.5, Number(sizeInput.value)))
                : .95;
            var fontFamily = fontInput ? (fontFamilies[fontInput.value] || fontFamilies.Nunito) : fontFamilies.Nunito;
            var noteColors = deriveNoteColors(draftNoteColor || (noteAccentInput ? noteAccentInput.value : ''));
            var noteWeight = noteWeightInput && /^[4-8]00$/.test(noteWeightInput.value) ? noteWeightInput.value : '700';

            preview.querySelectorAll('.calendari-calendar').forEach(function (calendar) {
                calendar.style.setProperty('--calendari-accent', colors.accent);
                calendar.style.setProperty('--calendari-header', colors.header);
                calendar.style.setProperty('--calendari-accent-deep', colors.deep);
                calendar.style.setProperty('--calendari-accent-soft', colors.soft);
                calendar.style.setProperty('--calendari-row-soft', colors.row);
                calendar.style.setProperty('--calendari-surface', colors.surface);
                calendar.style.setProperty('--calendari-card', colors.card);
                calendar.style.setProperty('--calendari-ink', colors.ink);
                calendar.style.setProperty('--calendari-muted', colors.muted);
                calendar.style.setProperty('--calendari-line', colors.line);
                calendar.style.setProperty('--calendari-border', colors.border);
                calendar.style.setProperty('--calendari-contrast', colors.contrast);
                calendar.style.setProperty('--calendari-table-radius', radius + 'px');
                calendar.style.setProperty('--calendari-table-font-size', fontSize + 'rem');
                calendar.style.setProperty('--calendari-font-family', fontFamily);
                calendar.style.setProperty('--calendari-note-bg', noteColors.bg);
                calendar.style.setProperty('--calendari-note-border', noteColors.border);
                calendar.style.setProperty('--calendari-note-ink', noteColors.ink);
                calendar.style.setProperty('--calendari-note-weight', noteWeight);
            });

            if (dateFormatInput) {
                preview.querySelectorAll('[data-format-date]').forEach(function (date) {
                    date.textContent = formatPreviewDate(date.getAttribute('data-iso-date'), dateFormatInput.value);
                });
            }
        }

        form.addEventListener('input', function (event) {
            if (event.target === accentInput) {
                draftAccentColor = '';
            }
            if (event.target === noteAccentInput) {
                draftNoteColor = '';
            }
            updatePreview();
        });
        form.addEventListener('change', function (event) {
            if (event.target === accentInput) {
                draftAccentColor = '';
            }
            if (event.target === noteAccentInput) {
                draftNoteColor = '';
            }
            updatePreview();
        });
        document.addEventListener('calendari:color-preview', function (event) {
            var draft = event.detail && event.detail.color ? event.detail.color : '';
            if (event.detail && 'note_accent_color' === event.detail.field) {
                draftNoteColor = draft;
            } else {
                draftAccentColor = draft;
            }
            updatePreview();
        });
        updatePreview();
    }

    initializeGeneratedPreview();

    function submitAjaxFilters(form, page, append) {
        var settings = window.CalendariAdmin || {};
        var card = form.closest('.calendari-card');
        var results = card ? card.querySelector('[data-filter-results]') : null;
        if (!results || !settings.ajaxUrl || !settings.filterNonce) {
            return;
        }
        append = true === append;
        if (append && '1' === results.getAttribute('data-loading')) {
            return;
        }

        var requestId = ++filterRequestId;
        form.setAttribute('data-filter-request-id', String(requestId));
        var payload = new URLSearchParams();
        payload.set('action', 'calendari_filter_database');
        payload.set('nonce', settings.filterNonce);
        payload.set('tab', (form.querySelector('[name="tab"]') || {}).value || '');
        payload.set('paged', String(page || 1));
        form.querySelectorAll('[data-dropdown-value]').forEach(function (input) {
            payload.set(input.name, input.value);
        });

        results.setAttribute('aria-busy', 'true');
        results.setAttribute('data-loading', '1');
        var status = form.querySelector('[data-filter-status]');
        if (status) {
            status.textContent = '';
        }
        var loadingStatus = results.querySelector('[data-infinite-scroll-status]');
        if (loadingStatus) {
            loadingStatus.textContent = append ? 'Loading more records…' : '';
        }
        updateClearFilterButton(form);

        fetch(settings.ajaxUrl, {
            method: 'POST',
            credentials: 'same-origin',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
            body: payload.toString(),
        }).then(function (response) {
            return response.json().then(function (data) {
                if (!response.ok || !data.success) {
                    throw new Error(data && data.data && data.data.message ? data.data.message : 'La richiesta dei filtri non è riuscita.');
                }
                return data.data;
            });
        }).then(function (data) {
            if (form.getAttribute('data-filter-request-id') !== String(requestId)) {
                return;
            }
            var items = results.querySelector('[data-filter-items]') || results;
            if (append) {
                appendFilterPage(items, data.html || '');
            } else {
                items.innerHTML = data.html || '';
            }
            results.setAttribute('data-next-page', String(data.next_page || ((page || 1) + 1)));
            results.setAttribute('data-has-more', data.has_more ? '1' : '0');
            var count = card.querySelector('[data-filter-count]');
            if (count && data.count_label) {
                count.textContent = data.count_label;
            }
            if (loadingStatus) {
                loadingStatus.textContent = '';
            }
            observeFilterSentinel(form, results);
            if ('1' !== results.getAttribute('data-restoring')) {
                updateFilterAddress(form);
            }
        }).catch(function (error) {
            if (form.getAttribute('data-filter-request-id') === String(requestId) && status) {
                status.textContent = settings.filterError || error.message;
            }
            if (form.getAttribute('data-filter-request-id') === String(requestId) && append && loadingStatus) {
                loadingStatus.textContent = settings.filterError || error.message;
                results.setAttribute('data-has-more', '0');
                observeFilterSentinel(form, results);
            }
        }).finally(function () {
            if (form.getAttribute('data-filter-request-id') !== String(requestId)) {
                return;
            }
            results.removeAttribute('aria-busy');
            results.removeAttribute('data-loading');
            updateClearFilterButton(form);
            if ('1' === results.getAttribute('data-restoring')) {
                var targetPages = Math.max(1, parseInt(results.getAttribute('data-restore-pages'), 10) || 1);
                var loadedPages = Math.max(1, (parseInt(results.getAttribute('data-next-page'), 10) || 2) - 1);
                if ('1' === results.getAttribute('data-has-more') && loadedPages < targetPages) {
                    submitAjaxFilters(form, loadedPages + 1, true);
                    return;
                }
                finishFilterRestore(form, results);
                return;
            }
            if (!infiniteScrollObserver) {
                window.requestAnimationFrame(checkFallbackInfiniteScroll);
            }
        });
    }

    document.querySelectorAll('[data-searchable-dropdown]').forEach(function (dropdown) {
        var trigger = dropdown.querySelector('.calendari-filter-trigger');
        var panel = dropdown.querySelector('.calendari-filter-panel');
        var search = dropdown.querySelector('[data-dropdown-search]');
        var hiddenValue = dropdown.querySelector('[data-dropdown-value]');
        var currentLabel = dropdown.querySelector('[data-dropdown-current]');
        var emptyMessage = dropdown.querySelector('.calendari-filter-empty');
        var options = Array.prototype.slice.call(dropdown.querySelectorAll('.calendari-filter-option'));

        if (!trigger || !panel || !search || !hiddenValue || !currentLabel) {
            return;
        }

        function visibleOptions() {
            return options.filter(function (option) {
                return !option.hidden;
            });
        }

        function filterOptions() {
            var query = search.value.trim().toLowerCase();
            var matches = 0;

            options.forEach(function (option) {
                var isMatch = !query || option.textContent.trim().toLowerCase().indexOf(query) !== -1;
                option.hidden = !isMatch;
                if (isMatch) {
                    matches++;
                }
            });

            if (emptyMessage) {
                emptyMessage.hidden = matches > 0;
            }
        }

        function closeDropdown(returnFocus) {
            panel.hidden = true;
            trigger.setAttribute('aria-expanded', 'false');
            if (returnFocus) {
                trigger.focus();
            }
        }

        function openDropdown() {
            panel.hidden = false;
            trigger.setAttribute('aria-expanded', 'true');
            filterOptions();
            search.focus();
            search.select();
        }

        function chooseOption(option) {
            hiddenValue.value = option.getAttribute('data-value');
            currentLabel.textContent = option.textContent.trim();
            options.forEach(function (item) {
                item.setAttribute('aria-selected', item === option ? 'true' : 'false');
            });
            search.value = '';
            filterOptions();
            closeDropdown(true);

            var form = dropdown.closest('form');
            if (form) {
                if (form.hasAttribute('data-ajax-filters')) {
                    submitAjaxFilters(form, 1);
                } else if (typeof form.requestSubmit === 'function') {
                    form.requestSubmit();
                } else {
                    form.submit();
                }
            }
        }

        trigger.addEventListener('click', function () {
            if (panel.hidden) {
                openDropdown();
            } else {
                closeDropdown(false);
            }
        });

        trigger.addEventListener('keydown', function (event) {
            if ('ArrowDown' === event.key) {
                event.preventDefault();
                openDropdown();
            } else if ('Escape' === event.key && !panel.hidden) {
                event.preventDefault();
                closeDropdown(true);
            }
        });

        search.addEventListener('input', filterOptions);
        search.addEventListener('keydown', function (event) {
            var visible = visibleOptions();
            if ('ArrowDown' === event.key && visible.length) {
                event.preventDefault();
                visible[0].focus();
            } else if ('Enter' === event.key && visible.length) {
                event.preventDefault();
                chooseOption(visible[0]);
            } else if ('Escape' === event.key) {
                event.preventDefault();
                closeDropdown(true);
            }
        });

        options.forEach(function (option) {
            option.addEventListener('click', function () {
                chooseOption(option);
            });
            option.addEventListener('keydown', function (event) {
                var visible = visibleOptions();
                var index = visible.indexOf(option);
                if ('ArrowDown' === event.key && index < visible.length - 1) {
                    event.preventDefault();
                    visible[index + 1].focus();
                } else if ('ArrowUp' === event.key) {
                    event.preventDefault();
                    if (index > 0) {
                        visible[index - 1].focus();
                    } else {
                        search.focus();
                    }
                } else if ('Escape' === event.key) {
                    event.preventDefault();
                    closeDropdown(true);
                }
            });
        });

        document.addEventListener('click', function (event) {
            if (!dropdown.contains(event.target) && !panel.hidden) {
                closeDropdown(false);
            }
        });
        filterOptions();
    });

    document.querySelectorAll('form[data-ajax-filters]').forEach(function (form) {
        updateClearFilterButton(form);

        form.addEventListener('submit', function (event) {
            event.preventDefault();
            submitAjaxFilters(form, 1);
        });

        var clearButton = form.querySelector('[data-clear-filters]');
        if (clearButton) {
            clearButton.addEventListener('click', function () {
                form.querySelectorAll('[data-dropdown-value]').forEach(function (hiddenValue) {
                    var dropdown = hiddenValue.closest('[data-searchable-dropdown]');
                    var defaultValue = hiddenValue.getAttribute('data-default-value') || '';
                    hiddenValue.value = defaultValue;
                    if (!dropdown) {
                        return;
                    }

                    var options = Array.prototype.slice.call(dropdown.querySelectorAll('.calendari-filter-option'));
                    var defaultOption = options.find(function (option) {
                        return option.getAttribute('data-value') === defaultValue;
                    });
                    var currentLabel = dropdown.querySelector('[data-dropdown-current]');
                    var search = dropdown.querySelector('[data-dropdown-search]');
                    var emptyMessage = dropdown.querySelector('.calendari-filter-empty');

                    if (defaultOption && currentLabel) {
                        currentLabel.textContent = defaultOption.textContent.trim();
                    }
                    options.forEach(function (option) {
                        option.hidden = false;
                        option.setAttribute('aria-selected', option === defaultOption ? 'true' : 'false');
                    });
                    if (search) {
                        search.value = '';
                    }
                    if (emptyMessage) {
                        emptyMessage.hidden = true;
                    }
                });
                submitAjaxFilters(form, 1);
            });
        }

        var card = form.closest('.calendari-card');
        var results = card ? card.querySelector('[data-filter-results]') : null;
        if (results) {
            beginFilterRestore(form, results);
        }
    });

    document.querySelectorAll('form[data-preserve-filter-position]').forEach(function (modalForm) {
        modalForm.addEventListener('submit', function () {
            var card = modalForm.closest('.calendari-card');
            var filterForm = card ? card.querySelector('form[data-ajax-filters]') : null;
            var results = card ? card.querySelector('[data-filter-results]') : null;
            if (filterForm) {
                modalForm.querySelectorAll('[data-return-filter]').forEach(function (returnField) {
                    var filterName = returnField.getAttribute('data-return-filter');
                    var currentFilter = filterForm.querySelector('[name="' + filterName + '"]');
                    if (currentFilter) {
                        returnField.value = currentFilter.value;
                    }
                });
            }

            var returnPages = modalForm.querySelector('[data-return-pages]');
            if (returnPages && results) {
                returnPages.value = String(Math.max(1, (parseInt(results.getAttribute('data-next-page'), 10) || 2) - 1));
            }
            var returnScroll = modalForm.querySelector('[data-return-scroll]');
            if (returnScroll) {
                returnScroll.value = String(Math.max(0, Math.round(window.scrollY || window.pageYOffset || 0)));
            }
        });
    });

    if (!infiniteScrollObserver) {
        var scrollCheckPending = false;
        function scheduleFallbackScrollCheck() {
            if (scrollCheckPending) {
                return;
            }
            scrollCheckPending = true;
            window.requestAnimationFrame(function () {
                scrollCheckPending = false;
                checkFallbackInfiniteScroll();
            });
        }
        window.addEventListener('scroll', scheduleFallbackScrollCheck, { passive: true });
        window.addEventListener('resize', scheduleFallbackScrollCheck);
        scheduleFallbackScrollCheck();
    }

    var shortcodeBuilder = document.getElementById('calendari-shortcode-builder-form');
    if (shortcodeBuilder) {
        var calendarType = shortcodeBuilder.querySelector('[name="builder_tipologia"]');
        var academicYear = shortcodeBuilder.querySelector('[name="builder_aa_id"]');
        var courseType = shortcodeBuilder.querySelector('[name="builder_tipo_corso"]');
        var examAppealType = shortcodeBuilder.querySelector('[name="builder_tipo_appello"]');
        var calendarView = shortcodeBuilder.querySelector('[name="builder_view"]');
        var examTypeFilter = shortcodeBuilder.querySelector('[name="builder_filtro_tipo_prova"]');
        var previewMode = shortcodeBuilder.querySelector('[name="preview"]');
        var previewButton = shortcodeBuilder.querySelector('button[type="submit"]');
        var builderStatus = shortcodeBuilder.querySelector('[data-builder-status]');
        var examFields = ['builder_mostra_tipo_prova', 'builder_filtro_tipo_prova'].map(function (name) {
            return shortcodeBuilder.querySelector('[name="' + name + '"]');
        }).filter(Boolean);
        var builderOptionsRequestId = 0;
        var builderOptionsLoading = false;
        var builderValidationAttempted = '1' === shortcodeBuilder.getAttribute('data-validation-attempted');

        function updateBuilderStatus(message) {
            if (!builderStatus) {
                return;
            }
            builderStatus.textContent = message || '';
        }

        function removeBuilderToast() {
            var toast = shortcodeBuilder.closest('.calendari-admin');
            toast = toast ? toast.querySelector('[data-builder-toast]') : null;
            if (toast) {
                cancelNoticeDismissal(toast);
                toast.remove();
            }
        }

        function showBuilderToast(message, role) {
            if (!message) {
                removeBuilderToast();
                return;
            }

            var admin = shortcodeBuilder.closest('.calendari-admin') || document.body;
            var toast = admin.querySelector('[data-builder-toast]');
            if (!toast) {
                toast = document.createElement('div');
                toast.className = 'calendari-builder-validation calendari-status-notice';
                toast.setAttribute('data-builder-toast', '');
                toast.appendChild(document.createElement('p'));
                admin.appendChild(toast);
            }

            toast.setAttribute('role', role || 'status');
            toast.setAttribute('aria-live', 'alert' === role ? 'assertive' : 'polite');
            toast.classList.toggle('is-error', 'alert' === role);
            toast.classList.remove('is-dismissing');
            if ('alert' === role) {
                cancelNoticeDismissal(toast);
                toast.id = 'calendari-builder-validation';
            } else {
                toast.removeAttribute('id');
                scheduleNoticeDismissal(toast, 5000);
            }
            toast.querySelector('p').textContent = message;
        }

        function clearBuilderOutput() {
            removeBuilderToast();
            updateBuilderStatus('');
            var serverValidation = document.getElementById('calendari-builder-validation');
            if (serverValidation) {
                serverValidation.remove();
            }
            document.querySelectorAll('.calendari-builder-validation, .calendari-generated-shortcode, .calendari-preview-card').forEach(function (element) {
                element.hidden = true;
            });
        }

        function getMissingBuilderFields() {
            var selectedType = calendarType ? calendarType.value : '';
            var requiredFields = 'esami' === selectedType
                ? [academicYear, courseType]
                : ('laurea' === selectedType ? [academicYear] : [calendarType]);

            return requiredFields.filter(function (field) {
                return field && '' === field.value;
            });
        }

        function applyBuilderFieldErrors(missingFields) {
            [calendarType, academicYear, courseType].filter(Boolean).forEach(function (field) {
                var isMissing = missingFields.indexOf(field) !== -1;
                var label = field.closest('label');
                if (label) {
                    label.classList.toggle('is-error', isMissing);
                }
                if (isMissing) {
                    field.setAttribute('aria-invalid', 'true');
                    field.setAttribute('aria-describedby', 'calendari-builder-validation');
                } else {
                    field.removeAttribute('aria-invalid');
                    field.removeAttribute('aria-describedby');
                }
                syncAdminSelect(field);
            });
        }

        function getBuilderValidationMessage(missingFields) {
            if (calendarType && missingFields.indexOf(calendarType) !== -1) {
                return 'Seleziona una tipologia di calendario per generare l’anteprima.';
            }
            if ('laurea' === calendarType.value) {
                return 'Seleziona un anno accademico per generare l’anteprima delle Sessioni di Laurea.';
            }
            if (missingFields.indexOf(academicYear) !== -1 && missingFields.indexOf(courseType) !== -1) {
                return 'Seleziona un anno accademico e un tipo di corso per generare l’anteprima degli esami.';
            }
            if (missingFields.indexOf(academicYear) !== -1) {
                return 'Seleziona un anno accademico per generare l’anteprima degli esami.';
            }
            return 'Seleziona un tipo di corso per generare l’anteprima degli esami.';
        }

        function refreshBuilderValidation() {
            if (!builderValidationAttempted) {
                applyBuilderFieldErrors([]);
                return [];
            }

            var missingFields = getMissingBuilderFields();
            applyBuilderFieldErrors(missingFields);
            if (missingFields.length) {
                var message = getBuilderValidationMessage(missingFields);
                updateBuilderStatus(message);
                showBuilderToast(message, 'alert');
            } else {
                builderValidationAttempted = false;
                shortcodeBuilder.removeAttribute('data-validation-attempted');
                updateBuilderStatus('');
                removeBuilderToast();
            }

            return missingFields;
        }

        function syncBuilderFields() {
            var selectedType = calendarType ? calendarType.value : '';
            var hasType = 'esami' === selectedType || 'laurea' === selectedType;
            var isExamCalendar = 'esami' === selectedType;
            var isCdsCourse = isExamCalendar && courseType && 'cds' === courseType.value.toLowerCase();

            if (academicYear) {
                academicYear.disabled = !hasType;
                var academicYearLabel = academicYear.closest('label');
                if (academicYearLabel) {
                    academicYearLabel.classList.toggle('is-disabled', academicYear.disabled);
                }
            }
            if (courseType) {
                courseType.disabled = !isExamCalendar;
                var courseTypeLabel = courseType.closest('label');
                if (courseTypeLabel) {
                    courseTypeLabel.classList.toggle('is-disabled', courseType.disabled);
                }
            }
            if (examAppealType) {
                examAppealType.disabled = !isExamCalendar;
                var appealTypeLabel = examAppealType.closest('label');
                if (appealTypeLabel) {
                    appealTypeLabel.classList.toggle('is-disabled', examAppealType.disabled);
                }
            }
            examFields.forEach(function (field) {
                field.disabled = !isCdsCourse;
                var label = field.closest('label');
                if (label) {
                    label.classList.toggle('is-disabled', field.disabled);
                }
            });
            if (calendarView) {
                var tabbedViewOption = calendarView.querySelector('option[value="tabs"]');
                if (tabbedViewOption) {
                    tabbedViewOption.disabled = !isCdsCourse || !examTypeFilter || 'tutti' !== examTypeFilter.value;
                }
                if (tabbedViewOption && tabbedViewOption.disabled && 'tabs' === calendarView.value) {
                    calendarView.value = 'table';
                }
                calendarView.disabled = !hasType;
                var viewLabel = calendarView.closest('label');
                if (viewLabel) {
                    viewLabel.classList.toggle('is-disabled', calendarView.disabled);
                }
            }
            updateNoteButton();
            if (previewButton) {
                previewButton.disabled = !hasType || builderOptionsLoading;
            }
            syncAdminSelects(shortcodeBuilder);
        }

        function replaceSelectOptions(select, values, selectedValue, normalizeValues) {
            if (!select) {
                return;
            }

            var placeholder = select.options.length ? select.options[0].textContent : '';
            select.textContent = '';
            var placeholderOption = document.createElement('option');
            placeholderOption.value = '';
            placeholderOption.textContent = placeholder;
            select.appendChild(placeholderOption);

            (Array.isArray(values) ? values : []).forEach(function (rawValue) {
                var isOptionObject = rawValue && 'object' === typeof rawValue;
                var value = isOptionObject ? String(rawValue.value || '') : String(rawValue);
                var label = isOptionObject ? String(rawValue.label || value) : value;
                var option = document.createElement('option');
                option.value = normalizeValues ? value.toLowerCase() : value;
                option.textContent = label;
                select.appendChild(option);
            });

            select.value = selectedValue || '';
            if (select.value !== (selectedValue || '')) {
                select.value = '';
            }
            syncAdminSelect(select);
        }

        function loadBuilderOptions(selectedType, selectedAcademicYear, preserveAcademicYear) {
            var settings = window.CalendariAdmin || {};
            var requestId = ++builderOptionsRequestId;

            if (!selectedType) {
                builderOptionsLoading = false;
                replaceSelectOptions(academicYear, [], '', false);
                replaceSelectOptions(courseType, [], '', true);
                updateBuilderStatus('');
                removeBuilderToast();
                shortcodeBuilder.removeAttribute('aria-busy');
                syncBuilderFields();
                return;
            }

            if (!settings.ajaxUrl || !settings.builderNonce) {
                builderOptionsLoading = false;
                updateBuilderStatus('');
                showBuilderToast(settings.builderOptionsError || 'Impossibile caricare le opzioni per la tipologia selezionata.', 'alert');
                syncBuilderFields();
                return;
            }

            var payload = new URLSearchParams();
            payload.set('action', 'calendari_shortcode_builder_options');
            payload.set('nonce', settings.builderNonce);
            payload.set('builder_tipologia', selectedType);
            payload.set('builder_aa_id', selectedAcademicYear || '');
            builderOptionsLoading = true;
            shortcodeBuilder.setAttribute('aria-busy', 'true');
            updateBuilderStatus('Caricamento delle opzioni…');
            syncBuilderFields();

            fetch(settings.ajaxUrl, {
                method: 'POST',
                credentials: 'same-origin',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
                body: payload.toString(),
            }).then(function (response) {
                return response.json().then(function (data) {
                    if (!response.ok || !data.success) {
                        throw new Error(data && data.data && data.data.message ? data.data.message : 'La richiesta delle opzioni non è riuscita.');
                    }
                    return data.data;
                });
            }).then(function (data) {
                if (requestId !== builderOptionsRequestId) {
                    return;
                }

                var years = Array.isArray(data.academic_years) ? data.academic_years : [];
                var courses = Array.isArray(data.course_types) ? data.course_types : [];
                replaceSelectOptions(academicYear, years, preserveAcademicYear ? selectedAcademicYear : '', false);
                replaceSelectOptions(courseType, courses, '', true);

                if (builderValidationAttempted) {
                    refreshBuilderValidation();
                } else if (!years.length) {
                    updateBuilderStatus('');
                    showBuilderToast('Non sono disponibili anni accademici per questa tipologia di calendario.', 'status');
                } else if ('esami' === selectedType && !courses.length) {
                    updateBuilderStatus('');
                    showBuilderToast('Non sono disponibili tipi di corso per l’anno accademico selezionato.', 'status');
                } else {
                    updateBuilderStatus('');
                    showBuilderToast('Opzioni aggiornate.', 'status');
                }
            }).catch(function () {
                if (requestId === builderOptionsRequestId) {
                    updateBuilderStatus('');
                    showBuilderToast(settings.builderOptionsError || 'Impossibile caricare le opzioni per la tipologia selezionata.', 'alert');
                }
            }).finally(function () {
                if (requestId !== builderOptionsRequestId) {
                    return;
                }
                builderOptionsLoading = false;
                shortcodeBuilder.removeAttribute('aria-busy');
                syncBuilderFields();
            });
        }

        shortcodeBuilder.addEventListener('change', function () {
            if (previewMode) {
                previewMode.value = '0';
            }
            syncBuilderFields();
            if (!builderOptionsLoading && !getMissingBuilderFields().length) {
                removeBuilderToast();
                updateBuilderStatus('');
                var staleValidation = document.getElementById('calendari-builder-validation');
                if (staleValidation) {
                    staleValidation.remove();
                }
                document.querySelectorAll('.calendari-generated-shortcode, .calendari-preview-card').forEach(function (element) {
                    element.classList.add('is-refreshing');
                });
            } else {
                clearBuilderOutput();
            }
            refreshBuilderValidation();
            autoPreview();
        });

        var draftKey = 'calendariShortcodeDraft';
        var autoTimer = 0;
        var autoToken = 0;

        function builderQuery() {
            var params = new URLSearchParams(new FormData(shortcodeBuilder));
            params.set('preview', '1');
            return params.toString();
        }

        function setDraftCookie(query) {
            var secure = 'https:' === window.location.protocol ? '; Secure' : '';
            var value = query && query.length < 3500 ? encodeURIComponent(query) : '';
            document.cookie = 'calendariShortcodeDraft=' + value + '; path=' + window.location.pathname.replace(/[^\/]*$/, '') + '; max-age=' + (value ? 31536000 : 0) + '; SameSite=Lax' + secure;
        }

        function saveBuilderDraft() {
            try {
                if (calendarType && calendarType.value && !getMissingBuilderFields().length) {
                    var savedQuery = builderQuery();
                    window.localStorage.setItem(draftKey, savedQuery);
                    setDraftCookie(savedQuery);
                }
            } catch (error) {
                return;
            }
        }

        function autoPreview() {
            window.clearTimeout(autoTimer);
            if (builderOptionsLoading || getMissingBuilderFields().length) {
                return;
            }
            var query = builderQuery();
            saveBuilderDraft();
            autoTimer = window.setTimeout(function () {
                var token = ++autoToken;
                window.fetch(window.location.pathname + '?' + query, { credentials: 'same-origin' })
                    .then(function (response) { return response.text(); })
                    .then(function (html) {
                        if (token !== autoToken) {
                            return;
                        }
                        var doc = new DOMParser().parseFromString(html, 'text/html');
                        var code = doc.querySelector('.calendari-generated-shortcode');
                        var preview = doc.querySelector('.calendari-preview-card');
                        var card = shortcodeBuilder.closest('.calendari-builder-card');
                        var currentCode = document.querySelector('.calendari-generated-shortcode');
                        var currentPreview = document.querySelector('.calendari-preview-card');
                        var shown = [];

                        if (code && currentCode) {
                            currentCode.querySelector('input').value = code.querySelector('input').value;
                            currentCode.hidden = false;
                            shown.push(currentCode);
                        } else if (code) {
                            var codeNode = document.importNode(code, true);
                            codeNode.classList.add('is-entering');
                            card.appendChild(codeNode);
                            codeNode.querySelectorAll('[data-copy-target]').forEach(bindCopyButton);
                            shown.push(codeNode);
                        } else if (currentCode) {
                            currentCode.remove();
                        }

                        if (preview && currentPreview) {
                            currentPreview.replaceChildren.apply(currentPreview, Array.prototype.map.call(preview.childNodes, function (child) {
                                return document.importNode(child, true);
                            }));
                            currentPreview.hidden = false;
                            if (window.calendariInitContent) {
                                window.calendariInitContent(currentPreview);
                            }
                            shown.push(currentPreview);
                        } else if (preview) {
                            var previewNode = document.importNode(preview, true);
                            previewNode.classList.add('is-entering');
                            card.insertAdjacentElement('afterend', previewNode);
                            if (window.calendariInitContent) {
                                window.calendariInitContent(previewNode);
                            }
                            shown.push(previewNode);
                        } else if (currentPreview) {
                            currentPreview.remove();
                        }

                        shown.forEach(function (node) {
                            void node.offsetHeight;
                            node.classList.remove('is-entering', 'is-refreshing');
                        });
                        window.history.replaceState(null, '', window.location.pathname + '?' + query);
                    });
            }, 350);
        }

        if (/[?&]builder_tipologia=/.test(window.location.search) || document.querySelector('.calendari-generated-shortcode')) {
            if (document.querySelector('.calendari-generated-shortcode')) {
                saveBuilderDraft();
            }
        } else {
            try {
                var storedDraft = window.localStorage.getItem(draftKey);
                if (storedDraft && /(^|&)builder_tipologia=/.test(storedDraft)) {
                    window.location.replace(window.location.pathname + '?' + storedDraft);
                }
            } catch (error) {
                storedDraft = null;
            }
        }

        var builderResetDialog = document.querySelector('[data-builder-reset-dialog]');
        var builderResetButton = document.querySelector('[data-builder-reset]');
        if (builderResetDialog && builderResetButton) {
            builderResetButton.addEventListener('click', function () {
                builderResetDialog.showModal();
            });
            builderResetDialog.querySelector('[data-builder-reset-cancel]').addEventListener('click', function () {
                builderResetDialog.close();
            });
            builderResetDialog.querySelector('[data-builder-reset-confirm]').addEventListener('click', function () {
                try {
                    window.localStorage.removeItem(draftKey);
                } catch (error) {
                    // Storage not available: the page is reloaded anyway.
                }
                setDraftCookie('');
                window.location.href = window.location.pathname + '?page=calendari&tab=shortcode';
            });
        }

        shortcodeBuilder.addEventListener('submit', function (event) {
            var missingFields = getMissingBuilderFields();
            if (missingFields.length) {
                event.preventDefault();
                builderValidationAttempted = true;
                shortcodeBuilder.setAttribute('data-validation-attempted', '1');
                clearBuilderOutput();
                missingFields = refreshBuilderValidation();
                if (previewMode) {
                    previewMode.value = '0';
                }
                if (missingFields.length) {
                    missingFields[0].focus();
                }
                return;
            }

            builderValidationAttempted = false;
            shortcodeBuilder.removeAttribute('data-validation-attempted');
            applyBuilderFieldErrors([]);
            removeBuilderToast();
            updateBuilderStatus('');
            if (previewMode) {
                previewMode.value = '1';
            }
        });

        if (calendarType) {
            calendarType.addEventListener('change', function () {
                if (academicYear) {
                    academicYear.value = '';
                }
                if (courseType) {
                    courseType.value = '';
                }
                replaceSelectOptions(academicYear, [], '', false);
                replaceSelectOptions(courseType, [], '', true);
                syncBuilderFields();
                refreshBuilderValidation();
                loadBuilderOptions(calendarType.value, '', false);
            });
        }

        if (academicYear) {
            academicYear.addEventListener('change', function () {
                if (calendarType && 'esami' === calendarType.value) {
                    if (courseType) {
                        courseType.value = '';
                        replaceSelectOptions(courseType, [], '', true);
                    }
                    refreshBuilderValidation();
                    loadBuilderOptions(calendarType.value, academicYear.value, true);
                }
            });
        }

        if (courseType) {
            courseType.addEventListener('change', function () {
                if ('cds' !== courseType.value.toLowerCase()) {
                    var showType = shortcodeBuilder.querySelector('[name="builder_mostra_tipo_prova"]');
                    var filterType = shortcodeBuilder.querySelector('[name="builder_filtro_tipo_prova"]');
                    if (showType) {
                        showType.value = 'nascondi';
                    }
                    if (filterType) {
                        filterType.value = 'tutti';
                    }
                    if (calendarView && 'tabs' === calendarView.value) {
                        calendarView.value = 'table';
                    }
                }
                syncBuilderFields();
            });
        }


        var notesButton = shortcodeBuilder.querySelector('[data-open-builder-notes]');
        var notesCount = shortcodeBuilder.querySelector('[data-builder-note-count]');
        var notesInput = shortcodeBuilder.querySelector('[name="builder_notes"]');
        var notesModal = document.getElementById('calendari-builder-notes-modal');
        var notesRequestId = 0;

        function readNotesData() {
            try {
                var data = JSON.parse(notesInput && notesInput.value ? notesInput.value : '{}');
                return data && 'object' === typeof data && !Array.isArray(data) ? data : {};
            } catch (error) {
                return {};
            }
        }

        function currentNoteTabs() {
            return calendarView && 'tabs' === calendarView.value ? ['scritta', 'orale'] : ['table'];
        }

        function noteTabLabel(tab) {
            if ('scritta' === tab) {
                return 'Prova scritta';
            }
            return 'orale' === tab ? 'Prova orale' : 'Note';
        }

        function updateNoteButton() {
            if (!notesButton) {
                return;
            }
            var type = calendarType ? calendarType.value : '';
            var hasYear = academicYear && '' !== academicYear.value;
            var ready = hasYear && ('laurea' === type || ('esami' === type && courseType && '' !== courseType.value));
            notesButton.disabled = !ready || builderOptionsLoading;
            notesButton.title = ready ? '' : 'Seleziona anno accademico e tipo corso per aggiungere le note.';
            var data = readNotesData();
            var tabs = currentNoteTabs();
            var total = 0;
            Object.keys(data).forEach(function (group) {
                tabs.forEach(function (tab) {
                    if (data[group] && 'string' === typeof data[group][tab] && '' !== data[group][tab].trim()) {
                        total++;
                    }
                });
            });
            if (notesCount) {
                notesCount.hidden = 0 === total;
                notesCount.textContent = total ? String(total) : '';
            }
        }

        function closeNotesModal() {
            if (!notesModal) {
                return;
            }
            if (typeof notesModal.close === 'function' && notesModal.open) {
                notesModal.close();
            } else {
                notesModal.removeAttribute('open');
            }
            if (notesButton) {
                notesButton.focus();
            }
        }

        function renderNoteFields(groups, data, tabs) {
            var fields = notesModal.querySelector('[data-notes-fields]');
            fields.textContent = '';
            groups.forEach(function (group) {
                var section = document.createElement('section');
                section.className = 'calendari-notes-group';
                section.setAttribute('data-notes-group', group);
                if (group) {
                    var heading = document.createElement('h3');
                    heading.textContent = group;
                    section.appendChild(heading);
                }
                tabs.forEach(function (tab) {
                    var label = document.createElement('label');
                    var caption = document.createElement('span');
                    caption.textContent = noteTabLabel(tab);
                    var area = document.createElement('textarea');
                    area.rows = 3;
                    area.maxLength = 2000;
                    area.setAttribute('data-notes-tab', tab);
                    area.value = data[group] && 'string' === typeof data[group][tab] ? data[group][tab] : '';
                    label.appendChild(caption);
                    label.appendChild(area);
                    section.appendChild(label);
                });
                fields.appendChild(section);
            });
        }

        function openNotesModal() {
            if (!notesModal || !notesButton || notesButton.disabled) {
                return;
            }
            var settings = window.CalendariAdmin || {};
            var tabs = currentNoteTabs();
            var status = notesModal.querySelector('[data-notes-status]');
            var saveButton = notesModal.querySelector('[data-notes-save]');
            var requestId = ++notesRequestId;
            notesModal.querySelector('[data-notes-fields]').textContent = '';
            notesModal.querySelector('[data-notes-hint]').textContent = tabs.length > 1
                ? 'Ogni scheda ha le sue note: scrivi una nota per riga.'
                : 'Scrivi una nota per riga: compariranno sotto la tabella.';
            status.hidden = false;
            status.classList.remove('is-error');
            status.textContent = 'Caricamento dei gruppi…';
            saveButton.disabled = true;
            if (typeof notesModal.showModal === 'function') {
                notesModal.showModal();
            } else {
                notesModal.setAttribute('open', '');
            }

            var payload = new URLSearchParams();
            payload.set('action', 'calendari_builder_note_groups');
            payload.set('nonce', settings.builderNonce || '');
            payload.set('builder_tipologia', calendarType ? calendarType.value : '');
            payload.set('builder_aa_id', academicYear ? academicYear.value : '');
            payload.set('builder_tipo_corso', courseType ? courseType.value : '');
            payload.set('builder_tipo_appello', examAppealType ? examAppealType.value : '');
            payload.set('builder_filtro_tipo_prova', examTypeFilter ? examTypeFilter.value : '');
            fetch(settings.ajaxUrl, {
                method: 'POST',
                credentials: 'same-origin',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
                body: payload.toString(),
            }).then(function (response) {
                return response.json().then(function (data) {
                    if (!response.ok || !data.success) {
                        throw new Error('groups');
                    }
                    return data.data;
                });
            }).then(function (data) {
                if (requestId !== notesRequestId) {
                    return;
                }
                var groups = Array.isArray(data.groups) && data.groups.length ? data.groups : [''];
                status.hidden = true;
                renderNoteFields(groups, readNotesData(), tabs);
                saveButton.disabled = false;
                var first = notesModal.querySelector('textarea');
                if (first) {
                    first.focus();
                }
            }).catch(function () {
                if (requestId !== notesRequestId) {
                    return;
                }
                status.hidden = false;
                status.classList.add('is-error');
                status.textContent = 'Impossibile caricare i gruppi. Riprova.';
            });
        }

        function saveNotes() {
            var data = readNotesData();
            notesModal.querySelectorAll('[data-notes-group]').forEach(function (section) {
                var group = section.getAttribute('data-notes-group');
                section.querySelectorAll('textarea[data-notes-tab]').forEach(function (area) {
                    var tab = area.getAttribute('data-notes-tab');
                    var text = area.value.trim();
                    data[group] = data[group] || {};
                    if (text) {
                        data[group][tab] = text;
                    } else {
                        delete data[group][tab];
                    }
                });
                if (!Object.keys(data[group]).length) {
                    delete data[group];
                }
            });
            notesInput.value = JSON.stringify(data);
            updateNoteButton();
            closeNotesModal();
            autoPreview();
        }

        if (notesButton && notesModal && notesInput) {
            notesButton.addEventListener('click', openNotesModal);
            notesModal.querySelector('[data-notes-cancel]').addEventListener('click', closeNotesModal);
            notesModal.querySelector('[data-notes-save]').addEventListener('click', saveNotes);
            notesModal.addEventListener('click', function (event) {
                if (event.target === notesModal) {
                    closeNotesModal();
                }
            });
        }

        if (academicYear) {
            academicYear.addEventListener('change', updateNoteButton);
        }

        [calendarView, examTypeFilter].forEach(function (field) {
            if (field) {
                field.addEventListener('change', syncBuilderFields);
            }
        });

        syncBuilderFields();
    }

    var groupForm = document.getElementById('calendari-group-form');
    if (groupForm) {
        var groupFormId = groupForm.querySelector('[name="id"]');
        var groupFormTitle = document.getElementById('calendari-group-form-title');
        var groupFields = {
            aaId: groupForm.querySelector('[name="aa_id"]'),
            course: groupForm.querySelector('[name="tipo_corso"]'),
            group: groupForm.querySelector('[name="gruppo"]'),
            effectiveFrom: groupForm.querySelector('[name="effective_from"]'),
            codes: groupForm.querySelector('[name="cds_ids"]'),
            note: groupForm.querySelector('[name="nota_pubblica"]'),
            order: groupForm.querySelector('[name="ordine"]'),
        };
        var groupIdentityFields = Array.prototype.slice.call(groupForm.querySelectorAll('[data-group-identity]'));

        document.querySelectorAll('[data-group-create]').forEach(function (button) {
            button.addEventListener('click', function () {
                groupForm.reset();
                groupFormId.value = '0';
                groupIdentityFields.forEach(function (field) { field.readOnly = false; });
                groupFormTitle.textContent = 'Nuovo gruppo';
                groupFields.aaId.focus();
            });
        });

        document.addEventListener('click', function (event) {
            var button = event.target.closest ? event.target.closest('[data-course-group-edit]') : null;
            if (!button) {
                return;
            }
            groupForm.reset();
            groupFormId.value = button.getAttribute('data-id') || '0';
            var isUngrouped = '1' === button.getAttribute('data-group-ungrouped');
            var hasSavedGroup = '0' !== groupFormId.value;
            groupIdentityFields.forEach(function (field) { field.readOnly = hasSavedGroup || isUngrouped; });
            groupFormTitle.textContent = isUngrouped ? 'Corsi senza gruppo' : 'Modifica gruppo';
            groupFields.aaId.value = button.getAttribute('data-aa-id') || '';
            groupFields.course.value = button.getAttribute('data-course') || '';
            groupFields.group.value = button.getAttribute('data-group') || '';
            groupFields.codes.value = button.getAttribute('data-cds-ids') || '';
            groupFields.note.value = button.getAttribute('data-note') || '';
            groupFields.order.value = button.getAttribute('data-order') || '0';
            groupFields.aaId.focus();
        });
    }

    var degreeSessionModal = document.getElementById('calendari-degree-session-modal');
    if (degreeSessionModal) {
        var degreeSessionForm = degreeSessionModal.querySelector('form');
        var degreeSessionId = degreeSessionModal.querySelector('[name="id"]');
        var degreeSessionTitle = document.getElementById('calendari-degree-modal-title');
        var degreeSessionAaId = degreeSessionModal.querySelector('[name="aa_id"]');
        var degreeSessionDate = degreeSessionModal.querySelector('[name="data"]');
        var degreeSessionVenue = degreeSessionModal.querySelector('[name="sede"]');
        var closeDegreeSessionModal = degreeSessionModal.close
            ? function () { degreeSessionModal.close(); }
            : function () { degreeSessionModal.removeAttribute('open'); };

        function openDegreeSessionModal(record) {
            degreeSessionForm.reset();
            degreeSessionId.value = record ? record.id : '0';
            degreeSessionTitle.textContent = record ? 'Modifica Sessione' : 'Nuova Sessione';
            if (record) {
                degreeSessionAaId.value = record.aaId;
                degreeSessionDate.value = record.date;
                degreeSessionVenue.value = record.venue;
            }
            syncDatePickerDisplays(degreeSessionModal);
            if (degreeSessionModal.showModal) {
                degreeSessionModal.showModal();
            } else {
                degreeSessionModal.setAttribute('open', '');
            }
            degreeSessionAaId.focus();
        }

        document.querySelectorAll('[data-degree-session-create]').forEach(function (button) {
            button.addEventListener('click', function () {
                openDegreeSessionModal(null);
            });
        });

        document.addEventListener('click', function (event) {
            var button = event.target.closest ? event.target.closest('[data-degree-session-edit]') : null;
            if (!button) {
                return;
            }
            openDegreeSessionModal({
                id: button.getAttribute('data-id'),
                aaId: button.getAttribute('data-aa-id'),
                date: button.getAttribute('data-date'),
                venue: button.getAttribute('data-venue'),
            });
        });

        degreeSessionForm.addEventListener('submit', function (event) {
            event.preventDefault();
            submitAdminModal(degreeSessionForm, closeDegreeSessionModal, 'calendari_save_degree_session');
        });

        degreeSessionModal.querySelectorAll('[data-degree-modal-cancel]').forEach(function (button) {
            button.addEventListener('click', closeDegreeSessionModal);
        });

        degreeSessionModal.addEventListener('click', function (event) {
            if (event.target === degreeSessionModal) {
                closeDegreeSessionModal();
            }
        });
    }

    var examSessionModal = document.getElementById('calendari-exam-modal');
    if (examSessionModal) {
        var examSessionForm = examSessionModal.querySelector('form');
        var examSessionId = examSessionModal.querySelector('[name="id"]');
        var examSessionTitle = document.getElementById('calendari-exam-modal-title');
        var examSessionBookingVisibility = examSessionModal.querySelector('[name="booking_dates_tbd"]');
        var examSessionFields = {
            aaId: examSessionModal.querySelector('[name="aa_id"]'),
            course: examSessionModal.querySelector('[name="tipo_corso"]'),
            courseIds: examSessionModal.querySelector('[name="cds_ids"]'),
            group: examSessionModal.querySelector('[name="gruppo"]'),
            appealType: examSessionModal.querySelector('[name="tipo_appello"]'),
            extraordinaryNote: examSessionModal.querySelector('[name="nota_straordinario"]'),
            bookingOpen: examSessionModal.querySelector('[name="data_apertura_prenotazioni"]'),
            bookingClose: examSessionModal.querySelector('[name="data_chiusura_prenotazioni"]'),
            examDate: examSessionModal.querySelector('[name="data_esami"]'),
            pwDeadline: examSessionModal.querySelector('[name="data_termine_pw"]'),
            examType: examSessionModal.querySelector('[name="tipo_prova"]'),
            venue: examSessionModal.querySelector('[name="sede"]'),
        };
        var examTypeLabel = examSessionFields.examType.closest('[data-exam-type-field]');
        var extraordinaryNoteLabel = examSessionFields.extraordinaryNote
            ? examSessionFields.extraordinaryNote.closest('[data-extraordinary-note-field]')
            : null;
        var autoAssignedClilGroup = false;
        var autoHiddenBookingDates = false;
        var bookingVisibilityBeforeAuto = '0';
        var closeExamSessionModal = examSessionModal.close
            ? function () { examSessionModal.close(); }
            : function () { examSessionModal.removeAttribute('open'); };

        function applyClilGroupDefault() {
            var hasPwDeadline = '' !== examSessionFields.pwDeadline.value.trim();
            var groupName = examSessionFields.group.value.trim();

            if (hasPwDeadline && '' === groupName) {
                examSessionFields.group.value = 'CLIL';
                autoAssignedClilGroup = true;
            } else if (!hasPwDeadline && autoAssignedClilGroup && 'CLIL' === groupName.toUpperCase()) {
                examSessionFields.group.value = '';
                autoAssignedClilGroup = false;
            }
        }

        function syncExtraordinaryNoteField() {
            if (!examSessionFields.appealType || !examSessionFields.extraordinaryNote || !extraordinaryNoteLabel) {
                return;
            }
            var isExtraordinaryAppeal = 'straordinario' === examSessionFields.appealType.value.trim().toLowerCase();
            extraordinaryNoteLabel.hidden = !isExtraordinaryAppeal;
            if (!isExtraordinaryAppeal) {
                examSessionFields.extraordinaryNote.value = '';
            }
        }

        function syncBookingDateVisibility(preserveDefault) {
            if (!examSessionBookingVisibility) {
                return;
            }
            var missingDate = !examSessionFields.bookingOpen.value.trim() || !examSessionFields.bookingClose.value.trim();
            if (missingDate) {
                if (!autoHiddenBookingDates && !preserveDefault) {
                    bookingVisibilityBeforeAuto = examSessionBookingVisibility.value || '0';
                }
                autoHiddenBookingDates = true;
                examSessionBookingVisibility.value = '1';
                } else if (autoHiddenBookingDates) {
                    examSessionBookingVisibility.value = bookingVisibilityBeforeAuto;
                    autoHiddenBookingDates = false;
                }
                syncAdminSelect(examSessionBookingVisibility);
            }

        function openExamSessionModal(record) {
            examSessionForm.reset();
            autoAssignedClilGroup = false;
            autoHiddenBookingDates = false;
            bookingVisibilityBeforeAuto = '0';
            examSessionId.value = record ? record.id : '0';
            examSessionTitle.textContent = record ? 'Modifica Appello' : 'Nuovo Appello';
            if (record) {
                examSessionFields.aaId.value = record.aaId;
                var courseCode = record.course.trim().toUpperCase();
                var legacyCourseTypes = {
                    'CORSI ONLINE': 'CO',
                    'CORSI DI STUDIO': 'CDS',
                    'MASTER': 'M',
                    'CORSI DI PERFEZIONAMENTO': 'CP',
                    'CORSI DI ALTA FORMAZIONE': 'AF'
                };
                examSessionFields.course.value = legacyCourseTypes[courseCode] || courseCode;
                examSessionFields.courseIds.value = record.courseIds;
                examSessionFields.group.value = record.group;
                examSessionFields.appealType.value = 'Straordinario' === (record.appealType || '').trim()
                    ? 'Straordinario'
                    : 'Ordinario';
                examSessionFields.extraordinaryNote.value = record.extraordinaryNote || '';
                examSessionFields.bookingOpen.value = record.bookingOpen;
                examSessionFields.bookingClose.value = record.bookingClose;
                examSessionFields.examDate.value = record.examDate;
                examSessionFields.pwDeadline.value = record.pwDeadline;
                examSessionFields.examType.value = record.examType;
                examSessionFields.venue.value = record.venue;
            }
            applyClilGroupDefault();
            syncExtraordinaryNoteField();
            if (examSessionBookingVisibility) {
                var savedBookingVisibility = record && '1' === record.bookingDatesTbd ? '1' : '0';
                var hasSavedBookingDates = examSessionFields.bookingOpen.value.trim() && examSessionFields.bookingClose.value.trim();
                bookingVisibilityBeforeAuto = '1' === savedBookingVisibility && hasSavedBookingDates ? '1' : '0';
                examSessionBookingVisibility.value = savedBookingVisibility;
                syncBookingDateVisibility(true);
            }
            syncAdminSelects(examSessionModal);
            syncDatePickerDisplays(examSessionModal);
            if (examTypeLabel) {
                examTypeLabel.hidden = 'cds' !== examSessionFields.course.value.trim().toLowerCase();
            }
            if (examSessionModal.showModal) {
                examSessionModal.showModal();
            } else {
                examSessionModal.setAttribute('open', '');
            }
            examSessionFields.aaId.focus();
        }

        document.querySelectorAll('[data-exam-session-create]').forEach(function (button) {
            button.addEventListener('click', function () {
                openExamSessionModal(null);
            });
        });

        document.addEventListener('click', function (event) {
            var button = event.target.closest ? event.target.closest('[data-exam-session-edit]') : null;
            if (!button) {
                return;
            }
            openExamSessionModal({
                id: button.getAttribute('data-id'),
                aaId: button.getAttribute('data-aa-id'),
                course: button.getAttribute('data-course'),
                courseIds: button.getAttribute('data-course-ids') || '',
                group: button.getAttribute('data-group') || '',
                appealType: button.getAttribute('data-appeal-type') || 'Ordinario',
                extraordinaryNote: button.getAttribute('data-extraordinary-note') || '',
                bookingOpen: button.getAttribute('data-booking-open'),
                bookingClose: button.getAttribute('data-booking-close'),
                examDate: button.getAttribute('data-exam-date'),
                pwDeadline: button.getAttribute('data-pw-deadline') || '',
                examType: button.getAttribute('data-exam-type'),
                bookingDatesTbd: button.getAttribute('data-booking-dates-tbd'),
                venue: button.getAttribute('data-venue'),
            });
        });

        examSessionForm.addEventListener('submit', function (event) {
            event.preventDefault();
            applyClilGroupDefault();
            syncBookingDateVisibility();
            submitAdminModal(examSessionForm, closeExamSessionModal, 'calendari_save_exam_record');
        });

        examSessionFields.course.addEventListener('change', function () {
            var isCds = 'cds' === examSessionFields.course.value.trim().toLowerCase();
            if (examTypeLabel) {
                examTypeLabel.hidden = !isCds;
            }
            if (!isCds) {
                examSessionFields.examType.value = '';
                syncAdminSelect(examSessionFields.examType);
            }
        });
        examSessionFields.bookingOpen.addEventListener('change', syncBookingDateVisibility);
        examSessionFields.bookingClose.addEventListener('change', syncBookingDateVisibility);
        if (examSessionBookingVisibility) {
            examSessionBookingVisibility.addEventListener('change', function () {
                if (examSessionFields.bookingOpen.value.trim() && examSessionFields.bookingClose.value.trim()) {
                    bookingVisibilityBeforeAuto = examSessionBookingVisibility.value;
                }
                syncBookingDateVisibility();
            });
        }

        examSessionFields.pwDeadline.addEventListener('change', applyClilGroupDefault);
        examSessionFields.appealType.addEventListener('change', syncExtraordinaryNoteField);
        examSessionFields.group.addEventListener('input', function () {
            autoAssignedClilGroup = false;
            applyClilGroupDefault();
            syncExtraordinaryNoteField();
        });

        examSessionModal.querySelectorAll('[data-exam-modal-cancel]').forEach(function (button) {
            button.addEventListener('click', closeExamSessionModal);
        });

        examSessionModal.addEventListener('click', function (event) {
            if (event.target === examSessionModal) {
                closeExamSessionModal();
            }
        });
    }
}());

(function () {
    'use strict';

    document.querySelectorAll('[data-column-view]').forEach(function (view) {
        var card = view.closest('.calendari-card');
        var toggle = view.querySelector('[data-column-view-toggle]');
        var panel = view.querySelector('[data-column-view-panel]');
        var options = Array.prototype.slice.call(view.querySelectorAll('[data-column-toggle]'));
        var storageKey = 'calendariHiddenColumns:' + (view.getAttribute('data-storage-key') || 'default');
        var hidden = [];

        if (!card || !toggle || !panel) {
            return;
        }

        try {
            var parsed = JSON.parse(window.localStorage.getItem(storageKey) || '[]');
            hidden = Array.isArray(parsed) ? parsed : [];
        } catch (error) {
            hidden = [];
        }

        function save() {
            try {
                window.localStorage.setItem(storageKey, JSON.stringify(hidden));
            } catch (error) {
                // Storage unavailable: the choice applies to this page only.
            }
        }

        function apply() {
            options.forEach(function (option) {
                var key = option.getAttribute('data-column-toggle');
                var isHidden = hidden.indexOf(key) !== -1;
                option.checked = !isHidden;
                card.classList.toggle('calendari-hide-col-' + key, isHidden);
            });
        }

        function setOpen(open) {
            panel.hidden = !open;
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        }

        options.forEach(function (option) {
            option.addEventListener('change', function (event) {
                var key = option.getAttribute('data-column-toggle');
                var index = hidden.indexOf(key);
                event.stopPropagation();
                if (!option.checked && index === -1) {
                    hidden.push(key);
                } else if (option.checked && index !== -1) {
                    hidden.splice(index, 1);
                }
                save();
                apply();
            });
        });

        var reset = view.querySelector('[data-column-view-reset]');
        if (reset) {
            reset.addEventListener('click', function () {
                hidden = [];
                save();
                apply();
            });
        }

        toggle.addEventListener('click', function () {
            setOpen(panel.hidden);
        });
        document.addEventListener('click', function (event) {
            if (!panel.hidden && !view.contains(event.target)) {
                setOpen(false);
            }
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && !panel.hidden) {
                setOpen(false);
                toggle.focus();
            }
        });

        apply();
    });
}());

(function () {
    'use strict';

    var settings = window.CalendariAdmin || {};

    function openDialog(dialog) {
        var error = dialog.querySelector('[data-log-dialog-error]');
        if (error) {
            error.hidden = true;
            error.textContent = '';
        }
        if (typeof dialog.showModal === 'function') {
            dialog.showModal();
        } else {
            dialog.setAttribute('open', '');
        }
    }

    function closeDialog(dialog) {
        if (typeof dialog.close === 'function') {
            dialog.close();
        } else {
            dialog.removeAttribute('open');
        }
    }

    function post(action, fields, dialog, button) {
        var payload = new URLSearchParams();
        payload.set('action', action);
        payload.set('nonce', settings.filterNonce || '');
        Object.keys(fields).forEach(function (key) { payload.set(key, fields[key]); });
        button.disabled = true;
        fetch(settings.ajaxUrl, {
            method: 'POST',
            credentials: 'same-origin',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
            body: payload.toString(),
        }).then(function (response) {
            return response.json().then(function (data) {
                if (!response.ok || !data.success) {
                    throw new Error(data && data.data && data.data.message ? data.data.message : 'Operazione non riuscita.');
                }
                window.location.reload();
            });
        }).catch(function (error) {
            var box = dialog.querySelector('[data-log-dialog-error]');
            button.disabled = false;
            if (box) {
                box.textContent = error.message;
                box.hidden = false;
            }
        });
    }

    var revertDialog = document.querySelector('[data-log-revert-dialog]');
    var clearDialog = document.querySelector('[data-log-clear-dialog]');
    var pendingId = '';

    document.addEventListener('click', function (event) {
        var target = event.target.closest ? event.target : null;
        if (!target || !settings.ajaxUrl || !settings.filterNonce) {
            return;
        }
        var revertButton = target.closest('[data-log-revert]');
        if (revertButton && !revertButton.disabled && revertDialog) {
            pendingId = revertButton.getAttribute('data-id') || '';
            openDialog(revertDialog);
            return;
        }
        if (target.closest('[data-log-clear-open]') && clearDialog) {
            openDialog(clearDialog);
            return;
        }
        if (target.closest('[data-log-dialog-cancel]')) {
            var dialog = target.closest('dialog');
            if (dialog) {
                closeDialog(dialog);
            }
            return;
        }
        var revertConfirm = target.closest('[data-log-revert-confirm]');
        if (revertConfirm && revertDialog) {
            post('calendari_revert_log', { id: pendingId }, revertDialog, revertConfirm);
            return;
        }
        var clearConfirm = target.closest('[data-log-clear-confirm]');
        if (clearConfirm && clearDialog) {
            var choice = clearDialog.querySelector('input[name="calendari_log_keep"]:checked');
            post('calendari_clear_log', { keep: choice ? choice.value : '' }, clearDialog, clearConfirm);
        }
    });
}());
