/**
 * FET Editor — Table Manager
 *
 * Handles table creation, editing, and manipulation.
 */

export function createTableManager(editor) {
  /**
   * Insert a table with the specified dimensions.
   */
  function insert(rows, cols) {
    const range = editor.selection.getRange();
    if (!range) return;

    const table = document.createElement('table');

    // Create header row
    const thead = document.createElement('thead');
    const headerRow = document.createElement('tr');
    for (let c = 0; c < cols; c++) {
      const th = document.createElement('th');
      th.innerHTML = '<br>';
      headerRow.appendChild(th);
    }
    thead.appendChild(headerRow);
    table.appendChild(thead);

    // Create body rows
    const tbody = document.createElement('tbody');
    for (let r = 0; r < rows - 1; r++) {
      const tr = document.createElement('tr');
      for (let c = 0; c < cols; c++) {
        const td = document.createElement('td');
        td.innerHTML = '<br>';
        tr.appendChild(td);
      }
      tbody.appendChild(tr);
    }
    table.appendChild(tbody);

    range.deleteContents();
    range.insertNode(table);

    // Add paragraph after table
    const p = document.createElement('p');
    p.innerHTML = '<br>';
    table.parentNode.insertBefore(p, table.nextSibling);
    editor.selection.placeCursorAtStart(table.querySelector('td, th') || table);

    editor.onChange();
    editor.history.push();
  }

  /**
   * Add a row to the table.
   */
  function addRow(cell) {
    const table = cell.closest('table');
    const tbody = table.querySelector('tbody');
    const currentRow = cell.closest('tr');
    const cols = currentRow.cells.length;

    const newRow = document.createElement('tr');
    for (let c = 0; c < cols; c++) {
      const td = document.createElement('td');
      td.innerHTML = '<br>';
      newRow.appendChild(td);
    }

    if (currentRow.parentNode === table.querySelector('thead')) {
      tbody.insertBefore(newRow, tbody.firstChild);
    } else {
      currentRow.parentNode.insertBefore(newRow, currentRow.nextSibling);
    }

    editor.onChange();
    editor.history.push();
  }

  /**
   * Delete a row from the table.
   */
  function deleteRow(cell) {
    const row = cell.closest('tr');
    const table = cell.closest('table');
    const rows = table.querySelectorAll('tr');

    if (rows.length <= 1) {
      deleteTable(table);
      return;
    }

    row.remove();
    editor.onChange();
    editor.history.push();
  }

  /**
   * Add a column to the table.
   */
  function addColumn(cell) {
    const table = cell.closest('table');
    const cellIndex = cell.cellIndex;

    table.querySelectorAll('tr').forEach(row => {
      const newCell = row.parentNode.tagName === 'THEAD'
        ? document.createElement('th')
        : document.createElement('td');
      newCell.innerHTML = '<br>';

      const refCell = row.cells[cellIndex];
      if (refCell && refCell.nextElementSibling) {
        row.insertBefore(newCell, refCell.nextElementSibling);
      } else {
        row.appendChild(newCell);
      }
    });

    editor.onChange();
    editor.history.push();
  }

  /**
   * Delete a column from the table.
   */
  function deleteColumn(cell) {
    const table = cell.closest('table');
    const cellIndex = cell.cellIndex;

    // Check if this is the only column
    const firstRow = table.querySelector('tr');
    if (firstRow && firstRow.cells.length <= 1) {
      deleteTable(table);
      return;
    }

    table.querySelectorAll('tr').forEach(row => {
      const targetCell = row.cells[cellIndex];
      if (targetCell) targetCell.remove();
    });

    editor.onChange();
    editor.history.push();
  }

  /**
   * Delete the entire table.
   */
  function deleteTable(table) {
    const p = document.createElement('p');
    p.innerHTML = '<br>';
    table.parentNode.replaceChild(p, table);
    editor.selection.placeCursorAtStart(p);
    editor.onChange();
    editor.history.push();
  }

  /**
   * Get the current cell.
   */
  function getCurrentCell() {
    const range = editor.selection.getRange();
    if (!range) return null;
    let node = range.commonAncestorContainer;
    if (node.nodeType === Node.TEXT_NODE) node = node.parentNode;
    return node.closest('td, th');
  }

  /**
   * Check if cursor is inside a table.
   */
  function isInTable() {
    return !!getCurrentCell();
  }

  return {
    insert,
    addRow,
    deleteRow,
    addColumn,
    deleteColumn,
    deleteTable,
    getCurrentCell,
    isInTable
  };
}

export default createTableManager;
