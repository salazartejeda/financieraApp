(function () {
  'use strict';

  var lastExportUrl = null;

  function isHidden(element) {
    if (!element) {
      return false;
    }
    if (element.hidden || element.style.display === 'none' || element.style.visibility === 'hidden') {
      return true;
    }
    var computed = window.getComputedStyle ? window.getComputedStyle(element) : null;
    return computed && (computed.display === 'none' || computed.visibility === 'hidden');
  }

  function normalizeText(value) {
    var text = String(value || '').replace(/\s+/g, ' ').trim().toLowerCase();
    return text.normalize ? text.normalize('NFD').replace(/[\u0300-\u036f]/g, '') : text;
  }

  function cleanCell(cell) {
    var clone = cell.cloneNode(true);
    var removable = clone.querySelectorAll('button, a.btn, input, select, textarea, script, style, .btn, .no-export, .no-print, .action_block');
    Array.prototype.forEach.call(removable, function (node) {
      node.parentNode.removeChild(node);
    });
    clone.innerHTML = clone.textContent.replace(/\s+/g, ' ').trim();
    return clone;
  }

  function makeCell(tag, text, className) {
    var cell = document.createElement(tag || 'td');
    cell.textContent = text || '';
    if (className) {
      cell.className = className;
    }
    return cell;
  }

  function escapeHtml(value) {
    return String(value || '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }

  function getActionColumnIndexes(table) {
    var indexes = [];
    var headerRow = table.querySelector('thead tr') || table.querySelector('tr');
    if (!headerRow) {
      return indexes;
    }
    Array.prototype.forEach.call(headerRow.children, function (cell, index) {
      var text = normalizeText(cell.textContent);
      if (cell.classList.contains('action_block') || /^(accion|action|opciones|operaciones|pagar|pagar cuota)$/.test(text)) {
        indexes.push(index);
      }
    });
    return indexes;
  }

  function getExportColumnIndexes(table) {
    var indexes = [];
    var headerRow = table.querySelector('thead tr') || table.querySelector('tr');
    var actionIndexes = getActionColumnIndexes(table);
    if (!headerRow) {
      return indexes;
    }

    Array.prototype.forEach.call(headerRow.children, function (cell, index) {
      if (actionIndexes.indexOf(index) !== -1 || isHidden(cell) || cell.classList.contains('no-export') || cell.classList.contains('no-print')) {
        return;
      }
      indexes.push(index);
    });

    return indexes;
  }

  function appendCellsFromRow(newRow, row, columnIndexes) {
    columnIndexes.forEach(function (index) {
      var cell = row.children[index];
      if (!cell || isHidden(cell) || cell.classList.contains('action_block') || cell.classList.contains('no-export') || cell.classList.contains('no-print')) {
        return;
      }
      newRow.appendChild(cleanCell(cell));
    });
  }

  function appendHeader(table, sourceTable, columnIndexes) {
    var headerRow = sourceTable.querySelector('thead tr') || sourceTable.querySelector('tr');
    if (!headerRow) {
      return;
    }
    var newHeader = document.createElement('tr');
    newHeader.className = 'neo-export-header';
    columnIndexes.forEach(function (index) {
      var cell = headerRow.children[index];
      if (!cell || isHidden(cell) || cell.classList.contains('no-export') || cell.classList.contains('no-print')) {
        return;
      }
      newHeader.appendChild(makeCell('td', cell.textContent.replace(/\s+/g, ' ').trim(), 'neo-export-th'));
    });
    if (newHeader.children.length > 0) {
      table.appendChild(newHeader);
    }
  }

  function parseNumber(text) {
    var value = String(text || '').replace(/[^\d,.\-]/g, '');
    if (!value || value === '-' || value === '.' || value === ',') {
      return null;
    }

    if (value.indexOf(',') !== -1 && value.indexOf('.') !== -1) {
      value = value.replace(/,/g, '');
    } else if (value.indexOf(',') !== -1 && value.indexOf('.') === -1) {
      value = value.replace(',', '.');
    }

    var number = parseFloat(value);
    return isNaN(number) ? null : number;
  }

  function formatNumber(number) {
    return number.toLocaleString('es-NI', {
      minimumFractionDigits: 2,
      maximumFractionDigits: 2
    });
  }

  function shouldTotal(header) {
    var text = normalizeText(header);
    if (!text || /^(no\.?|numero|id|ciclo|identificacion|telefono|plazo|plazo dias|dias|dia pago|interes|frecuencia|sexo|estado|fecha|f\.)/.test(text)) {
      return false;
    }
    if (/(promotor|gestor|u\. desemb|usuario|recuperacion|mov\. cuota|detalle cuota|dia pago)/.test(text)) {
      return false;
    }
    if (/(monto|saldo|principal|pagado|pendiente|actual)/.test(text)) {
      return true;
    }
    return /cuota/.test(text) && /(\(|c\$|l\.|moneda|valor|importe|total)/.test(text);
  }

  function appendTotals(table) {
    var rows = Array.prototype.slice.call(table.querySelectorAll('tr'));
    if (rows.length < 2) {
      return;
    }

    var headerCells = Array.prototype.slice.call(rows[0].children);
    var totals = headerCells.map(function () { return 0; });
    var hasTotal = headerCells.map(function () { return false; });

    rows.slice(1).forEach(function (row) {
      Array.prototype.forEach.call(row.children, function (cell, index) {
        var header = headerCells[index] ? headerCells[index].textContent : '';
        if (!shouldTotal(header)) {
          return;
        }
        var number = parseNumber(cell.textContent);
        if (number === null) {
          return;
        }
        totals[index] += number;
        hasTotal[index] = true;
      });
    });

    if (hasTotal.indexOf(true) === -1) {
      return;
    }

    var totalRow = document.createElement('tr');
    totalRow.className = 'neo-export-total';
    headerCells.forEach(function (cell, index) {
      if (index === 0) {
        totalRow.appendChild(makeCell('td', 'Totales', 'neo-export-total-label'));
      } else if (hasTotal[index]) {
        totalRow.appendChild(makeCell('td', formatNumber(totals[index]), 'neo-export-total-value'));
      } else {
        totalRow.appendChild(makeCell('td', '', 'neo-export-total-empty'));
      }
    });
    table.appendChild(totalRow);
  }

  function buildDataTablesExport(sourceTable) {
    if (!window.jQuery || !jQuery.fn || !jQuery.fn.dataTable || !jQuery.fn.dataTable.isDataTable(sourceTable)) {
      return null;
    }

    var dt = jQuery(sourceTable).DataTable();
    var table = document.createElement('table');
    var columnIndexes = getExportColumnIndexes(sourceTable);
    var tbody = document.createElement('tbody');

    appendHeader(table, sourceTable, columnIndexes);

    dt.rows({ search: 'applied', order: 'applied' }).every(function () {
      var rowData = this.data();
      var newRow = document.createElement('tr');

      if (Array.isArray(rowData)) {
        columnIndexes.forEach(function (index) {
          if (typeof rowData[index] === 'undefined') {
            return;
          }
          var cell = document.createElement('td');
          cell.innerHTML = rowData[index];
          newRow.appendChild(cleanCell(cell));
        });
      } else {
        var row = this.node();
        if (!row || row.classList.contains('no-export') || row.classList.contains('no-print')) {
          return;
        }
        appendCellsFromRow(newRow, row, columnIndexes);
      }

      if (newRow.children.length > 0) {
        tbody.appendChild(newRow);
      }
    });

    table.appendChild(tbody);
    appendTotals(table);
    return table;
  }

  function buildExportTable(sourceTable) {
    var dataTablesExport = buildDataTablesExport(sourceTable);
    if (dataTablesExport) {
      return dataTablesExport;
    }

    var table = document.createElement('table');
    var columnIndexes = getExportColumnIndexes(sourceTable);
    var rows = sourceTable.querySelectorAll('tr');

    Array.prototype.forEach.call(rows, function (row) {
      if (isHidden(row) || row.classList.contains('no-export') || row.classList.contains('no-print')) {
        return;
      }

      var newRow = document.createElement('tr');
      appendCellsFromRow(newRow, row, columnIndexes);

      if (newRow.children.length > 0) {
        table.appendChild(newRow);
      }
    });

    appendTotals(table);
    return table;
  }

  function findTable(trigger) {
    if (trigger) {
      var box = trigger.closest ? trigger.closest('.box, .content, body') : null;
      if (box) {
        var preferredTable = box.querySelector('#carteraTable:not([hidden]), #example:not([hidden]), #example2:not([hidden])');
        if (preferredTable) {
          return preferredTable;
        }

        var tables = box.querySelectorAll('table:not([hidden])');
        for (var i = 0; i < tables.length; i += 1) {
          if (tables[i].querySelector('tbody tr')) {
            return tables[i];
          }
        }
      }
    }
    return document.querySelector('#carteraTable:not([hidden]), #example2:not([hidden]), #example:not([hidden]), table:not([hidden])');
  }

  function makeFilename(name) {
    var base = normalizeText(name || document.title || 'exportacion');
    return base
      .replace(/\|.*$/, '')
      .replace(/[^\w\d\-]+/g, '_')
      .replace(/^_+|_+$/g, '')
      .toLowerCase() || 'exportacion';
  }

  function makeReportTitle(name) {
    var base = name || document.title || 'Exportacion';
    return String(base)
      .replace(/\|.*$/, '')
      .replace(/_/g, ' ')
      .replace(/\s+/g, ' ')
      .trim()
      .toUpperCase() || 'EXPORTACION';
  }

  window.exportTableToExcel = function (tableOrSelector, filename) {
    var sourceTable = typeof tableOrSelector === 'string' ? document.querySelector(tableOrSelector) : tableOrSelector;
    if (!sourceTable) {
      return null;
    }

    var exportTable = buildExportTable(sourceTable);
    var reportTitle = makeReportTitle(filename);
    var generatedAt = new Date().toLocaleString('es-NI');
    var colCount = exportTable.querySelector('tr') ? exportTable.querySelector('tr').children.length : 1;
    var styles = '<style>' +
      'body{font-family:Arial,sans-serif;color:#111827;}' +
      'table{border-collapse:collapse;font-family:Arial,sans-serif;font-size:11px;}' +
      'td{border:1px solid #cbd5e1;padding:6px 8px;vertical-align:top;mso-number-format:"\\@";}' +
      '.neo-export-title td{background:#0f172a;color:#fff;font-size:16px;font-weight:700;border-color:#0f172a;padding:10px;}' +
      '.neo-export-meta td{background:#ecfdf5;color:#0f766e;font-weight:700;border-color:#99f6e4;}' +
      '.neo-export-th{background:#0f766e;color:#fff;font-weight:700;text-align:center;border-color:#0f766e;}' +
      '.neo-export-total td,.neo-export-total-label,.neo-export-total-value,.neo-export-total-empty{background:#fef3c7!important;color:#78350f!important;font-weight:700;border-color:#f59e0b;}' +
      'tr:nth-child(even) td{background:#f8fafc;}' +
      '.neo-export-header td{background:#0f766e!important;color:#fff!important;font-weight:700!important;}' +
      '</style>';
    var titleRows = '<table><tr class="neo-export-title"><td colspan="' + colCount + '">' + escapeHtml(reportTitle) + '</td></tr>' +
      '<tr class="neo-export-meta"><td colspan="' + colCount + '">Generado: ' + generatedAt + '</td></tr></table><br>';
    var html = '\ufeff<html><head><meta charset="utf-8">' + styles + '</head><body>' + titleRows + exportTable.outerHTML + '</body></html>';
    var blob = new Blob([html], { type: 'application/vnd.ms-excel;charset=utf-8;' });

    if (lastExportUrl) {
      URL.revokeObjectURL(lastExportUrl);
    }
    lastExportUrl = URL.createObjectURL(blob);

    return {
      url: lastExportUrl,
      filename: makeFilename(filename) + '.xls'
    };
  };

  function downloadFromElement(elem, tableSelector, filename) {
    var table = tableSelector ? document.querySelector(tableSelector) : findTable(elem);
    var exportData = window.exportTableToExcel(table, filename);
    if (!exportData) {
      return false;
    }
    if (elem) {
      elem.setAttribute('href', exportData.url);
      elem.setAttribute('download', exportData.filename);
      elem.setAttribute('data-neo-exported-at', String(Date.now()));
    }

    var link = document.createElement('a');
    link.href = exportData.url;
    link.download = exportData.filename;
    link.style.display = 'none';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    return false;
  }

  // Define exportF as non-writable so inline scripts in views can't overwrite it
  // with the old escape(html) version
  try {
    Object.defineProperty(window, 'exportF', {
      value: function (elem, tableSelector, filename) {
        return downloadFromElement(elem, tableSelector, filename);
      },
      writable: false,
      configurable: true
    });
  } catch (e) {
    window.exportF = function (elem, tableSelector, filename) {
      return downloadFromElement(elem, tableSelector, filename);
    };
  }

  // Fallback: re-apply after all inline scripts have loaded
  document.addEventListener('DOMContentLoaded', function () {
    try {
      Object.defineProperty(window, 'exportF', {
        value: function (elem, tableSelector, filename) {
          return downloadFromElement(elem, tableSelector, filename);
        },
        writable: false,
        configurable: false
      });
    } catch (e) {
      window.exportF = function (elem, tableSelector, filename) {
        return downloadFromElement(elem, tableSelector, filename);
      };
    }
  });

  document.addEventListener('click', function (event) {
    var target = event.target.closest ? event.target.closest('a[onclick*="exportF"], #downloadLink') : null;
    if (!target) {
      return;
    }
    var lastRun = parseInt(target.getAttribute('data-neo-exported-at') || '0', 10);
    if (Date.now() - lastRun < 800) {
      event.preventDefault();
      return;
    }
    event.preventDefault();
    downloadFromElement(target);
  });
})();
