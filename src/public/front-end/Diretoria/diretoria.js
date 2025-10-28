// src/public/front-end/Diretoria/diretoria.js
// -------------------------------------------------------------------
// 1) Fluxo de modais (alterar/deletar) – IGUAL ao que já estava
// 2) Paginação no front-end: exatamente 10 itens por página (ou 25/50)
//    usando os elementos do seu HTML (ids: items-per-page, current-page,
//    total-pages, first-page, prev-page, next-page, last-page).
// -------------------------------------------------------------------

document.addEventListener('DOMContentLoaded', function () {
  // ---------------------- MODAIS (ALTERAR / DELETAR) ----------------------
  const modalConfirmacao = new bootstrap.Modal(document.getElementById('modalConfirmacao'));
  const modalAlterar     = new bootstrap.Modal(document.getElementById('modalAlterar'));
  const mensagem         = document.getElementById('confirmacaoMensagem');
  const btnConfirmar     = document.getElementById('btnConfirmarAcao');

  let acaoAtual = null, idAtual = null, siglaAtual = null, descAtual = null;

  document.querySelectorAll('.btn-acao').forEach(btn => {
    btn.addEventListener('click', e => {
      e.preventDefault();
      acaoAtual  = btn.dataset.acao;            // 'alterar' | 'deletar'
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
      document.getElementById('alterarId').value        = idAtual;
      document.getElementById('alterarSigla').value     = siglaAtual;
      document.getElementById('alterarDescricao').value = descAtual;

      modalConfirmacao.hide();
      modalAlterar.show();
    } else {
      document.getElementById('inputDeletarId').value = idAtual;
      document.getElementById('formDeletar').submit();
    }
  });

  // Sucesso/erro via querystring
  const params  = new URLSearchParams(window.location.search);
  const sucesso = params.get('sucesso');
  const erro    = params.get('erro');

  if (sucesso === '1') new bootstrap.Modal(document.getElementById('modalSucesso')).show();
  if (sucesso === '2') new bootstrap.Modal(document.getElementById('modalSucessoAlteracao')).show();
  if (sucesso === '3') new bootstrap.Modal(document.getElementById('modalSucessoDelecao')).show();
  if (erro === 'vinculo') alert('Não é possível excluir esta diretoria: existem contratos vinculados.');

  // --------------------------- PAGINAÇÃO FRONT ----------------------------
  const table = document.getElementById('diretoriasTable');
  const itemsPerPageSelect = document.getElementById('items-per-page');
  const currentPageEl = document.getElementById('current-page');
  const totalPagesEl  = document.getElementById('total-pages');

  // Botões (use o <li id="..."> que já existe no seu HTML)
  const firstLi = document.getElementById('first-page');
  const prevLi  = document.getElementById('prev-page');
  const nextLi  = document.getElementById('next-page');
  const lastLi  = document.getElementById('last-page');

  // Se algum elemento não existir, não tenta paginar
  if (!table || !itemsPerPageSelect || !currentPageEl || !totalPagesEl ||
      !firstLi || !prevLi || !nextLi || !lastLi) {
    return;
  }

  const rows = Array.from(table.querySelectorAll('tbody tr'));
  let itemsPerPage = parseInt(itemsPerPageSelect.value || '10', 10);
  let currentPage  = 1;

  // Esse é o “badge” azul que mostra o número da página no meio dos botões
  // (é o <li class="page-item active"><a class="page-link">1</a></li> do seu HTML)
  function getPageBadgeAnchor() {
    const activeLi = document.querySelector('.pagination .page-item.active a.page-link');
    return activeLi || null;
  }

  function totalPages() {
    return Math.max(1, Math.ceil(rows.length / itemsPerPage));
  }

  function setDisabled(li, disabled) {
    li.classList.toggle('disabled', !!disabled);
  }

  function renderPage() {
    const start = (currentPage - 1) * itemsPerPage;
    const end   = start + itemsPerPage;

    rows.forEach((row, idx) => {
      row.style.display = (idx >= start && idx < end) ? '' : 'none';
    });

    // Atualiza contadores
    const total = totalPages();
    currentPage = Math.min(currentPage, total); // se reduzir itens/página
    currentPageEl.textContent = String(currentPage);
    totalPagesEl.textContent  = String(total);

    // Atualiza o badge de página ativa (o número “1” azul)
    const badge = getPageBadgeAnchor();
    if (badge) badge.textContent = String(currentPage);

    // Habilita/desabilita botões
    setDisabled(firstLi, currentPage === 1);
    setDisabled(prevLi,  currentPage === 1);
    setDisabled(nextLi,  currentPage === total);
    setDisabled(lastLi,  currentPage === total);
  }

  function goToFirst(e) { e && e.preventDefault(); currentPage = 1; renderPage(); }
  function goToPrev(e)  { e && e.preventDefault(); if (currentPage > 1) { currentPage--; renderPage(); } }
  function goToNext(e)  { e && e.preventDefault(); if (currentPage < totalPages()) { currentPage++; renderPage(); } }
  function goToLast(e)  { e && e.preventDefault(); currentPage = totalPages(); renderPage(); }

  // Liga o clique tanto no <li> quanto no <a> interno (garante que capture)
  [firstLi, prevLi, nextLi, lastLi].forEach(li => {
    li.addEventListener('click', (e) => {
      const id = li.id;
      if (id === 'first-page') return goToFirst(e);
      if (id === 'prev-page')  return goToPrev(e);
      if (id === 'next-page')  return goToNext(e);
      if (id === 'last-page')  return goToLast(e);
    });
    const a = li.querySelector('a');
    if (a) {
      a.addEventListener('click', (e) => {
        e.preventDefault();
        li.dispatchEvent(new Event('click', { bubbles: true }));
      });
    }
  });

  // Alterar quantidade de itens por página
  itemsPerPageSelect.addEventListener('change', () => {
    itemsPerPage = parseInt(itemsPerPageSelect.value || '10', 10);
    currentPage  = 1;
    renderPage();
  });

  // Render inicial (garante 10 por página mesmo com 13+ linhas)
  renderPage();
});
