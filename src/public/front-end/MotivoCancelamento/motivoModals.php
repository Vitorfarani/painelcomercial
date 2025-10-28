<?php /* src/public/front-end/MotivoCancelamento/motivoModals.php
   Concentra todos os modais do módulo Motivo de Cancelamento:
   - Cadastrar, Alterar, Sucessos e Confirmação.
   - Mantém as rotas existentes para POST (salvar/alterar/deletar).
*/ ?>

<!-- Modal Cadastrar -->
<div class="modal fade" id="modalCadastrar" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <!-- POST com rota correta -->
    <form action="<?= BASE_URL ?>/index.php?rota=salvarMotivoCancelamento" method="POST" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Cadastrar Motivo de Cancelamento</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>

      <div class="modal-body">
        <!-- Motivo: limite 255 -->
        <div class="mb-3">
          <label class="form-label fw-bold">Motivo</label>
          <input 
            type="text" 
            class="form-control" 
            name="motivo" 
            maxlength="255" 
            required 
            placeholder="Descreva o motivo do cancelamento">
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
    <form id="formAlterar" method="POST" action="<?= BASE_URL ?>/index.php?rota=alterarMotivoCancelamento" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Editar Motivo de Cancelamento</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>

      <div class="modal-body">
        <!-- ID é preenchido via JS -->
        <input type="hidden" name="id" id="alterarId">

        <div class="mb-3">
          <label for="alterarMotivo" class="form-label fw-bold">Motivo</label>
          <input 
            type="text" 
            class="form-control" 
            id="alterarMotivo" 
            name="motivo" 
            maxlength="255" 
            required 
            placeholder="Descreva o motivo do cancelamento">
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

<!-- Modais de sucesso -->
<div class="modal fade" id="modalSucesso" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered">
    <div class="modal-content text-center">
      <div class="modal-body">
        <p class="mb-3">✅ <strong>Motivo cadastrado com sucesso!</strong></p>
        <button type="button" class="btn btn-success" data-bs-dismiss="modal">OK</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="modalSucessoAlteracao" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered">
    <div class="modal-content text-center">
      <div class="modal-body">
        <p class="mb-3">✅ <strong>Motivo atualizado com sucesso!</strong></p>
        <button type="button" class="btn btn-success" data-bs-dismiss="modal">OK</button>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="modalSucessoDelecao" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered">
    <div class="modal-content text-center">
      <div class="modal-body">
        <p class="mb-3">✅ <strong>Motivo excluído com sucesso!</strong></p>
        <button type="button" class="btn btn-success" data-bs-dismiss="modal">OK</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal de confirmação genérica -->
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
