/**
 * Scan2Freight Logistics OS & Shipper Portal
 * Universal Table Manager: Real-time Multi-Word Search, Smart Multi-Filter,
 * Global Header Search Sync, Dynamic Pagination & Showing Status
 */
window.TableManager = (function () {
    'use strict';

    // Global registry of managed table instances
    const activeInstances = [];

    // Helper: Normalize freight mode synonyms
    function matchModeSynonym(attrVal, filterVal) {
        if (!filterVal) return true;
        if (!attrVal) return false;
        
        // Exact or substring match
        if (attrVal.includes(filterVal) || filterVal.includes(attrVal)) return true;

        // Sea / Ocean synonyms
        const isSeaFilter = filterVal === 'sea' || filterVal === 'ocean' || filterVal === 'marine';
        const isSeaAttr = attrVal.includes('sea') || attrVal.includes('ocean') || attrVal.includes('marine');
        if (isSeaFilter && isSeaAttr) return true;

        // Road / Truck synonyms
        const isRoadFilter = filterVal === 'road' || filterVal === 'truck' || filterVal === 'highway';
        const isRoadAttr = attrVal.includes('road') || attrVal.includes('truck');
        if (isRoadFilter && isRoadAttr) return true;

        // Air / Plane synonyms
        const isAirFilter = filterVal === 'air' || filterVal === 'flight' || filterVal === 'plane';
        const isAirAttr = attrVal.includes('air') || attrVal.includes('flight') || attrVal.includes('plane');
        if (isAirFilter && isAirAttr) return true;

        // Rail / Train synonyms
        const isRailFilter = filterVal === 'rail' || filterVal === 'train';
        const isRailAttr = attrVal.includes('rail') || attrVal.includes('train');
        if (isRailFilter && isRailAttr) return true;

        return false;
    }

    // Helper: Normalize status synonyms
    function matchStatusSynonym(attrVal, filterVal) {
        if (!filterVal) return true;
        if (!attrVal) return false;

        // Exact or substring match
        if (attrVal.includes(filterVal) || filterVal.includes(attrVal)) return true;

        // Pending / Awaiting / Under Review synonyms
        const isPendingFilter = filterVal.includes('pending') || filterVal.includes('awaiting') || filterVal.includes('review');
        const isPendingAttr = attrVal.includes('pending') || attrVal.includes('awaiting') || attrVal.includes('review');
        if (isPendingFilter && isPendingAttr) return true;

        // Transit synonyms
        const isTransitFilter = filterVal.includes('transit');
        const isTransitAttr = attrVal.includes('transit');
        if (isTransitFilter && isTransitAttr) return true;

        // Delivered synonyms
        const isDeliveredFilter = filterVal.includes('deliver');
        const isDeliveredAttr = attrVal.includes('deliver');
        if (isDeliveredFilter && isDeliveredAttr) return true;

        // Delayed synonyms
        const isDelayedFilter = filterVal.includes('delay');
        const isDelayedAttr = attrVal.includes('delay') || attrVal.includes('late');
        if (isDelayedFilter && isDelayedAttr) return true;

        return false;
    }

    function init(options) {
        if (!options || !options.table) return null;

        const table = typeof options.table === 'string' ? document.querySelector(options.table) : options.table;
        if (!table) return null;

        if (table.getAttribute('data-table-managed') === 'true') {
            return null;
        }
        table.setAttribute('data-table-managed', 'true');

        const tbody = table.querySelector('tbody');
        if (!tbody) return null;

        const allRows = Array.from(tbody.querySelectorAll('tr:not(.table-empty-row)'));
        if (allRows.length === 0) return null;

        const tableCard = table.closest('.table-card, .admin-card-container, #shipmentListViewCard, .card') || table.parentElement;

        // Resolve search inputs
        let searchInput = null;
        if (options.search) {
            searchInput = typeof options.search === 'string' ? document.querySelector(options.search) : options.search;
        }
        if (!searchInput && tableCard) {
            searchInput = tableCard.querySelector('.search-bar input, .search-input-wrapper input');
        }

        // Normalize filters array
        let filters = options.filters ? [...options.filters] : [];

        // Support direct filter parameters
        if (options.filterStatus) {
            filters.push({ selector: options.filterStatus, attr: 'data-status', isStatus: true, contains: true });
        }
        if (options.filterMode) {
            filters.push({ selector: options.filterMode, attr: 'data-mode', isMode: true, contains: true });
        }
        if (options.filterType) {
            filters.push({ selector: options.filterType, attr: 'data-type', isMode: true, contains: true });
        }
        if (options.filterPriority) {
            filters.push({ selector: options.filterPriority, attr: 'data-priority', contains: true });
        }
        if (options.filterTier) {
            filters.push({ selector: options.filterTier, attr: 'data-tier', contains: true });
        }
        if (options.filterPayment) {
            filters.push({ selector: options.filterPayment, attr: 'data-payment', contains: true });
        }
        if (options.filterFuel) {
            filters.push({ selector: options.filterFuel, attr: 'data-fuel', contains: true });
        }

        // Auto-discover select filters in card if none were passed
        if (filters.length === 0 && tableCard) {
            const discoveredSelects = tableCard.querySelectorAll('select[id^="filter"], select[data-filter-attr]');
            discoveredSelects.forEach(sel => {
                let attrName = sel.getAttribute('data-filter-attr');
                if (!attrName && sel.id) {
                    const cleanId = sel.id.replace(/^filter/, '').toLowerCase();
                    attrName = 'data-' + cleanId;
                }
                if (attrName) {
                    filters.push({
                        selector: '#' + sel.id,
                        attr: attrName,
                        isStatus: attrName.includes('status'),
                        isMode: attrName.includes('mode') || attrName.includes('type'),
                        contains: true
                    });
                }
            });
        }

        const tabs = options.tabs ? document.querySelectorAll(options.tabs.selector) : null;
        const pageSize = options.pageSize || options.perPage || 10;
        const itemLabel = options.itemLabel || 'records';
        const gridCardSelector = options.gridCards || null;
        const countBadgeEl = options.countBadge ? document.querySelector(options.countBadge) : null;

        let currentPage = 1;
        let activeTabValue = '';
        let filteredRows = [...allRows];

        // Locate or create pagination & showing container
        let paginationContainer = options.paginationContainer ? document.querySelector(options.paginationContainer) : null;
        let showingTextEl = options.showingText ? document.querySelector(options.showingText) : null;

        if (!paginationContainer || !showingTextEl) {
            let existingFooter = tableCard.querySelector('.table-manager-footer');
            if (!existingFooter) {
                const oldFooter = tableCard.querySelector('.table-pagination-footer, .border-top.d-flex.justify-content-between');
                if (oldFooter && !oldFooter.classList.contains('table-manager-footer')) {
                    oldFooter.remove();
                }

                existingFooter = document.createElement('div');
                existingFooter.className = 'table-manager-footer p-3 border-top d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 bg-white';
                existingFooter.style.borderColor = '#e2e8f0';
                existingFooter.style.fontSize = '0.85rem';
                existingFooter.innerHTML = `
                    <div class="table-showing-info text-secondary">
                        Showing <strong class="text-dark showing-start">1</strong> to <strong class="text-dark showing-end">10</strong> of <strong class="text-dark showing-total">0</strong> ${itemLabel}
                    </div>
                    <div class="d-flex align-items-center gap-1.5 table-pagination-controls"></div>
                `;
                tableCard.appendChild(existingFooter);
            }
            if (!paginationContainer) {
                paginationContainer = existingFooter.querySelector('.table-pagination-controls');
            }
            if (!showingTextEl) {
                showingTextEl = existingFooter.querySelector('.table-showing-info');
            }
        }

        // Empty state row
        let emptyRow = tbody.querySelector('.table-empty-row');
        if (!emptyRow) {
            const colCount = table.querySelectorAll('thead th').length || 8;
            emptyRow = document.createElement('tr');
            emptyRow.className = 'table-empty-row';
            emptyRow.style.display = 'none';
            emptyRow.innerHTML = `
                <td colspan="${colCount}" class="text-center py-5">
                    <div class="text-muted">
                        <i class="fas fa-search fa-2x mb-2 text-secondary opacity-50"></i>
                        <div class="fw-semibold text-dark fs-6">No matching ${itemLabel} found</div>
                        <div class="small text-secondary mb-3">Try adjusting your search keywords or resetting filters.</div>
                        <button type="button" class="btn btn-sm btn-outline-primary table-reset-btn" style="border-radius: 8px;">
                            <i class="fas fa-rotate-left me-1"></i> Reset Filters & Clear Search
                        </button>
                    </div>
                </td>
            `;
            tbody.appendChild(emptyRow);

            const resetBtn = emptyRow.querySelector('.table-reset-btn');
            if (resetBtn) {
                resetBtn.addEventListener('click', resetAllFilters);
            }
        }

        // Reset all filters and search function
        function resetAllFilters() {
            if (searchInput) searchInput.value = '';
            const globalSearch = document.getElementById('globalAdminSearch');
            if (globalSearch) globalSearch.value = '';

            filters.forEach(f => {
                const el = document.querySelector(f.selector);
                if (el) el.value = '';
            });

            if (tabs && tabs.length > 0) {
                tabs.forEach(t => t.classList.remove(options.tabs.activeClass || 'active'));
                const firstTab = tabs[0];
                if (firstTab) {
                    firstTab.classList.add(options.tabs.activeClass || 'active');
                    activeTabValue = '';
                }
            }

            filter();
        }

        // Master Filtering Function
        function filter() {
            const query = searchInput ? searchInput.value.toLowerCase().trim() : '';
            const queryTokens = query ? query.split(/\s+/).filter(Boolean) : [];

            // Grid cards if present
            const gridCards = gridCardSelector ? Array.from(document.querySelectorAll(gridCardSelector)) : [];

            filteredRows = allRows.filter((row, idx) => {
                // 1. Text Search matching (Multi-token match across all attributes & text)
                if (queryTokens.length > 0) {
                    const rowSearchAttr = row.getAttribute('data-search') || '';
                    const rowText = row.innerText || row.textContent || '';
                    const allAttrs = Array.from(row.attributes).map(a => a.value).join(' ');
                    const combined = (rowSearchAttr + ' ' + rowText + ' ' + allAttrs).toLowerCase();

                    const matchesAllTokens = queryTokens.every(token => combined.includes(token));
                    if (!matchesAllTokens) {
                        if (gridCards[idx]) gridCards[idx].style.setProperty('display', 'none', 'important');
                        return false;
                    }
                }

                // 2. Dropdown Filters matching
                for (const f of filters) {
                    const el = document.querySelector(f.selector);
                    if (!el) continue;
                    const filterVal = el.value.toLowerCase().trim();
                    if (!filterVal || filterVal === 'all') continue;

                    let attrVal = (row.getAttribute(f.attr) || '').toLowerCase().trim();

                    // If row doesn't have the attribute directly, inspect cells or children
                    if (!attrVal) {
                        const childWithAttr = row.querySelector(`[${f.attr}]`);
                        if (childWithAttr) {
                            attrVal = (childWithAttr.getAttribute(f.attr) || '').toLowerCase().trim();
                        }
                    }

                    // Mode synonyms check
                    if (f.isMode || f.attr.includes('mode') || f.attr.includes('type')) {
                        if (!matchModeSynonym(attrVal, filterVal)) {
                            if (gridCards[idx]) gridCards[idx].style.setProperty('display', 'none', 'important');
                            return false;
                        }
                        continue;
                    }

                    // Status synonyms check
                    if (f.isStatus || f.attr.includes('status')) {
                        if (!matchStatusSynonym(attrVal, filterVal)) {
                            if (gridCards[idx]) gridCards[idx].style.setProperty('display', 'none', 'important');
                            return false;
                        }
                        continue;
                    }

                    // Standard matching
                    if (f.contains !== false) {
                        if (!attrVal.includes(filterVal) && !filterVal.includes(attrVal)) {
                            if (gridCards[idx]) gridCards[idx].style.setProperty('display', 'none', 'important');
                            return false;
                        }
                    } else {
                        if (attrVal !== filterVal) {
                            if (gridCards[idx]) gridCards[idx].style.setProperty('display', 'none', 'important');
                            return false;
                        }
                    }
                }

                // 3. Status Tabs matching
                if (activeTabValue && activeTabValue !== 'all') {
                    const tabAttr = options.tabs ? options.tabs.attr : 'data-status';
                    let rowTabVal = (row.getAttribute(tabAttr) || '').toLowerCase().trim();

                    // Check secondary attributes if not found
                    if (!rowTabVal) {
                        if (row.getAttribute('data-type-tier')) {
                            rowTabVal = row.getAttribute('data-type-tier').toLowerCase();
                        } else if (row.getAttribute('data-status')) {
                            rowTabVal = row.getAttribute('data-status').toLowerCase();
                        } else if (row.getAttribute('data-type')) {
                            rowTabVal = row.getAttribute('data-type').toLowerCase();
                        }
                    }

                    // Support multiple comma-separated tokens in tab value (e.g. "delayed,pending")
                    const tabTokens = activeTabValue.split(',').map(s => s.trim().toLowerCase()).filter(Boolean);
                    
                    let tabMatches = false;
                    for (const token of tabTokens) {
                        if (token === 'delayed' && (rowTabVal.includes('delay') || rowTabVal.includes('pending'))) {
                            tabMatches = true;
                            break;
                        }
                        if (rowTabVal.includes(token) || token.includes(rowTabVal)) {
                            tabMatches = true;
                            break;
                        }
                    }

                    if (!tabMatches) {
                        if (gridCards[idx]) gridCards[idx].style.setProperty('display', 'none', 'important');
                        return false;
                    }
                }

                if (gridCards[idx]) gridCards[idx].style.removeProperty('display');
                return true;
            });

            // Update badge count if element provided
            if (countBadgeEl) {
                countBadgeEl.textContent = filteredRows.length;
            }

            currentPage = 1;
            render();
        }

        // Render Page Rows and Controls
        function render() {
            const total = filteredRows.length;
            const totalPages = Math.max(1, Math.ceil(total / pageSize));

            if (currentPage > totalPages) currentPage = totalPages;
            if (currentPage < 1) currentPage = 1;

            const startIndex = (currentPage - 1) * pageSize;
            const endIndex = Math.min(startIndex + pageSize, total);

            // Hide all rows first
            allRows.forEach(row => {
                row.style.setProperty('display', 'none', 'important');
            });

            // Show current page rows
            if (total === 0) {
                emptyRow.style.removeProperty('display');
            } else {
                emptyRow.style.setProperty('display', 'none', 'important');
                for (let i = startIndex; i < endIndex; i++) {
                    filteredRows[i].style.removeProperty('display');
                }
            }

            // Update showing text info
            if (showingTextEl) {
                const startNum = total === 0 ? 0 : startIndex + 1;
                const endNum = endIndex;
                const startSpan = showingTextEl.querySelector('.showing-start');
                const endSpan = showingTextEl.querySelector('.showing-end');
                const totalSpan = showingTextEl.querySelector('.showing-total');

                if (startSpan && endSpan && totalSpan) {
                    startSpan.textContent = startNum;
                    endSpan.textContent = endNum;
                    totalSpan.textContent = total;
                } else {
                    showingTextEl.innerHTML = `Showing <strong class="text-dark">${startNum}</strong> to <strong class="text-dark">${endNum}</strong> of <strong class="text-dark">${total}</strong> ${itemLabel}`;
                }
            }

            // Render Pagination Buttons
            if (paginationContainer) {
                paginationContainer.innerHTML = '';

                // Previous Button
                const prevBtn = document.createElement('button');
                prevBtn.type = 'button';
                prevBtn.className = `btn btn-sm ${currentPage === 1 ? 'btn-outline-secondary disabled' : 'btn-outline-secondary'}`;
                prevBtn.style.fontSize = '0.78rem';
                prevBtn.style.padding = '0.3rem 0.65rem';
                prevBtn.style.borderRadius = '6px';
                prevBtn.innerHTML = '<i class="fas fa-chevron-left me-1"></i> Prev';
                prevBtn.disabled = currentPage === 1;
                prevBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    if (currentPage > 1) {
                        currentPage--;
                        render();
                    }
                });
                paginationContainer.appendChild(prevBtn);

                // Page Number Buttons
                let startPage = 1;
                let endPage = totalPages;
                if (totalPages > 5) {
                    if (currentPage <= 3) {
                        startPage = 1;
                        endPage = 5;
                    } else if (currentPage + 2 >= totalPages) {
                        startPage = totalPages - 4;
                        endPage = totalPages;
                    } else {
                        startPage = currentPage - 2;
                        endPage = currentPage + 2;
                    }
                }

                if (startPage > 1) {
                    paginationContainer.appendChild(createPageBtn(1));
                    if (startPage > 2) {
                        const dots = document.createElement('span');
                        dots.className = 'px-1 text-muted small';
                        dots.textContent = '...';
                        paginationContainer.appendChild(dots);
                    }
                }

                for (let p = startPage; p <= endPage; p++) {
                    paginationContainer.appendChild(createPageBtn(p));
                }

                if (endPage < totalPages) {
                    if (endPage < totalPages - 1) {
                        const dots = document.createElement('span');
                        dots.className = 'px-1 text-muted small';
                        dots.textContent = '...';
                        paginationContainer.appendChild(dots);
                    }
                    paginationContainer.appendChild(createPageBtn(totalPages));
                }

                // Next Button
                const nextBtn = document.createElement('button');
                nextBtn.type = 'button';
                nextBtn.className = `btn btn-sm ${currentPage === totalPages ? 'btn-outline-secondary disabled' : 'btn-outline-secondary'}`;
                nextBtn.style.fontSize = '0.78rem';
                nextBtn.style.padding = '0.3rem 0.65rem';
                nextBtn.style.borderRadius = '6px';
                nextBtn.innerHTML = 'Next <i class="fas fa-chevron-right ms-1"></i>';
                nextBtn.disabled = currentPage === totalPages;
                nextBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    if (currentPage < totalPages) {
                        currentPage++;
                        render();
                    }
                });
                paginationContainer.appendChild(nextBtn);
            }
        }

        function createPageBtn(pageNum) {
            const btn = document.createElement('button');
            btn.type = 'button';
            const isActive = pageNum === currentPage;
            btn.className = `btn btn-sm ${isActive ? 'btn-primary' : 'btn-light border'} px-2.5 py-1`;
            btn.style.fontSize = '0.78rem';
            btn.style.minWidth = '30px';
            btn.style.borderRadius = '6px';
            btn.style.fontWeight = isActive ? '600' : '500';
            btn.textContent = pageNum;
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                if (currentPage !== pageNum) {
                    currentPage = pageNum;
                    render();
                }
            });
            return btn;
        }

        // Attach event listeners to Search Input
        if (searchInput) {
            searchInput.addEventListener('input', () => {
                // Keep global search input synchronized
                const globalSearch = document.getElementById('globalAdminSearch');
                if (globalSearch && globalSearch !== searchInput && document.activeElement === searchInput) {
                    globalSearch.value = searchInput.value;
                }
                filter();
            });
        }

        // Attach event listeners to Dropdown Filters
        filters.forEach(f => {
            const el = document.querySelector(f.selector);
            if (el) {
                el.addEventListener('change', () => {
                    filter();
                });
            }
        });

        // Attach event listeners to Status Tabs
        if (tabs && tabs.length > 0) {
            tabs.forEach(tab => {
                tab.addEventListener('click', () => {
                    tabs.forEach(t => t.classList.remove(options.tabs.activeClass || 'active'));
                    tab.classList.add(options.tabs.activeClass || 'active');
                    activeTabValue = (tab.getAttribute(options.tabs.attr || 'data-tab-status') || tab.getAttribute('data-tab-type') || '').toLowerCase().trim();
                    filter();
                });
            });
        }

        // URL Query Pre-filling
        const urlParams = new URLSearchParams(window.location.search);
        const urlQuery = urlParams.get('search') || urlParams.get('q');
        if (urlQuery && searchInput) {
            searchInput.value = urlQuery;
            const globalSearch = document.getElementById('globalAdminSearch');
            if (globalSearch) globalSearch.value = urlQuery;
        }

        // Register instance for global search sync
        const instanceObj = {
            table: table,
            searchInput: searchInput,
            refresh: filter,
            setPage: (p) => { currentPage = p; render(); },
            getCurrentPage: () => currentPage,
            getTotalRows: () => filteredRows.length
        };
        activeInstances.push(instanceObj);

        // Initial render
        filter();

        return instanceObj;
    }

    // Global Header Search & Keyboard Shortcut Setup
    function setupGlobalSearch() {
        const globalSearch = document.getElementById('globalAdminSearch');
        const kbdShortcut = document.getElementById('searchKbdShortcut');

        // Shortcut: Ctrl+K or Cmd+K
        document.addEventListener('keydown', (e) => {
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
                e.preventDefault();
                const targetInput = globalSearch || document.querySelector('.search-input-wrapper input');
                if (targetInput) {
                    targetInput.focus();
                    targetInput.select();
                }
            }
        });

        if (kbdShortcut && globalSearch) {
            kbdShortcut.addEventListener('click', () => {
                globalSearch.focus();
                globalSearch.select();
            });
        }

        if (globalSearch) {
            globalSearch.addEventListener('input', () => {
                const query = globalSearch.value;
                if (activeInstances.length > 0) {
                    // Update all active table search inputs on current page
                    activeInstances.forEach(inst => {
                        if (inst.searchInput && inst.searchInput !== globalSearch) {
                            inst.searchInput.value = query;
                        }
                        inst.refresh();
                    });
                }
            });

            globalSearch.addEventListener('keydown', (e) => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    const query = globalSearch.value.trim();
                    if (activeInstances.length === 0 && query) {
                        // Redirect to shipments index with search param
                        window.location.href = '/admin/shipments?search=' + encodeURIComponent(query);
                    }
                }
            });
        }
    }

    function autoInit() {
        document.querySelectorAll('table.admin-table').forEach(table => {
            if (table.getAttribute('data-table-managed') === 'true') return;
            const card = table.closest('.table-card, .admin-card-container, .card');
            const searchInput = card ? card.querySelector('.search-bar input, .search-input-wrapper input') : null;
            init({
                table: table,
                search: searchInput,
                pageSize: 10,
                itemLabel: 'records'
            });
        });
    }

    // Auto-initialize remaining tables on page load
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => {
            setupGlobalSearch();
            setTimeout(autoInit, 100);
        });
    } else {
        setupGlobalSearch();
        setTimeout(autoInit, 100);
    }

    return {
        init: init,
        autoInit: autoInit,
        getInstances: () => activeInstances
    };
})();
