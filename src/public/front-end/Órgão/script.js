// Funções para o modal principal (Cadastro/Edição)
function openCadastroModal() {
  document.getElementById('modalTitle').textContent = 'Cadastrar Órgão';
  const form = document.getElementById('modalForm');
  form.action = 'inserir.php';
  
  document.getElementById('modalId').value = '';
  document.getElementById('modalSigla').value = '';
  document.getElementById('modalDescricao').value = '';

  document.getElementById('modal').classList.remove('hidden');
}

function openEditarModal(id, sigla, descricao) {
  document.getElementById('modalTitle').textContent = 'Editar Órgão';
  const form = document.getElementById('modalForm');
  form.action = 'inserir.php';

  document.getElementById('modalId').value = id;
  document.getElementById('modalSigla').value = sigla;
  document.getElementById('modalDescricao').value = descricao;

  document.getElementById('modal').classList.remove('hidden');
}

function closeModal() {
  document.getElementById('modal').classList.add('hidden');
}

window.addEventListener('click', function(event) {
  const modal = document.getElementById('modal');
  if (event.target === modal) {
    closeModal();
  }
});

// Lógica para o novo Modal de Confirmação
let formToSubmit = null; 

function showConfirmModal(formElement) {
    formToSubmit = formElement; 
    const confirmModal = document.getElementById('confirm-modal');
    confirmModal.classList.remove('hidden');
}

function hideConfirmModal() {
    formToSubmit = null;
    const confirmModal = document.getElementById('confirm-modal');
    confirmModal.classList.add('hidden');
}

document.addEventListener('DOMContentLoaded', function() {
    const btnYes = document.getElementById('confirm-btn-yes');
    const btnNo = document.getElementById('confirm-btn-no');

    if (btnYes && btnNo) {
        btnYes.addEventListener('click', function() {
            if (formToSubmit) {
                formToSubmit.submit(); 
            }
            hideConfirmModal();
        });

        btnNo.addEventListener('click', function() {
            hideConfirmModal();
        });
    }

    const confirmModal = document.getElementById('confirm-modal');
    if (confirmModal) {
        confirmModal.addEventListener('click', function(event) {
            if (event.target === confirmModal) {
                hideConfirmModal();
            }
        });
    }
});