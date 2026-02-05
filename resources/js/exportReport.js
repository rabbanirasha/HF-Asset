import html2pdf from 'html2pdf.js';
import * as XLSX from 'xlsx';

function exportToPDF(targetId = 'report-content') {
    const element = document.getElementById(targetId);
    if (!element) return alert("Report content not found.");

    const options = {
        margin: 0.5,
        filename: 'report.pdf',
        image: { type: 'jpeg', quality: 1 },
        html2canvas: { scale: 2 },
        jsPDF: { unit: 'in', format: 'A4', orientation: 'portrait' },
        pagebreak: { mode: ['avoid-all'], before: '.page-break-before', after: '.page-break-after' }
    };

    html2pdf().from(element).set(options).save();
}

function exportToExcel(targetId = 'report-content') {
    const element = document.getElementById(targetId);
    if (!element) return alert("Report content not found.");

    const table = element.querySelector('#report_body');
    if (!table) return alert("No table found in report content.");

    const wb = XLSX.utils.book_new();
    const ws = XLSX.utils.table_to_sheet(table);
    XLSX.utils.book_append_sheet(wb, ws, 'Report');
    XLSX.writeFile(wb, 'report.xlsx');
}

// Bind to buttons
function bindExportButtons() {
    const pdfBtn = document.getElementById('exportpdf_button');
    const excelBtn = document.getElementById('exportexcel_button');

    if (pdfBtn) pdfBtn.onclick = () => exportToPDF();
    if (excelBtn) excelBtn.onclick = () => exportToExcel();
}

// Initial bind
bindExportButtons();

// Re-bind on Livewire navigate (after component replacement)
document.addEventListener('livewire:navigated', () => {
    bindExportButtons();
});