// ============================================================
// Validação no browser.
// Serve para dar resposta imediata ao utilizador.
// NÃO substitui a validação no servidor: o JavaScript pode ser
// desligado ou contornado.
// ============================================================

document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('form-principal');
    if (!form) {
        return; // esta página não tem formulário para validar
    }

    form.addEventListener('submit', function (event) {
        const erros = [];

        // 1. Campos obrigatórios (os que têm o atributo required)
        form.querySelectorAll('[required]').forEach(function (campo) {
            const label = form.querySelector('label[for="' + campo.id + '"]');
            const nome = label ? label.textContent.trim() : campo.name;

            if (campo.type === 'checkbox') {
                if (!campo.checked) {
                    erros.push('Tens de aceitar a política de privacidade.');
                }
            } else if (campo.value.trim() === '') {
                erros.push('Preenche o campo "' + nome + '".');
            }
        });

        // 2. Email com formato válido
        const email = document.getElementById('email');
        if (email && email.value !== '' && !email.value.includes('@')) {
            erros.push('O email não parece válido.');
        }

        // 3. Password com pelo menos 8 caracteres (só no registo)
        const password = document.getElementById('password');
        if (password && password.dataset.minimo && password.value !== '' && password.value.length < 8) {
            erros.push('A password tem de ter pelo menos 8 caracteres.');
        }

        // 4. Tempo de preparo: pelo menos 1 minuto (só nas receitas)
        const tempo = document.getElementById('tempo');
        if (tempo && tempo.value !== '' && Number(tempo.value) < 1) {
            erros.push('O tempo de preparo tem de ser de pelo menos 1 minuto.');
        }

        // Se houver erros: impede o envio e mostra-os
        const caixa = document.getElementById('erros-js');
        if (erros.length > 0) {
            event.preventDefault();
            caixa.innerHTML = '';
            erros.forEach(function (texto) {
                const li = document.createElement('li');
                li.textContent = texto;
                caixa.appendChild(li);
            });
            caixa.style.display = 'block';
            caixa.scrollIntoView({ behavior: 'smooth' });
        }
    });
});
