/**
 * SISTEMA DE BUSCA DE EQUIPES
 * Hot Wheels - Via 35 Corrida Mundial
 */

(function() {
    'use strict';

    // Pega dados das equipes do window (vindo do PHP)
    const equipes = window.equipesData || [];

    // Elementos do DOM
    const input = document.getElementById('buscaEquipe');
    const resultadosDiv = document.getElementById('resultadosBusca');

    // Verifica se os elementos existem
    if (!input || !resultadosDiv) {
        console.warn('Elementos de busca não encontrados');
        return;
    }

    if (equipes.length === 0) {
        console.warn('Nenhuma equipe encontrada nos dados');
        return;
    }

    /**
     * Evento de digitação no campo de busca
     */
    input.addEventListener('input', function() {
        const termo = this.value.trim().toLowerCase();

        // Se vazio, esconde resultados
        if (termo === '') {
            resultadosDiv.classList.remove('show');
            return;
        }

        // Filtra equipes
        const resultados = equipes.filter(equipe =>
            equipe.nome.toLowerCase().includes(termo) ||
            equipe.slug.toLowerCase().includes(termo)
        );

        // Mostra resultados
        if (resultados.length > 0) {
            resultadosDiv.innerHTML = resultados.map(equipe => `
                <div class="resultado-item" onclick="irParaEquipe('${equipe.slug}')">
                    <img src="/img/${equipe.logo}" alt="${equipe.nome}" onerror="this.style.display='none'">
                    <span class="resultado-nome">${equipe.nome}</span>
                </div>
            `).join('');
            resultadosDiv.classList.add('show');
        } else {
            resultadosDiv.innerHTML = '<div class="sem-resultados">Nenhuma equipe encontrada</div>';
            resultadosDiv.classList.add('show');
        }
    });

    /**
     * Redireciona para a equipe
     */
    window.irParaEquipe = function(slug) {
        window.location.href = '/equipes/' + slug;
    };

    /**
     * Enter também redireciona para primeira equipe
     */
    input.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            const termo = this.value.trim().toLowerCase();
            const equipe = equipes.find(eq =>
                eq.nome.toLowerCase().includes(termo) ||
                eq.slug.toLowerCase().includes(termo)
            );

            if (equipe) {
                irParaEquipe(equipe.slug);
            }
        }
    });

    /**
     * Fecha dropdown ao clicar fora
     */
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.busca-container')) {
            resultadosDiv.classList.remove('show');
        }
    });

    /**
     * ESC também fecha o dropdown
     */
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            resultadosDiv.classList.remove('show');
            input.blur();
        }
    });

    console.log('✅ Sistema de busca inicializado com', equipes.length, 'equipes');

})();