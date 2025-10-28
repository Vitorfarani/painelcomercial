<?php /* src/public/front-end/Diretoria/diretoriaModals.php
   Concentra todos os modais do módulo Diretoria:
   - Cadastrar, Alterar, Sucessos e Confirmação.
   - Mantém as rotas existentes para POST (salvar/alterar/deletar).
*/ ?>

<!-- Modal Cadastrar -->
<div class="modal fade" id="modalCadastrar" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <!-- POST mantém a rota atual (não precisa mudar rotas/menu) -->
    <form action="<?= BASE_URL ?>/index.php?rota=salvarDiretoria" method="POST" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Cadastrar Diretoria</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>

      <div class="modal-body">
        <!-- Sigla: limite 25 (especificação da tabela) -->
        <div class="mb-3">
          <label class="form-label fw-bold">Sigla da Diretoria</label>
          <input type="text" class="form-control" name="sigla" maxlength="25" required placeholder="Ex: DIT, GAB, SETI">
        </div>
        <!-- Descrição: limite 255 -->
        <div class="mb-3">
          <label class="form-label fw-bold">Descrição</label>
          <input type="text" class="form-control" name="descricao" maxlength="255" required placeholder="Digite a descrição completa da diretoria">
        </div>
      </div>

      <div class="modal-footer d-flex justify-content-between">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
          <i class="bi bi-arrow-left"></i> Voltar
        </button>
        <button type="submit" class="btn btn-dark">
          <i class="bi bi-save"></i> Salvar
        </button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Alterar -->
<div class="modal fade" id="modalAlterar" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <!-- POST mantém a rota atual (não precisa mudar rotas/menu) -->
    <form id="formAlterar" method="POST" action="<?= BASE_URL ?>/index.php?rota=alterarDiretoria" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Editar Diretoria</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>

      <div class="modal-body">
        <!-- ID é preenchido via JS ao clicar em “Alterar” -->
        <input type="hidden" name="id" id="alterarId">

        <div class="mb-3">
          <label for="alterarSigla" class="form-label fw-bold">Sigla da Diretoria</label>
          <input type="text" class="form-control" id="alterarSigla" name="sigla" maxlength="25" required placeholder="Ex: DIT, GAB, SETI">
        </div>

        <div class="mb-3">
          <label for="alterarDescricao" class="form-label fw-bold">Descrição</label>
          <input type="text" class="form-control" id="alterarDescricao" name="descricao" maxlength="255" required placeholder="Digite a descrição completa da diretoria">
        </div>
      </div>

      <div class="modal-footer d-flex justify-content-between">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
          <i class="bi bi-arrow-left"></i> Cancelar
        </button>
        <button type="submit" class="btn btn-dark">
          <i class="bi bi-save"></i> Salvar alterações
        </button>
      </div>
    </form>
  </div>
</div>

<!-- Modais de sucesso (abertos via JS, lendo ?sucesso=1/2/3) -->
<div class="modal fade" id="modalSucesso" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered">
    <div class="modal-content text-center">
      <div class="modal-body">
        <p class="mb-3">✅ <strong>Dados cadastrados com sucesso!</strong></p>
        <button type="button" class="btn btn-success" data-bs-dismiss="modal">OK</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="modalSucessoAlteracao" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered">
    <div class="modal-content text-center">
      <div class="modal-body">
        <p class="mb-3">✅ <strong>Dados atualizados com sucesso!</strong></p>
        <button type="button" class="btn btn-success" data-bs-dismiss="modal">OK</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="modalSucessoDelecao" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered">
    <div class="modal-content text-center">
      <div class="modal-body">
        <p class="mb-3">✅ <strong>Dados excluídos com sucesso!</strong></p>
        <button type="button" class="btn btn-success" data-bs-dismiss="modal">OK</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal de confirmação genérica (alterar/deletar) -->
<div class="modal fade" id="modalConfirmacao" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Confirmação</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p id="confirmacaoMensagem">Tem certeza que deseja executar esta ação?</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Não</button>
        <button type="button" id="btnConfirmarAcao" class="btn btn-success">Sim</button>
      </div>
    </div>
  </div>
</div>
