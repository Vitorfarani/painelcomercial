// src/public/front-end/MotivoCancelamento/motivo.js
// Responsável por:
// - Controlar botões de ação (alterar/deletar) e modais,
// - Preencher formulário de alteração,
// - Submeter exclusão lógica,
// - Exibir modais de sucesso/erro baseados na querystring.

document.addEventListener('DOMContentLoaded', function () {
  // Referências aos modais
  const modalConfirmacao = new bootstrap.Modal(document.getElementById('modalConfirmacao'));
  const modalAlterar     = new bootstrap.Modal(document.getElementById('modalAlterar'));
  const mensagem         = document.getElementById('confirmacaoMensagem');
  const btnConfirmar     = document.getElementById('btnConfirmarAcao');

  // Estado atual da ação (para saber o que fazer ao confirmar)
  let acaoAtual = null, idAtual = null, motivoAtual = null;

  // Todos os botões de ação da tabela (Alterar / Deletar)
  document.querySelectorAll('.btn-acao').forEach(btn => {
    btn.addEventListener('click', e => {
      e.preventDefault();

      acaoAtual   = btn.dataset.acao;   // 'alterar' ou 'deletar'
      idAtual     = btn.dataset.id;     // id_motivo_cancelamento
      motivoAtual = btn.dataset.motivo || ''; // motivo atual (para preencher modal de edição)

      // Mensagem de confirmação contextual
      mensagem.textContent = (acaoAtual === 'alterar')
        ? 'Deseja realmente alterar este motivo de cancelamento?'
        : 'Tem certeza que deseja excluir este motivo? Esta ação não pode ser desfeita.';

      modalConfirmacao.show();
    });
  });

  // Clique no botão "Sim" do modal de confirmação
  btnConfirmar.addEventListener('click', function () {
    if (acaoAtual === 'alterar') {
      // Preenche campos do modal de alteração
      document.getElementById('alterarId').value      = idAtual;
      document.getElementById('alterarMotivo').value  = motivoAtual;

      modalConfirmacao.hide();
      modalAlterar.show();
    } else if (acaoAtual === 'deletar') {
      // Exclusão lógica: envia o ID no form invisível
      document.getElementById('inputDeletarId').value = idAtual;
      document.getElementById('formDeletar').submit();
    }
  });

  // Detecta parâmetros de sucesso ou erro na URL
  const params  = new URLSearchParams(window.location.search);
  const sucesso = params.get('sucesso');
  const erro    = params.get('erro');

  // Exibe modais de sucesso (1=inclusão, 2=alteração, 3=exclusão)
  if (sucesso === '1') new bootstrap.Modal(document.getElementById('modalSucesso')).show();
  if (sucesso === '2') new bootstrap.Modal(document.getElementById('modalSucessoAlteracao')).show();
  if (sucesso === '3') new bootstrap.Modal(document.getElementById('modalSucessoDelecao')).show();

  // Exibe mensagens de erro específicas
  if (erro === 'vinculo') {
    alert('Não é possível excluir este motivo: existem registros vinculados.');
  }
});
