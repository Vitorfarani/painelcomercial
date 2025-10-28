// src/public/front-end/Orgao/orgao.js
// Responsável por:
// - Fluxo dos botões de ação (alterar/deletar) e modais,
// - Preencher formulário de alteração,
// - Submeter exclusão lógica,
// - Exibir modais de sucesso/erro com base na querystring.

document.addEventListener('DOMContentLoaded', function () {
  // Referências aos modais
  const modalConfirmacao = new bootstrap.Modal(document.getElementById('modalConfirmacao'));
  const modalAlterar     = new bootstrap.Modal(document.getElementById('modalAlterar'));
  const mensagem         = document.getElementById('confirmacaoMensagem');
  const btnConfirmar     = document.getElementById('btnConfirmarAcao');

  // Estado atual da ação (usado quando usuário confirma no modal)
  let acaoAtual = null, idAtual = null, siglaAtual = null, descAtual = null;

  // Todos os botões de ação da tabela (Alterar / Deletar)
  document.querySelectorAll('.btn-acao').forEach(btn => {
    btn.addEventListener('click', e => {
      e.preventDefault();
      acaoAtual  = btn.dataset.acao;       // 'alterar' ou 'deletar'
      idAtual    = btn.dataset.id;         // id_orgao
      siglaAtual = btn.dataset.sigla || '';      // sigla atual (para preencher modal de edição)
      descAtual  = btn.dataset.descricao || '';  // descrição atual

      // Mensagem de confirmação contextual
      mensagem.textContent = (acaoAtual === 'alterar')
        ? 'Deseja realmente alterar este órgão?'
        : 'Tem certeza que deseja deletar este órgão? Esta ação não pode ser desfeita.';

      modalConfirmacao.show();
    });
  });

  // Clique no "Sim" do modal de confirmação
  btnConfirmar.addEventListener('click', function () {
    if (acaoAtual === 'alterar') {
      // Preenche campos do modal de edição e abre o modal
      document.getElementById('alterarId').value         = idAtual;
      document.getElementById('alterarSigla').value      = siglaAtual;
      document.getElementById('alterarDescricao').value  = descAtual;

      modalConfirmacao.hide();
      modalAlterar.show();
    } else {
      // Exclusão lógica: envia o ID no form "invisível"
      document.getElementById('inputDeletarId').value = idAtual;
      document.getElementById('formDeletar').submit();
    }
  });

  // Mostra modais de sucesso/erro a partir da querystring (?sucesso=1/2/3 ou ?erro=vinculo)
  const params  = new URLSearchParams(window.location.search);
  const sucesso = params.get('sucesso');
  const erro    = params.get('erro');

  if (sucesso === '1') new bootstrap.Modal(document.getElementById('modalSucesso')).show();           // inclusão
  if (sucesso === '2') new bootstrap.Modal(document.getElementById('modalSucessoAlteracao')).show();  // alteração
  if (sucesso === '3') new bootstrap.Modal(document.getElementById('modalSucessoDelecao')).show();    // exclusão

  if (erro === 'vinculo') {
    alert('Não é possível excluir este órgão: existem contratos vinculados.');
  }
});
