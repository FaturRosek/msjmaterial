function fallbackCopyTextToClipboard(text) {
    const textarea = document.createElement('textarea');
    textarea.value = text;
    textarea.style.position = 'fixed';
    textarea.style.top = '0';
    textarea.style.left = '0';
    textarea.style.opacity = '0';
    document.body.appendChild(textarea);
    textarea.focus();
    textarea.select();
    try {
        document.execCommand('copy');
        console.log('✅ Fallback copy executed');
    } catch (err) {
        console.error('❌ Fallback copy failed', err);
    }
    document.body.removeChild(textarea);
}

function initExcelTableNavigation() {
    let isCopyMode = false;
    let copySourceInput = null;
    let copySourceValue = null;
    let dragSelectEnabled = false;
    let selectedInputs = new Set();
    let isSelecting = false;
    let startCell = null;

    // Global listener untuk shortcut (Ctrl+Y dan Escape)
    document.addEventListener('keydown', e => {
        const isMac = navigator.platform.toUpperCase().includes('MAC');
        const isCtrl = (isMac && e.metaKey) || (!isMac && e.ctrlKey);

        if (isCtrl && e.key.toLowerCase() === 'y') {
            dragSelectEnabled = true;
            isCopyMode = false;
            copySourceInput = null;
            selectedInputs.clear();
            document.querySelectorAll('.excel-table input').forEach(input => {
                input.classList.remove('selected-cell', 'copy-source', 'copy-target');
                input.classList.add('drag-mode');
            });
            console.log('🟢 Drag mode aktif');
            e.preventDefault();
        }

        if (e.key === 'Escape') {
            dragSelectEnabled = false;
            isCopyMode = false;
            isSelecting = false;
            copySourceInput = null;
            copySourceValue = null;
            selectedInputs.clear();
            document.querySelectorAll('.excel-table input').forEach(input => {
                input.classList.remove('selected-cell', 'copy-source', 'copy-target', 'drag-mode');
            });
            console.log('⚪ Semua mode dinonaktifkan');
            e.preventDefault();
        }

        // Copy ke clipboard (Ctrl+C)
        if (isCtrl && e.key.toLowerCase() === 'c') {
            if (selectedInputs.size === 0) return;
            const sorted = Array.from(selectedInputs).sort((a, b) => {
                const ar = a.getBoundingClientRect();
                const br = b.getBoundingClientRect();
                return ar.top - br.top || ar.left - br.left;
            });

            const rows = [];
            let currentTop = null;
            let currentRow = [];
            for (const input of sorted) {
                const top = input.getBoundingClientRect().top;
                if (currentTop === null) currentTop = top;
                if (Math.abs(top - currentTop) > 2) {
                    rows.push(currentRow);
                    currentRow = [];
                    currentTop = top;
                }
                currentRow.push(input.value);
            }
            if (currentRow.length > 0) rows.push(currentRow);

            const text = rows.map(r => r.join('\t')).join('\n');
            if (navigator.clipboard?.writeText) {
                navigator.clipboard.writeText(text).then(() => {
                    console.log('✅ Copied to clipboard');
                }).catch(() => {
                    fallbackCopyTextToClipboard(text);
                });
            } else {
                fallbackCopyTextToClipboard(text);
            }
            e.preventDefault();
        }
    });

    document.querySelectorAll('.excel-table').forEach(table => {
        const inputs = Array.from(table.querySelectorAll('input'));

        inputs.forEach(input => {
            // Navigasi
            input.addEventListener('keydown', e => {
                const current = e.target;
                const td = current.closest('td');
                const tr = current.closest('tr');
                if (!td || !tr) return;

                const tdIndex = Array.from(tr.children).indexOf(td);
                const trIndex = Array.from(tr.parentElement.children).indexOf(tr);
                const allRows = Array.from(table.querySelectorAll('tbody tr'));

                let nextInput;
                if (e.key === 'ArrowRight') {
                    nextInput = tr.children[tdIndex + 1]?.querySelector('input');
                } else if (e.key === 'ArrowLeft') {
                    nextInput = tr.children[tdIndex - 1]?.querySelector('input');
                } else if (e.key === 'ArrowDown' || e.key === 'Enter') {
                    nextInput = allRows[trIndex + 1]?.children[tdIndex]?.querySelector('input');
                } else if (e.key === 'ArrowUp') {
                    nextInput = allRows[trIndex - 1]?.children[tdIndex]?.querySelector('input');
                }

                if (nextInput) {
                    e.preventDefault();
                    nextInput.focus();
                    nextInput.select();
                }
            });

            // Paste dari Excel
            input.addEventListener('paste', function (e) {
                const paste = (e.clipboardData || window.clipboardData).getData('text');
                const rows = paste.trim().split('\n').map(r => r.split('\t'));
                if (rows.length === 0) return;

                const td = input.closest('td');
                const tr = input.closest('tr');
                const tdIndex = Array.from(tr.children).indexOf(td);
                const trIndex = Array.from(tr.parentElement.children).indexOf(tr);
                const allRows = Array.from(table.querySelectorAll('tbody tr'));

                rows.forEach((row, rOffset) => {
                    const targetRow = allRows[trIndex + rOffset];
                    if (!targetRow) return;
                    row.forEach((val, cOffset) => {
                        const cell = targetRow.children[tdIndex + cOffset];
                        const targetInput = cell?.querySelector('input');
                        if (targetInput) {
                            targetInput.value = val.trim();
                            targetInput.dispatchEvent(new Event('input', { bubbles: true }));
                        }
                    });
                });
                e.preventDefault();
            });

            // Klik untuk copy antar input SAP style
            input.addEventListener('click', function () {
                if (isCopyMode) {
                    if (!copySourceInput) {
                        copySourceInput = input;
                        copySourceValue = input.value;
                        inputs.forEach(i => i.classList.remove('copy-source', 'copy-target'));
                        input.classList.add('copy-source');
                    } else if (input !== copySourceInput) {
                        input.value = copySourceValue;
                        input.dispatchEvent(new Event('input', { bubbles: true }));
                        input.classList.add('copy-target');
                    }
                }
            });
        });
    });

    // Mouse Drag Select
    document.addEventListener('mousedown', e => {
        if (dragSelectEnabled && e.target.matches('.excel-table input')) {
            const td = e.target.closest('td');
            const tr = e.target.closest('tr');
            if (!td || !tr) return;
            startCell = { tr, td };
            isSelecting = true;
            selectedInputs.clear();
            document.querySelectorAll('.excel-table input').forEach(i => i.classList.remove('selected-cell'));
            e.preventDefault();
        }
    });

    document.addEventListener('mousemove', e => {
        if (dragSelectEnabled && isSelecting && e.target.matches('.excel-table input')) {
            const td = e.target.closest('td');
            const tr = e.target.closest('tr');
            if (!td || !tr || !startCell) return;

            const rowEls = Array.from(startCell.tr.parentElement.children);
            const colEls = Array.from(startCell.tr.children);

            const rowStart = rowEls.indexOf(startCell.tr);
            const rowEnd = rowEls.indexOf(tr);
            const colStart = Array.from(startCell.tr.children).indexOf(startCell.td);
            const colEnd = Array.from(tr.children).indexOf(td);

            const rowMin = Math.min(rowStart, rowEnd);
            const rowMax = Math.max(rowStart, rowEnd);
            const colMin = Math.min(colStart, colEnd);
            const colMax = Math.max(colStart, colEnd);

            selectedInputs.clear();
            document.querySelectorAll('.excel-table input').forEach(i => i.classList.remove('selected-cell'));

            for (let r = rowMin; r <= rowMax; r++) {
                const row = rowEls[r];
                for (let c = colMin; c <= colMax; c++) {
                    const cell = row.children[c];
                    const input = cell?.querySelector('input');
                    if (input) {
                        selectedInputs.add(input);
                        input.classList.add('selected-cell');
                    }
                }
            }
        }
    });

    document.addEventListener('mouseup', () => {
        isSelecting = false;
        startCell = null;
    });
}
