window.switchMode = function (mode) {
    const docTypeInput = document.getElementById('docTypeInput');
    if (!docTypeInput) return;

    docTypeInput.value = mode;
    const isSurat = mode === 'surat_peminjaman';

    document.getElementById('btnModeSurat').className = isSurat
        ? 'px-4 py-2 rounded-lg text-xs font-bold bg-[#4F46E5] text-white shadow-sm transition'
        : 'px-4 py-2 rounded-lg text-xs font-bold text-slate-600 hover:text-slate-900 transition';
    document.getElementById('btnModeProposal').className = !isSurat
        ? 'px-4 py-2 rounded-lg text-xs font-bold bg-[#10B981] text-white shadow-sm transition'
        : 'px-4 py-2 rounded-lg text-xs font-bold text-slate-600 hover:text-slate-900 transition';

    document.getElementById('formSuratSection').classList.toggle('hidden', !isSurat);
    document.getElementById('formProposalSection').classList.toggle('hidden', isSurat);
    document.getElementById('previewSuratBox').classList.toggle('hidden', !isSurat);
    document.getElementById('previewProposalBox').classList.toggle('hidden', isSurat);

    setActiveInputs(isSurat);
    const chkBendahara = document.getElementById('chkBendahara');
    if (chkBendahara) chkBendahara.checked = !isSurat;

    if (isSurat) window.syncSuratPreview();
    else window.syncProposalPreview();
};

function setActiveInputs(isSurat) {
    document.getElementById('suratTitle').name = isSurat ? 'title' : '';
    document.getElementById('suratDate').name = isSurat ? 'event_date' : '';
    document.getElementById('suratTime').name = isSurat ? 'event_time' : '';
    document.getElementById('suratLocation').name = isSurat ? 'event_location' : '';
    document.querySelectorAll('.surat-row').forEach(row => {
        row.querySelector('.s-name').name = isSurat ? 'item_name[]' : '';
        row.querySelector('.s-qty').name = isSurat ? 'qty[]' : '';
    });

    document.getElementById('propTitle').name = !isSurat ? 'title' : '';
    document.getElementById('propDate').name = !isSurat ? 'event_date' : '';
    document.getElementById('propTime').name = !isSurat ? 'event_time' : '';
    document.getElementById('propLocation').name = !isSurat ? 'event_location' : '';
    document.querySelectorAll('.prop-row').forEach(row => {
        row.querySelector('.p-cat').name = !isSurat ? 'item_category[]' : '';
        row.querySelector('.p-name').name = !isSurat ? 'item_name[]' : '';
        row.querySelector('.p-qty').name = !isSurat ? 'qty[]' : '';
        row.querySelector('.p-price').name = !isSurat ? 'unit_price[]' : '';
    });
}

window.syncSuratPreview = function () {
    document.getElementById('prevSuratTitle').innerText = document.getElementById('suratTitle').value || 'Permohonan Peminjaman Alat';
    document.getElementById('prevSuratRecipient').innerText = document.getElementById('suratRecipient').value || '-';
    document.getElementById('prevSuratBody').innerText = document.getElementById('suratBody').value;
    document.getElementById('prevSuratDate').innerText = document.getElementById('suratDate').value || '-';
    document.getElementById('prevSuratTime').innerText = document.getElementById('suratTime').value || '-';
    document.getElementById('prevSuratLocation').innerText = document.getElementById('suratLocation').value || '-';

    const tbody = document.getElementById('prevSuratTableBody');
    const rows = document.querySelectorAll('.surat-row');
    let html = '';
    let no = 1;

    rows.forEach(row => {
        const name = row.querySelector('.s-name').value.trim();
        const qty = row.querySelector('.s-qty').value || 1;
        if (name !== '') {
            html += `<tr>
                <td class="border border-slate-400 px-2 py-1 text-center">${no++}</td>
                <td class="border border-slate-400 px-2 py-1 font-medium">${name}</td>
                <td class="border border-slate-400 px-2 py-1 text-center">${qty} unit</td>
            </tr>`;
        }
    });

    if (html === '') {
        html = `<tr><td colspan="3" class="border border-slate-400 px-2 py-1.5 text-center text-slate-400 italic">Ketik nama barang di form kiri untuk melihat daftar di sini...</td></tr>`;
    }
    tbody.innerHTML = html;
};

window.syncProposalPreview = function () {
    document.getElementById('prevPropTitle').innerText = (document.getElementById('propTitle').value || 'PROPOSAL KEGIATAN OSIS').toUpperCase();
    document.getElementById('prevPropYear').innerText = document.getElementById('propYear').value || '2026/2027';
    document.getElementById('prevPropTheme').innerText = document.getElementById('propTheme').value || '"Tema Kegiatan"';
    document.getElementById('prevPropBackground').innerText = document.getElementById('propBackground').value || 'Isi latar belakang akan tampil di sini...';
    document.getElementById('prevPropGoals').innerText = document.getElementById('propGoals').value;
    document.getElementById('prevPropParticipants').innerText = document.getElementById('propParticipants').value;
    document.getElementById('prevPropDate').innerText = document.getElementById('propDate').value;
    document.getElementById('prevPropTime').innerText = document.getElementById('propTime').value;
    document.getElementById('prevPropLocation').innerText = document.getElementById('propLocation').value;
    document.getElementById('prevPropRundown').innerText = document.getElementById('propRundown').value;

    const tbody = document.getElementById('prevPropTableBody');
    const rows = document.querySelectorAll('.prop-row');
    let html = '';
    let grandTotal = 0;

    rows.forEach(row => {
        const cat = row.querySelector('.p-cat').value;
        const name = row.querySelector('.p-name').value.trim();
        const qty = parseInt(row.querySelector('.p-qty').value) || 0;
        const price = parseInt(row.querySelector('.p-price').value) || 0;
        const sub = qty * price;
        grandTotal += sub;

        if (name !== '') {
            html += `<tr>
                <td class="border border-slate-400 px-1.5 py-1">${cat}</td>
                <td class="border border-slate-400 px-1.5 py-1">${name}</td>
                <td class="border border-slate-400 px-1.5 py-1 text-center">${qty}</td>
                <td class="border border-slate-400 px-1.5 py-1 text-right">Rp ${sub.toLocaleString('id-ID')}</td>
            </tr>`;
        }
    });

    if (html === '') {
        html = `<tr><td colspan="4" class="border border-slate-400 px-2 py-1 text-center text-slate-400 italic">Belum ada rincian RAB...</td></tr>`;
    }
    tbody.innerHTML = html;
    document.getElementById('prevPropGrandTotal').innerText = 'Rp ' + grandTotal.toLocaleString('id-ID');
};

window.addSuratRow = function () {
    const container = document.getElementById('surat-items-container');
    const div = document.createElement('div');
    div.className = 'grid grid-cols-12 gap-2 surat-row';
    div.innerHTML = `
        <input type="text" name="item_name[]" oninput="syncSuratPreview()" placeholder="Nama Barang / Ruangan" class="col-span-8 s-name px-3 py-2 rounded-lg border border-slate-300 text-sm">
        <input type="number" name="qty[]" oninput="syncSuratPreview()" value="1" min="1" class="col-span-3 s-qty px-3 py-2 rounded-lg border border-slate-300 text-sm">
        <button type="button" onclick="removeRow(this, 'surat')" class="col-span-1 text-rose-500 font-bold text-sm hover:bg-rose-50 rounded-lg">&times;</button>
    `;
    container.appendChild(div);
};

window.addProposalRow = function () {
    const container = document.getElementById('proposal-items-container');
    const div = document.createElement('div');
    div.className = 'grid grid-cols-12 gap-2 prop-row';
    div.innerHTML = `
        <select name="item_category[]" onchange="syncProposalPreview()" class="col-span-3 p-cat px-2 py-2 rounded-lg border border-slate-300 text-xs">
            <option value="Kesekretariatan">Kesekretariatan</option>
            <option value="Konsumsi">Konsumsi</option>
            <option value="Hadiah & Lomba">Hadiah & Lomba</option>
            <option value="Perlengkapan">Perlengkapan</option>
        </select>
        <input type="text" name="item_name[]" oninput="syncProposalPreview()" placeholder="Uraian Kebutuhan" class="col-span-4 p-name px-2.5 py-2 rounded-lg border border-slate-300 text-xs">
        <input type="number" name="qty[]" oninput="syncProposalPreview()" value="1" min="1" class="col-span-2 p-qty px-2 py-2 rounded-lg border border-slate-300 text-xs">
        <input type="number" name="unit_price[]" oninput="syncProposalPreview()" value="10000" min="0" class="col-span-2 p-price px-2 py-2 rounded-lg border border-slate-300 text-xs">
        <button type="button" onclick="removeRow(this, 'proposal')" class="col-span-1 text-rose-500 font-bold text-sm hover:bg-rose-50 rounded-lg">&times;</button>
    `;
    container.appendChild(div);
};

window.removeRow = function (btn, mode) {
    const selector = mode === 'surat' ? '.surat-row' : '.prop-row';
    if (document.querySelectorAll(selector).length > 1) {
        btn.parentElement.remove();
        if (mode === 'surat') window.syncSuratPreview();
        else window.syncProposalPreview();
    }
};

document.addEventListener('DOMContentLoaded', () => {
    window.switchMode('surat_peminjaman');
});