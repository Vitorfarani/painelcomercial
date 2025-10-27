// Confirmação + abrir modal de edição (código original, apenas movido)
document.addEventListener('DOMContentLoaded', function () {
  const modalConfirmacao = new bootstrap.Modal(document.getElementById('modalConfirmacao'));
  const modalAlterar = new bootstrap.Modal(document.getElementById('modalAlterar'));
  const mensagem = document.getElementById('confirmacaoMensagem');
  const btnConfirmar = document.getElementById('btnConfirmarAcao');

  let acaoAtual = null, idAtual = null, siglaAtual = null, descAtual = null;

  document.querySelectorAll('.btn-acao').forEach(btn => {
    btn.addEventListener('click', e => {
      e.preventDefault();
      acaoAtual  = btn.dataset.acao;
      idAtual    = btn.dataset.id;
      siglaAtual = btn.dataset.sigla || '';
      descAtual  = btn.dataset.descricao || '';

      mensagem.textContent = (acaoAtual === 'alterar')
        ? 'Deseja realmente alterar esta diretoria?'
        : 'Tem certeza que deseja deletar esta diretoria? Esta ação não pode ser desfeita.';
      modalConfirmacao.show();
    });
  });

  btnConfirmar.addEventListener('click', function () {
    if (acaoAtual === 'alterar') {
      document.getElementById('alterarId').value = idAtual;
      document.getElementById('alterarSigla').value = siglaAtual;
      document.getElementById('alterarDescricao').value = descAtual;
      modalConfirmacao.hide();
      modalAlterar.show();
    } else {
      document.getElementById('inputDeletarId').value = idAtual;
      document.getElementById('formDeletar').submit();
    }
  });
});

// Paginação client-side (código original, apenas movido)
let currentPage = 1;
let itemsPerPage = parseInt(document.getElementById('items-per-page').value);
const tbody = document.querySelector('#diretoriasTable tbody');
const currentPageSpan = document.getElementById('current-page');
const totalPagesSpan = document.getElementById('total-pages');

function renderList() {
  const start = (currentPage - 1) * itemsPerPage;
  const end   = start + itemsPerPage;
  const pageItems = diretorias.slice(start, end);

  tbody.innerHTML = pageItems.map(item => `
    <tr>
      <td style="width:160px">${item.sigla ?? ''}</td>
      <td>${item.nome_diretoria}</td>
      <td class="text-end" style="width:90px">
        <div class="dropdown">
          <button class="btn btn-sm" type="button" data-bs-toggle="dropdown" aria-expanded="false">
            <span class="fs-5 lh-1">&#x2630;</span>
          </button>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a href="#" class="dropdown-item btn-acao" data-acao="alterar" data-id="${item.id}"
                   data-sigla="${item.sigla ?? ''}" data-descricao="${item.nome_diretoria}">Alterar</a></li>
            <li><a href="#" class="dropdown-item text-danger btn-acao" data-acao="deletar" data-id="${item.id}">Deletar</a></li>
          </ul>
        </div>
      </td>
    </tr>
  `).join('');

  const totalPages = Math.ceil(diretorias.length / itemsPerPage);
  totalPagesSpan.textContent = totalPages;
  currentPageSpan.textContent = currentPage;

  document.getElementById('first-page').classList.toggle('disabled', currentPage === 1);
  document.getElementById('prev-page').classList.toggle('disabled', currentPage === 1);
  document.getElementById('next-page').classList.toggle('disabled', currentPage === totalPages);
  document.getElementById('last-page').classList.toggle('disabled', currentPage === totalPages);
}

document.getElementById('items-per-page').addEventListener('change', (e) => {
  itemsPerPage = parseInt(e.target.value);
  currentPage = 1;
  renderList();
});

document.getElementById('first-page').addEventListener('click', () => { if (currentPage > 1) { currentPage = 1; renderList(); }});
document.getElementById('prev-page').addEventListener('click', () => { if (currentPage > 1) { currentPage--; renderList(); }});
document.getElementById('next-page').addEventListener('click', () => { if (currentPage < Math.ceil(diretorias.length / itemsPerPage)) { currentPage++; renderList(); }});
document.getElementById('last-page').addEventListener('click', () => { currentPage = Math.ceil(diretorias.length / itemsPerPage); renderList(); });

renderList();

// Exportar pesquisa (código original, apenas movido)
document.getElementById('btnExportar').addEventListener('click', async () => {
  const area = document.body;
  const canvas = await html2canvas(area, { scale: 2 });
  const imgData = canvas.toDataURL('image/png');
  const { jsPDF } = window.jspdf;
  const pdf = new jsPDF('p', 'mm', 'a4');
  const pageWidth = pdf.internal.pageSize.getWidth();
  const imgHeight = (canvas.height * pageWidth) / canvas.width;
  pdf.addImage(imgData, 'PNG', 0, 0, pageWidth, imgHeight);
  pdf.save('diretorias.pdf');
});
