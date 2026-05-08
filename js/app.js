/**
 * Sistema de Jogos Escolares Esportivos
 * JavaScript Principal
 */

document.addEventListener('DOMContentLoaded', function() {
    inicializarApp();
});

function inicializarApp() {
    carregarAlunos();
    carregarEstatisticas();
    iniciarContagem();
    configurarEventos();
    configurarModalidades();
    configurarDiaJogo();
}

/* ============================================================
   CONFIGURAR EVENTOS
   ============================================================ */
function configurarEventos() {
    const formCadastro = document.getElementById('formCadastro');
    if (formCadastro) {
        formCadastro.addEventListener('submit', cadastrarAluno);
    }

    const btnPesquisa = document.getElementById('btnPesquisa');
    if (btnPesquisa) {
        btnPesquisa.addEventListener('click', filtrarAlunos);
    }

    const campoPesquisa = document.getElementById('campoPesquisa');
    if (campoPesquisa) {
        campoPesquisa.addEventListener('keyup', function(e) {
            if (e.key === 'Enter') filtrarAlunos();
            if (this.value === '') filtrarAlunos();
        });
    }

    const filtroSerie = document.getElementById('filtroSerie');
    const filtroModalidade = document.getElementById('filtroModalidade');
    if (filtroSerie) filtroSerie.addEventListener('change', filtrarAlunos);
    if (filtroModalidade) filtroModalidade.addEventListener('change', filtrarAlunos);
}

/* ============================================================
   LOGICA DINAMICA: MODALIDADES POR GENERO
   ============================================================ */
function configurarModalidades() {
    const selectGenero = document.getElementById('genero');
    const selectModalidade = document.getElementById('modalidade');

    if (!selectGenero || !selectModalidade) return;

    selectGenero.addEventListener('change', function() {
        const genero = this.value;
        selectModalidade.innerHTML = '<option value="">Selecione a modalidade</option>';

        if (genero === 'Masculino') {
            selectModalidade.innerHTML += '<option value="Handebol Masculino">&#9917; Handebol Masculino</option>';
            selectModalidade.innerHTML += '<option value="Volei Misto">&#127952; Volei Misto</option>';
        } else if (genero === 'Feminino') {
            selectModalidade.innerHTML += '<option value="Handebol Feminino">&#9917; Handebol Feminino</option>';
            selectModalidade.innerHTML += '<option value="Volei Misto">&#127952; Volei Misto</option>';
        }

        const container = document.querySelector('.modalidade-container');
        if (container) {
            container.style.opacity = '0';
            setTimeout(() => { container.style.opacity = '1'; }, 100);
        }
    });
}

/* ============================================================
   LOGICA DINAMICA: DIA DO JOGO POR SERIE
   ============================================================ */
function configurarDiaJogo() {
    const selectSerie = document.getElementById('serie');
    const campoDiaJogo = document.getElementById('diaJogo');
    const displayDiaJogo = document.getElementById('displayDiaJogo');

    if (!selectSerie || !campoDiaJogo) return;

    selectSerie.addEventListener('change', function() {
        const serie = this.value;
        let diaJogo = '';

        if (serie === '8o Ano' || serie === '9o Ano') {
            diaJogo = '19/05/2026';
        } else if (serie === '6o Ano' || serie === '7o Ano') {
            diaJogo = '20/05/2026';
        }

        campoDiaJogo.value = diaJogo;
        if (displayDiaJogo) {
            if (diaJogo) {
                displayDiaJogo.innerHTML = '<i class="fas fa-calendar-check me-2"></i> Dia dos Jogos: <strong>' + diaJogo + '</strong>';
                displayDiaJogo.style.display = 'flex';
            } else {
                displayDiaJogo.style.display = 'none';
            }
        }
    });
}

/* ============================================================
   CADASTRAR ALUNO
   ============================================================ */
function cadastrarAluno(e) {
    e.preventDefault();

    const form = e.target;
    const formData = new FormData(form);
    const btnSubmit = form.querySelector('button[type="submit"]');

    if (!validarFormulario(form)) return;

    btnSubmit.disabled = true;
    btnSubmit.innerHTML = '<span class="loading-spinner"></span> Cadastrando...';

    fetch('php/cadastrar.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.sucesso) {
            mostrarAlerta('sucesso', data.mensagem);
            form.reset();
            document.getElementById('displayDiaJogo').style.display = 'none';
            document.getElementById('modalidade').innerHTML = '<option value="">Selecione o genero primeiro</option>';
            carregarAlunos();
            carregarEstatisticas();

            const secaoAlunos = document.getElementById('secaoAlunos');
            if (secaoAlunos) {
                secaoAlunos.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        } else {
            mostrarAlerta('erro', data.mensagem);
        }
    })
    .catch(error => {
        mostrarAlerta('erro', 'Erro de conexao. Verifique se o servidor esta rodando.');
    })
    .finally(() => {
        btnSubmit.disabled = false;
        btnSubmit.innerHTML = '<i class="fas fa-user-plus me-2"></i> Cadastrar Aluno';
    });
}

/* ============================================================
   VALIDAR FORMULARIO
   ============================================================ */
function validarFormulario(form) {
    const nome = form.querySelector('#nome').value.trim();
    const idade = parseInt(form.querySelector('#idade').value);
    const serie = form.querySelector('#serie').value;
    const turma = form.querySelector('#turma').value;
    const genero = form.querySelector('#genero').value;
    const modalidade = form.querySelector('#modalidade').value;

    if (!nome) {
        mostrarAlerta('erro', 'Informe o nome do aluno!');
        form.querySelector('#nome').focus();
        return false;
    }

    if (nome.length < 3) {
        mostrarAlerta('erro', 'O nome deve ter pelo menos 3 caracteres!');
        form.querySelector('#nome').focus();
        return false;
    }

    if (!idade || idade < 9 || idade > 18) {
        mostrarAlerta('erro', 'Informe uma idade valida (9 a 18 anos)!');
        form.querySelector('#idade').focus();
        return false;
    }

    if (!serie) {
        mostrarAlerta('erro', 'Selecione a serie!');
        return false;
    }

    if (!turma) {
        mostrarAlerta('erro', 'Selecione a turma!');
        return false;
    }

    if (!genero) {
        mostrarAlerta('erro', 'Selecione o genero!');
        return false;
    }

    if (!modalidade) {
        mostrarAlerta('erro', 'Selecione a modalidade esportiva!');
        return false;
    }

    return true;
}

/* ============================================================
   CARREGAR ALUNOS
   ============================================================ */
function carregarAlunos() {
    const tabela = document.getElementById('tabelaAlunos');
    if (!tabela) return;

    fetch('php/listar.php')
    .then(response => response.json())
    .then(data => {
        if (data.sucesso) {
            renderizarTabela(data.alunos);
            atualizarContadorTabela(data.total);
        }
    })
    .catch(error => {
        tabela.innerHTML = '<tr><td colspan="9" class="text-center text-muted py-4"><i class="fas fa-exclamation-triangle me-2"></i>Erro ao carregar dados. Verifique a conexao.</td></tr>';
    });
}

/* ============================================================
   FILTRAR ALUNOS
   ============================================================ */
function filtrarAlunos() {
    const busca = document.getElementById('campoPesquisa')?.value || '';
    const serie = document.getElementById('filtroSerie')?.value || '';
    const modalidade = document.getElementById('filtroModalidade')?.value || '';

    const params = new URLSearchParams();
    if (busca) params.append('busca', busca);
    if (serie) params.append('serie', serie);
    if (modalidade) params.append('modalidade', modalidade);

    fetch('php/listar.php?' + params.toString())
    .then(response => response.json())
    .then(data => {
        if (data.sucesso) {
            renderizarTabela(data.alunos);
            atualizarContadorTabela(data.total);
        }
    })
    .catch(error => {
        console.error('Erro ao filtrar:', error);
    });
}

/* ============================================================
   RENDERIZAR TABELA DE ALUNOS
   ============================================================ */
function renderizarTabela(alunos) {
    const tabela = document.getElementById('tabelaAlunos');
    if (!tabela) return;

    if (alunos.length === 0) {
        tabela.innerHTML = '<tr><td colspan="9" class="text-center py-4"><i class="fas fa-inbox fa-2x text-muted mb-2 d-block"></i><span class="text-muted">Nenhum aluno encontrado</span></td></tr>';
        return;
    }

    let html = '';
    alunos.forEach((aluno, index) => {
        const badgeGenero = aluno.genero === 'Masculino' ? 'badge-genero-m' : 'badge-genero-f';
        const iconGenero = aluno.genero === 'Masculino' ? 'fas fa-mars' : 'fas fa-venus';

        html += `<tr class="fade-in" style="animation-delay: ${index * 0.05}s">
            <td><strong>#${aluno.id}</strong></td>
            <td><i class="fas fa-user-graduate me-1 text-muted"></i>${escapeHtml(aluno.nome)}</td>
            <td>${aluno.idade}</td>
            <td><span class="badge-serie">${aluno.serie}</span></td>
            <td><span class="badge-turma">${aluno.turma}</span></td>
            <td><span class="${badgeGenero}"><i class="${iconGenero} me-1"></i>${aluno.genero}</span></td>
            <td><span class="badge-modalidade">${aluno.modalidade}</span></td>
            <td><i class="fas fa-calendar-alt me-1 text-danger"></i>${aluno.dia_jogo}</td>
            <td>
                <div class="btn-group btn-group-sm">
                    <button class="btn btn-outline-primary btn-sm" onclick="abrirEdicao(${aluno.id})" title="Editar">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn btn-outline-danger btn-sm" onclick="confirmarExclusao(${aluno.id}, '${escapeHtml(aluno.nome)}')" title="Excluir">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                    <button class="btn btn-outline-dark btn-sm" onclick="gerarQRCode(${aluno.id}, '${escapeHtml(aluno.nome)}')" title="QR Code">
                        <i class="fas fa-qrcode"></i>
                    </button>
                </div>
            </td>
        </tr>`;
    });

    tabela.innerHTML = html;
}

/* ============================================================
   EDITAR ALUNO
   ============================================================ */
function abrirEdicao(id) {
    fetch('php/buscar_aluno.php?id=' + id)
    .then(response => response.json())
    .then(data => {
        if (data.sucesso) {
            const aluno = data.aluno;
            document.getElementById('editId').value = aluno.id;
            document.getElementById('editNome').value = aluno.nome;
            document.getElementById('editIdade').value = aluno.idade;
            document.getElementById('editSerie').value = aluno.serie;
            document.getElementById('editTurma').value = aluno.turma;
            document.getElementById('editGenero').value = aluno.genero;

            const selectMod = document.getElementById('editModalidade');
            selectMod.innerHTML = '<option value="">Selecione</option>';
            if (aluno.genero === 'Masculino') {
                selectMod.innerHTML += '<option value="Handebol Masculino">Handebol Masculino</option>';
                selectMod.innerHTML += '<option value="Volei Misto">Volei Misto</option>';
            } else {
                selectMod.innerHTML += '<option value="Handebol Feminino">Handebol Feminino</option>';
                selectMod.innerHTML += '<option value="Volei Misto">Volei Misto</option>';
            }
            selectMod.value = aluno.modalidade;

            let diaJogo = '';
            if (aluno.serie === '8o Ano' || aluno.serie === '9o Ano') {
                diaJogo = '19/05/2026';
            } else {
                diaJogo = '20/05/2026';
            }
            document.getElementById('editDiaJogo').value = diaJogo;

            const modal = new bootstrap.Modal(document.getElementById('modalEditar'));
            modal.show();
        } else {
            mostrarAlerta('erro', data.mensagem);
        }
    })
    .catch(error => {
        mostrarAlerta('erro', 'Erro ao buscar dados do aluno.');
    });
}

function salvarEdicao() {
    const form = document.getElementById('formEditar');
    const formData = new FormData(form);

    fetch('php/editar.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.sucesso) {
            mostrarAlerta('sucesso', data.mensagem);
            bootstrap.Modal.getInstance(document.getElementById('modalEditar')).hide();
            carregarAlunos();
            carregarEstatisticas();
        } else {
            mostrarAlerta('erro', data.mensagem);
        }
    })
    .catch(error => {
        mostrarAlerta('erro', 'Erro ao salvar edicao.');
    });
}

/* ============================================================
   EXCLUIR ALUNO
   ============================================================ */
function confirmarExclusao(id, nome) {
    document.getElementById('excluirNome').textContent = nome;
    document.getElementById('btnConfirmarExclusao').onclick = function() { excluirAluno(id); };
    const modal = new bootstrap.Modal(document.getElementById('modalExcluir'));
    modal.show();
}

function excluirAluno(id) {
    const formData = new FormData();
    formData.append('id', id);

    fetch('php/excluir.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        bootstrap.Modal.getInstance(document.getElementById('modalExcluir')).hide();
        if (data.sucesso) {
            mostrarAlerta('sucesso', data.mensagem);
            carregarAlunos();
            carregarEstatisticas();
        } else {
            mostrarAlerta('erro', data.mensagem);
        }
    })
    .catch(error => {
        mostrarAlerta('erro', 'Erro ao excluir aluno.');
    });
}

/* ============================================================
   ESTATISTICAS E DASHBOARD
   ============================================================ */
function carregarEstatisticas() {
    fetch('php/estatisticas.php')
    .then(response => response.json())
    .then(data => {
        if (data.sucesso) {
            atualizarDashboard(data);
            renderizarGraficos(data);
        }
    })
    .catch(error => {
        console.error('Erro ao carregar estatisticas:', error);
    });
}

function atualizarDashboard(data) {
    const totalInscritos = document.getElementById('totalInscritos');
    if (totalInscritos) {
        animarNumero(totalInscritos, data.total);
    }

    const modContainers = {
        'handebolMasc': 'Handebol Masculino',
        'handebolFem': 'Handebol Feminino',
        'voleiMisto': 'Volei Misto'
    };

    for (const [elemId, modNome] of Object.entries(modContainers)) {
        const elem = document.getElementById(elemId);
        if (elem) {
            const mod = data.por_modalidade.find(m => m.modalidade === modNome);
            animarNumero(elem, mod ? mod.total : 0);
        }
    }
}

function animarNumero(elem, valor) {
    let atual = 0;
    const incremento = Math.ceil(valor / 30);
    const timer = setInterval(() => {
        atual += incremento;
        if (atual >= valor) {
            atual = valor;
            clearInterval(timer);
        }
        elem.textContent = atual;
    }, 30);
}

/* ============================================================
   GRAFICOS (Chart.js)
   ============================================================ */
function renderizarGraficos(data) {
    renderizarGraficoModalidades(data.por_modalidade);
    renderizarGraficoSeries(data.por_serie);
    renderizarGraficoGenero(data.por_genero);
}

function renderizarGraficoModalidades(dados) {
    const ctx = document.getElementById('graficoModalidades');
    if (!ctx) return;

    if (ctx.chartInstance) ctx.chartInstance.destroy();

    const labels = dados.map(d => d.modalidade);
    const values = dados.map(d => d.total);

    ctx.chartInstance = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: labels,
            datasets: [{
                data: values,
                backgroundColor: ['#C62828', '#1A1A1A', '#FFD700'],
                borderWidth: 3,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { font: { size: 12, family: 'Poppins' }, padding: 15 }
                }
            }
        }
    });
}

function renderizarGraficoSeries(dados) {
    const ctx = document.getElementById('graficoSeries');
    if (!ctx) return;

    if (ctx.chartInstance) ctx.chartInstance.destroy();

    const labels = dados.map(d => d.serie);
    const values = dados.map(d => d.total);

    ctx.chartInstance = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Inscritos',
                data: values,
                backgroundColor: ['#C62828', '#8E0000', '#FF5F52', '#1A1A1A'],
                borderRadius: 8,
                borderSkipped: false
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1, font: { family: 'Poppins' } },
                    grid: { color: 'rgba(0,0,0,0.05)' }
                },
                x: {
                    ticks: { font: { family: 'Poppins' } },
                    grid: { display: false }
                }
            },
            plugins: {
                legend: { display: false }
            }
        }
    });
}

function renderizarGraficoGenero(dados) {
    const ctx = document.getElementById('graficoGenero');
    if (!ctx) return;

    if (ctx.chartInstance) ctx.chartInstance.destroy();

    const labels = dados.map(d => d.genero);
    const values = dados.map(d => d.total);

    ctx.chartInstance = new Chart(ctx, {
        type: 'pie',
        data: {
            labels: labels,
            datasets: [{
                data: values,
                backgroundColor: ['#1565C0', '#AD1457'],
                borderWidth: 3,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { font: { size: 12, family: 'Poppins' }, padding: 15 }
                }
            }
        }
    });
}

/* ============================================================
   CONTAGEM REGRESSIVA
   ============================================================ */
function iniciarContagem() {
    atualizarContagem();
    setInterval(atualizarContagem, 1000);
}

function atualizarContagem() {
    const dataJogo = new Date('2026-05-19T08:00:00');
    const agora = new Date();
    const diferenca = dataJogo - agora;

    if (diferenca <= 0) {
        const elemDias = document.getElementById('countDias');
        const elemHoras = document.getElementById('countHoras');
        const elemMinutos = document.getElementById('countMinutos');
        const elemSegundos = document.getElementById('countSegundos');
        if (elemDias) elemDias.textContent = '0';
        if (elemHoras) elemHoras.textContent = '0';
        if (elemMinutos) elemMinutos.textContent = '0';
        if (elemSegundos) elemSegundos.textContent = '0';
        return;
    }

    const dias = Math.floor(diferenca / (1000 * 60 * 60 * 24));
    const horas = Math.floor((diferenca % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    const minutos = Math.floor((diferenca % (1000 * 60 * 60)) / (1000 * 60));
    const segundos = Math.floor((diferenca % (1000 * 60)) / 1000);

    const elemDias = document.getElementById('countDias');
    const elemHoras = document.getElementById('countHoras');
    const elemMinutos = document.getElementById('countMinutos');
    const elemSegundos = document.getElementById('countSegundos');

    if (elemDias) elemDias.textContent = dias;
    if (elemHoras) elemHoras.textContent = String(horas).padStart(2, '0');
    if (elemMinutos) elemMinutos.textContent = String(minutos).padStart(2, '0');
    if (elemSegundos) elemSegundos.textContent = String(segundos).padStart(2, '0');
}

/* ============================================================
   QR CODE
   ============================================================ */
function gerarQRCode(id, nome) {
    const container = document.getElementById('qrcodeCanvas');
    if (!container) return;

    container.innerHTML = '';
    document.getElementById('qrcodeNome').textContent = nome;

    const qrData = `Aluno: ${nome} | ID: ${id} | Jogos Escolares 2026`;

    new QRCode(container, {
        text: qrData,
        width: 200,
        height: 200,
        colorDark: '#1A1A1A',
        colorLight: '#FFFFFF',
        correctLevel: QRCode.CorrectLevel.H
    });

    const modal = new bootstrap.Modal(document.getElementById('modalQRCode'));
    modal.show();
}

/* ============================================================
   EXPORTAR PDF
   ============================================================ */
function exportarPDF() {
    const serie = document.getElementById('filtroSerie')?.value || '';
    const modalidade = document.getElementById('filtroModalidade')?.value || '';

    const params = new URLSearchParams();
    if (serie) params.append('serie', serie);
    if (modalidade) params.append('modalidade', modalidade);

    fetch('php/exportar_pdf.php?' + params.toString())
    .then(response => response.json())
    .then(data => {
        if (data.sucesso && data.alunos.length > 0) {
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF();

            doc.setFontSize(18);
            doc.setTextColor(198, 40, 40);
            doc.text('Jogos Escolares Esportivos 2026', 14, 20);

            doc.setFontSize(10);
            doc.setTextColor(100);
            doc.text('Lista de Alunos Inscritos - Gerado em: ' + new Date().toLocaleDateString('pt-BR'), 14, 28);

            doc.autoTable({
                startY: 35,
                head: [['ID', 'Nome', 'Idade', 'Serie', 'Turma', 'Genero', 'Modalidade', 'Dia Jogo']],
                body: data.alunos.map(a => [
                    a.id, a.nome, a.idade, a.serie, a.turma, a.genero, a.modalidade, a.dia_jogo
                ]),
                headStyles: {
                    fillColor: [198, 40, 40],
                    textColor: 255,
                    fontStyle: 'bold'
                },
                alternateRowStyles: { fillColor: [245, 245, 245] },
                styles: { fontSize: 8, cellPadding: 3, font: 'helvetica' },
                margin: { left: 14, right: 14 }
            });

            doc.save('alunos_jogos_escolares_' + new Date().toISOString().slice(0,10) + '.pdf');
            mostrarAlerta('sucesso', 'PDF gerado com sucesso!');
        } else {
            mostrarAlerta('erro', 'Nenhum aluno encontrado para exportar.');
        }
    })
    .catch(error => {
        mostrarAlerta('erro', 'Erro ao gerar PDF.');
    });
}

/* ============================================================
   EXPORTAR EXCEL
   ============================================================ */
function exportarExcel() {
    const serie = document.getElementById('filtroSerie')?.value || '';
    const modalidade = document.getElementById('filtroModalidade')?.value || '';

    const params = new URLSearchParams();
    if (serie) params.append('serie', serie);
    if (modalidade) params.append('modalidade', modalidade);

    window.location.href = 'php/exportar_excel.php?' + params.toString();
}

/* ============================================================
   ALERTAS
   ============================================================ */
function mostrarAlerta(tipo, mensagem) {
    const container = document.getElementById('alertaContainer');
    if (!container) return;

    const classe = tipo === 'sucesso' ? 'alert-sucesso' : 'alert-erro';
    const icone = tipo === 'sucesso' ? 'fas fa-check-circle' : 'fas fa-exclamation-circle';

    container.innerHTML = `<div class="${classe}"><i class="${icone}"></i> ${mensagem}</div>`;
    container.style.display = 'block';

    setTimeout(() => {
        container.style.display = 'none';
        container.innerHTML = '';
    }, 4000);
}

/* ============================================================
   HELPERS
   ============================================================ */
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function atualizarContadorTabela(total) {
    const contador = document.getElementById('contadorAlunos');
    if (contador) {
        contador.textContent = total + ' aluno(s) encontrado(s)';
    }
}

/* ============================================================
   EDITAR MODAL - GENERO CHANGE
   ============================================================ */
document.addEventListener('change', function(e) {
    if (e.target && e.target.id === 'editGenero') {
        const genero = e.target.value;
        const selectMod = document.getElementById('editModalidade');
        selectMod.innerHTML = '<option value="">Selecione</option>';

        if (genero === 'Masculino') {
            selectMod.innerHTML += '<option value="Handebol Masculino">Handebol Masculino</option>';
            selectMod.innerHTML += '<option value="Volei Misto">Volei Misto</option>';
        } else if (genero === 'Feminino') {
            selectMod.innerHTML += '<option value="Handebol Feminino">Handebol Feminino</option>';
            selectMod.innerHTML += '<option value="Volei Misto">Volei Misto</option>';
        }
    }

    if (e.target && e.target.id === 'editSerie') {
        const serie = e.target.value;
        let diaJogo = '';
        if (serie === '8o Ano' || serie === '9o Ano') {
            diaJogo = '19/05/2026';
        } else if (serie === '6o Ano' || serie === '7o Ano') {
            diaJogo = '20/05/2026';
        }
        document.getElementById('editDiaJogo').value = diaJogo;
    }
});
