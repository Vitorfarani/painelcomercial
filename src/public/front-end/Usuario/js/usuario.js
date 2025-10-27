// src/public/front-end/Usuario/js/usuario.js

// ====== Sincroniza filtros com o form de pesquisa ======
document.getElementById('formPesquisar')?.addEventListener('submit', (e) => {
  const termo = (document.getElementById('filtroNomeEmail')?.value || '').trim();
  const perfil = document.getElementById('filtroPerfil')?.value || '';
  const status = document.getElementById('filtroStatus')?.value || '';

  // campo único "Nome ou e-mail" -> mando para ambos os filtros do back
  document.getElementById('nomePesqHidden').value = termo;
  document.getElementById('emailPesqHidden').value = termo;
  document.getElementById('perfilPesqHidden').value = perfil;
  document.getElementById('statusPesqHidden').value = status;
});

// ====== Confirmação + abrir modal de edição ======
document.addEventListener('DOMContentLoaded', () => {
  const modalConfirmacao = new bootstrap.Modal(document.getElementById('modalConfirmacao'));
  const modalAlterar     = new bootstrap.Modal(document.getElementById('modalAlterar'));
  const mensagem         = document.getElementById('confirmacaoMensagem');
  const btnConfirmar     = document.getElementById('btnConfirmarAcao');

  let acaoAtual = null, idAtual = null, nomeAtual = null, emailAtual = null, perfilAtual = null, ativoAtual = null;

  function bindAcoes() {
    document.querySelectorAll('.btn-acao').forEach(btn => {
      // evita múltiplos binds na paginação
      if (btn.dataset.bound === '1') return;
      btn.dataset.bound = '1';

      btn.addEventListener('click', (e) => {
        e.preventDefault();
        acaoAtual   = btn.dataset.acao;
        idAtual     = btn.dataset.id;
        nomeAtual   = btn.dataset.nome || '';
        emailAtual  = btn.dataset.email || '';
        perfilAtual = btn.dataset.perfil || '';
        ativoAtual  = btn.dataset.ativo || 'S';

        if (acaoAtual === 'alterar') {
          mensagem.textContent = 'Deseja realmente alterar este usuário?';
          btnConfirmar.classList.remove('btn-danger');
          btnConfirmar.classList.add('btn-primary');
        } else { // deletar (desativar)
          mensagem.textContent = `Tem certeza que deseja desativar o usuário "${nomeAtual}"?`;
          btnConfirmar.classList.remove('btn-primary');
          btnConfirmar.classList.add('btn-danger');
        }
        modalConfirmacao.show();
      });
    });
  }
  bindAcoes();

  btnConfirmar.addEventListener('click', () => {
    if (acaoAtual === 'alterar') {
      document.getElementById('alterarId').value     = idAtual;
      document.getElementById('alterarNome').value   = nomeAtual;
      document.getElementById('alterarEmail').value  = emailAtual;
      document.getElementById('alterarPerfil').value = perfilAtual;
      document.getElementById('alterarAtivo').value  = (ativoAtual === 'N' ? 'N' : 'S');
      // senha no modal de edição é opcional; não preenche
      modalConfirmacao.hide();
      modalAlterar.show();
    } else {
      document.getElementById('inputDeletarId').value = idAtual;
      document.getElementById('formDeletar').submit();
    }
  });

  // ====== Paginação client-side ======
  let currentPage  = 1;
  let itemsPerPage = parseInt(document.getElementById('items-per-page').value);

  const tbody            = document.querySelector('#usuariosTable tbody');
  const currentPageSpan  = document.getElementById('current-page');
  const totalPagesSpan   = document.getElementById('total-pages');

  // mapa de perfis JS para exibir nome do perfil
  const mapPerfis = {};
  (perfis || []).forEach(p => { mapPerfis[String(p.id)] = p.nome; });

  function escAttr(v) { return String(v ?? '').replace(/"/g, '&quot;'); }

  function renderList() {
    const start = (currentPage - 1) * itemsPerPage;
    const end   = start + itemsPerPage;
    const pageItems = (usuarios || []).slice(start, end);

    tbody.innerHTML = pageItems.map(u => `
      <tr>
        <td class="ps-3">${escAttr(u.nome_usuario)}</td>
        <td>${escAttr(u.email)}</td>
        <td>${escAttr(mapPerfis[String(u.id_perfil)] || ('Perfil #' + u.id_perfil))}</td>
        <td>${u.ativo === 'N' ? 'Inativo' : 'Ativo'}</td>
        <td class="text-end pe-3" style="width:60px;">
          <div class="dropdown">
            <button class="btn btn-sm" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Ações">
              <span class="fs-5 lh-1">&#x2630;</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
              <li>
                <a href="#" class="dropdown-item btn-acao"
                   data-acao="alterar"
                   data-id="${u.id}"
                   data-nome="${escAttr(u.nome_usuario)}"
                   data-email="${escAttr(u.email)}"
                   data-perfil="${escAttr(u.id_perfil)}"
                   data-ativo="${escAttr(u.ativo)}">
                  Alterar
                </a>
              </li>
              <li>
                <a href="#" class="dropdown-item text-danger btn-acao"
                   data-acao="deletar"
                   data-id="${u.id}"
                   data-nome="${escAttr(u.nome_usuario)}">
                  Desativar
                </a>
              </li>
            </ul>
          </div>
        </td>
      </tr>
    `).join('');

    const totalPages = Math.ceil((usuarios || []).length / itemsPerPage);
    totalPagesSpan.textContent  = totalPages || 1;
    currentPageSpan.textContent = currentPage;

    document.getElementById('first-page').classList.toggle('disabled', currentPage === 1);
    document.getElementById('prev-page').classList.toggle('disabled',  currentPage === 1);
    document.getElementById('next-page').classList.toggle('disabled',  currentPage === totalPages || totalPages === 0);
    document.getElementById('last-page').classList.toggle('disabled',  currentPage === totalPages || totalPages === 0);

    // reanexa handlers de ação
    bindAcoes();
  }

  document.getElementById('items-per-page').addEventListener('change', (e) => {
    itemsPerPage = parseInt(e.target.value);
    currentPage  = 1;
    renderList();
  });
  document.getElementById('first-page').addEventListener('click', () => { if (currentPage > 1) { currentPage = 1; renderList(); }});
  document.getElementById('prev-page').addEventListener('click',  () => { if (currentPage > 1) { currentPage--; renderList(); }});
  document.getElementById('next-page').addEventListener('click',  () => {
    const t = Math.ceil((usuarios || []).length / itemsPerPage);
    if (currentPage < t) { currentPage++; renderList(); }
  });
  document.getElementById('last-page').addEventListener('click',  () => {
    currentPage = Math.max(1, Math.ceil((usuarios || []).length / itemsPerPage));
    renderList();
  });

  renderList();

  // ====== Exportar pesquisa (PDF) ======
  document.getElementById('btnExportar')?.addEventListener('click', async () => {
    const area = document.body;
    const canvas = await html2canvas(area, { scale: 2 });
    const imgData = canvas.toDataURL('image/png');
    const { jsPDF } = window.jspdf;
    const pdf = new jsPDF('p', 'mm', 'a4');
    const pageWidth = pdf.internal.pageSize.getWidth();
    const imgHeight = (canvas.height * pageWidth) / canvas.width;
    pdf.addImage(imgData, 'PNG', 0, 0, pageWidth, imgHeight);
    pdf.save('usuarios.pdf');

    // registra auditoria de impressão (não bloqueante)
    try { await fetch('index.php?rota=imprimirUsuario', { method: 'POST' }); } catch {}
  });

  // ====== Imprimir (visual) ======
  document.getElementById('btnImprimir')?.addEventListener('click', async () => {
    window.print();
    try { await fetch('index.php?rota=imprimirUsuario', { method: 'POST' }); } catch {}
  });
});
