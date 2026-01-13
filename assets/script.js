document.addEventListener('DOMContentLoaded', function() {
    console.log('CL QSM Script Loaded');

    // Seletores baseados na análise da página
    // Campos de contato: IDs contact_field_0, contact_field_1, contact_field_2, contact_field_3
    const contactFieldIds = [
        'contact_field_0',
        'contact_field_1',
        'contact_field_2',
        'contact_field_3'
    ];

    const questionsSelector = '.qsm-question-wrapper';
    const paginationSelector = '.qsm-pagination'; // Botão de submit/próximo

    // Função para verificar se todos os campos estão preenchidos
    function checkFields() {
        let allFilled = true;

        contactFieldIds.forEach(function(id) {
            const field = document.getElementById(id);
            if (field) {
                // Verifica valor. Para select, verifica se não é o valor padrão (ex: string vazia ou primeiro option inválido)
                // Assumindo validação HTML5 padrão ou simples check de string vazia
                if (!field.value || field.value.trim() === '') {
                    allFilled = false;
                }
                
                // Validação específica para o Select se necessário (caso o value seja "Choose..." etc)
                if (field.tagName === 'SELECT' && field.selectedIndex === 0 && field.value.trim() === '') {
                     allFilled = false;
                }
            } else {
                // Se o campo não existe na página (configuração mudou?), ignoramos ou falhamos? 
                // Vamos ser seguros: se não achar, assume que não precisa validar esse, 
                // ou se for crítico, allFilled = false. 
                // Dado que é um plugin específico, assumimos que devem existir.
                console.warn('Campo não encontrado:', id);
            }
        });

        const questions = document.querySelectorAll(questionsSelector);
        const pagination = document.querySelector(paginationSelector);

        if (allFilled) {
            console.log('Todos os campos preenchidos. Mostrando quiz.');
            questions.forEach(q => {
                q.style.display = 'block';
                q.classList.add('qsm-visible');
            });
            if (pagination) {
                pagination.style.display = 'block';
                pagination.classList.add('qsm-visible');
            }
        } else {
            console.log('Campos incompletos. Escondendo quiz.');
            questions.forEach(q => {
                q.style.display = 'none';
                q.classList.remove('qsm-visible');
            });
            if (pagination) {
                pagination.style.display = 'none';
                pagination.classList.remove('qsm-visible');
            }
        }
    }

    // Adicionar Listeners
    contactFieldIds.forEach(function(id) {
        const field = document.getElementById(id);
        if (field) {
            field.addEventListener('input', checkFields);
            field.addEventListener('change', checkFields);
            field.addEventListener('blur', checkFields); // Garante validação ao sair do campo
        }
    });

    // Rodar verificação inicial (vai esconder se estiver vazio)
    checkFields();
});
