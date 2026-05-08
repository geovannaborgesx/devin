<?php
/**
 * Sistema de Jogos Escolares Esportivos
 * Pagina Principal - Cadastro e Dashboard
 */
session_start();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta name="description" content="Sistema de Cadastro de Alunos para Jogos Escolares Esportivos - Ensino Fundamental II">
    <meta name="theme-color" content="#C62828">
    <title>Jogos Escolares Esportivos 2026</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- CSS -->
    <link href="css/style.css" rel="stylesheet">
</head>
<body>

    <!-- ============ NAVBAR ============ -->
    <nav class="navbar navbar-expand-lg navbar-custom sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-trophy"></i> Jogos Escolares
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#secaoCadastro">
                            <i class="fas fa-user-plus me-1"></i> Cadastro
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#secaoAlunos">
                            <i class="fas fa-users me-1"></i> Alunos
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#secaoDashboard">
                            <i class="fas fa-chart-bar me-1"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#secaoResultados">
                            <i class="fas fa-medal me-1"></i> Resultados
                        </a>
                    </li>
                    <?php if (isset($_SESSION['admin_id'])): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="php/logout.php">
                                <i class="fas fa-sign-out-alt me-1"></i> Sair (<?= htmlspecialchars($_SESSION['admin_nome']) ?>)
                            </a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="php/login.php">
                                <i class="fas fa-lock me-1"></i> Admin
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- ============ HERO SECTION ============ -->
    <section class="hero-section">
        <div class="container">
            <div class="hero-icon">
                <i class="fas fa-futbol"></i>
            </div>
            <h1><i class="fas fa-fire me-2"></i>Jogos Escolares 2026</h1>
            <p class="mt-2">Ensino Fundamental II - 6&ordm; ao 9&ordm; Ano</p>
            <p class="mt-1"><i class="fas fa-school me-1"></i> Cadastro de Atletas para Competicoes Esportivas</p>
        </div>
    </section>

    <!-- ============ CONTAGEM REGRESSIVA ============ -->
    <section class="countdown-section">
        <div class="container">
            <p class="countdown-title">
                <i class="fas fa-clock me-2"></i> Contagem Regressiva para os Jogos
            </p>
            <div class="countdown-container">
                <div class="countdown-item">
                    <span class="countdown-number" id="countDias">0</span>
                    <span class="countdown-label">Dias</span>
                </div>
                <div class="countdown-item">
                    <span class="countdown-number" id="countHoras">00</span>
                    <span class="countdown-label">Horas</span>
                </div>
                <div class="countdown-item">
                    <span class="countdown-number" id="countMinutos">00</span>
                    <span class="countdown-label">Minutos</span>
                </div>
                <div class="countdown-item">
                    <span class="countdown-number" id="countSegundos">00</span>
                    <span class="countdown-label">Segundos</span>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ ALERTA CONTAINER ============ -->
    <div class="container mt-3">
        <div id="alertaContainer" style="display:none;"></div>
    </div>

    <!-- ============ CARDS INFORMATIVOS ============ -->
    <section class="py-4" id="secaoDashboard">
        <div class="container">
            <div class="row g-3">
                <div class="col-6 col-md-3">
                    <div class="stat-card">
                        <i class="fas fa-users stat-icon"></i>
                        <div class="stat-number" id="totalInscritos">0</div>
                        <div class="stat-label">Total Inscritos</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card gold">
                        <i class="fas fa-handball stat-icon"></i>
                        <div class="stat-number" id="handebolMasc">0</div>
                        <div class="stat-label">Handebol Masc.</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card blue">
                        <i class="fas fa-handball stat-icon"></i>
                        <div class="stat-number" id="handebolFem">0</div>
                        <div class="stat-label">Handebol Fem.</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card green">
                        <i class="fas fa-volleyball-ball stat-icon"></i>
                        <div class="stat-number" id="voleiMisto">0</div>
                        <div class="stat-label">Volei Misto</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ FORMULARIO DE CADASTRO ============ -->
    <section class="py-4" id="secaoCadastro">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card-custom">
                        <div class="card-header-custom">
                            <i class="fas fa-user-plus"></i> Cadastro de Aluno
                        </div>
                        <div class="card-body-custom">
                            <form id="formCadastro">
                                <div class="row g-3">
                                    <!-- Nome -->
                                    <div class="col-12">
                                        <label for="nome" class="form-label">
                                            <i class="fas fa-user me-1"></i> Nome Completo
                                        </label>
                                        <input type="text" class="form-control" id="nome" name="nome"
                                               placeholder="Digite o nome completo do aluno" required
                                               minlength="3" maxlength="150">
                                    </div>

                                    <!-- Idade -->
                                    <div class="col-md-4 col-6">
                                        <label for="idade" class="form-label">
                                            <i class="fas fa-birthday-cake me-1"></i> Idade
                                        </label>
                                        <input type="number" class="form-control" id="idade" name="idade"
                                               placeholder="Idade" required min="9" max="18">
                                    </div>

                                    <!-- Serie -->
                                    <div class="col-md-4 col-6">
                                        <label for="serie" class="form-label">
                                            <i class="fas fa-graduation-cap me-1"></i> Serie
                                        </label>
                                        <select class="form-select" id="serie" name="serie" required>
                                            <option value="">Selecione</option>
                                            <option value="6o Ano">6&ordm; Ano</option>
                                            <option value="7o Ano">7&ordm; Ano</option>
                                            <option value="8o Ano">8&ordm; Ano</option>
                                            <option value="9o Ano">9&ordm; Ano</option>
                                        </select>
                                    </div>

                                    <!-- Turma -->
                                    <div class="col-md-4 col-12">
                                        <label for="turma" class="form-label">
                                            <i class="fas fa-door-open me-1"></i> Sala/Turma
                                        </label>
                                        <select class="form-select" id="turma" name="turma" required>
                                            <option value="">Selecione</option>
                                            <option value="A">Turma A</option>
                                            <option value="B">Turma B</option>
                                        </select>
                                    </div>

                                    <!-- Genero -->
                                    <div class="col-md-6">
                                        <label for="genero" class="form-label">
                                            <i class="fas fa-venus-mars me-1"></i> Genero
                                        </label>
                                        <select class="form-select" id="genero" name="genero" required>
                                            <option value="">Selecione</option>
                                            <option value="Masculino">Masculino</option>
                                            <option value="Feminino">Feminino</option>
                                        </select>
                                    </div>

                                    <!-- Modalidade -->
                                    <div class="col-md-6 modalidade-container">
                                        <label for="modalidade" class="form-label">
                                            <i class="fas fa-running me-1"></i> Modalidade Esportiva
                                        </label>
                                        <select class="form-select" id="modalidade" name="modalidade" required>
                                            <option value="">Selecione o genero primeiro</option>
                                        </select>
                                    </div>

                                    <!-- Dia do Jogo (automatico) -->
                                    <div class="col-12">
                                        <label class="form-label">
                                            <i class="fas fa-calendar-alt me-1"></i> Dia dos Jogos
                                        </label>
                                        <div class="dia-jogo-display" id="displayDiaJogo" style="display:none;">
                                            Selecione a serie para ver o dia dos jogos
                                        </div>
                                        <input type="hidden" id="diaJogo" name="dia_jogo">
                                    </div>

                                    <!-- Botao Cadastrar -->
                                    <div class="col-12 text-center mt-3">
                                        <button type="submit" class="btn btn-vermelho btn-lg">
                                            <i class="fas fa-user-plus me-2"></i> Cadastrar Aluno
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ LISTA DE ALUNOS ============ -->
    <section class="py-4" id="secaoAlunos">
        <div class="container">
            <div class="card-custom">
                <div class="card-header-custom">
                    <i class="fas fa-list-alt"></i> Alunos Cadastrados
                    <span class="ms-auto badge bg-light text-dark" id="contadorAlunos">0 aluno(s)</span>
                </div>
                <div class="card-body-custom">
                    <!-- Pesquisa e Filtros -->
                    <div class="search-section mb-3">
                        <div class="row g-2 align-items-end">
                            <div class="col-md-4 col-12">
                                <label class="form-label fw-bold"><i class="fas fa-search me-1"></i> Pesquisar</label>
                                <div class="position-relative">
                                    <i class="fas fa-search search-icon"></i>
                                    <input type="text" class="form-control search-input" id="campoPesquisa"
                                           placeholder="Buscar por nome...">
                                </div>
                            </div>
                            <div class="col-md-3 col-6">
                                <label class="form-label fw-bold"><i class="fas fa-filter me-1"></i> Serie</label>
                                <select class="form-select" id="filtroSerie">
                                    <option value="">Todas</option>
                                    <option value="6o Ano">6&ordm; Ano</option>
                                    <option value="7o Ano">7&ordm; Ano</option>
                                    <option value="8o Ano">8&ordm; Ano</option>
                                    <option value="9o Ano">9&ordm; Ano</option>
                                </select>
                            </div>
                            <div class="col-md-3 col-6">
                                <label class="form-label fw-bold"><i class="fas fa-running me-1"></i> Modalidade</label>
                                <select class="form-select" id="filtroModalidade">
                                    <option value="">Todas</option>
                                    <option value="Handebol Masculino">Handebol Masculino</option>
                                    <option value="Handebol Feminino">Handebol Feminino</option>
                                    <option value="Volei Misto">Volei Misto</option>
                                </select>
                            </div>
                            <div class="col-md-2 col-12">
                                <button class="btn btn-vermelho w-100" id="btnPesquisa">
                                    <i class="fas fa-search"></i> Filtrar
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Botoes de Exportacao -->
                    <div class="d-flex gap-2 mb-3 flex-wrap">
                        <button class="btn btn-preto btn-sm" onclick="exportarPDF()">
                            <i class="fas fa-file-pdf me-1"></i> Exportar PDF
                        </button>
                        <button class="btn btn-preto btn-sm" onclick="exportarExcel()">
                            <i class="fas fa-file-excel me-1"></i> Exportar Excel
                        </button>
                    </div>

                    <!-- Tabela -->
                    <div class="table-responsive">
                        <table class="table table-custom table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nome</th>
                                    <th>Idade</th>
                                    <th>Serie</th>
                                    <th>Turma</th>
                                    <th>Genero</th>
                                    <th>Modalidade</th>
                                    <th>Dia Jogo</th>
                                    <th>Acoes</th>
                                </tr>
                            </thead>
                            <tbody id="tabelaAlunos">
                                <tr>
                                    <td colspan="9" class="text-center py-4">
                                        <div class="loading-spinner" style="width:30px;height:30px;border-color:rgba(198,40,40,0.2);border-top-color:#C62828;margin:0 auto;"></div>
                                        <p class="text-muted mt-2">Carregando alunos...</p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ GRAFICOS / DASHBOARD ============ -->
    <section class="py-4" id="secaoGraficos">
        <div class="container">
            <h3 class="mb-4 text-center" style="font-weight:800;color:var(--preto);">
                <i class="fas fa-chart-pie text-danger me-2"></i>Estatisticas e Graficos
            </h3>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="chart-container">
                        <div class="chart-title">
                            <i class="fas fa-chart-pie"></i> Inscritos por Modalidade
                        </div>
                        <div style="height:280px;">
                            <canvas id="graficoModalidades"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="chart-container">
                        <div class="chart-title">
                            <i class="fas fa-chart-bar"></i> Inscritos por Serie
                        </div>
                        <div style="height:280px;">
                            <canvas id="graficoSeries"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-12">
                    <div class="chart-container">
                        <div class="chart-title">
                            <i class="fas fa-venus-mars"></i> Distribuicao por Genero
                        </div>
                        <div style="height:280px;">
                            <canvas id="graficoGenero"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ RESULTADOS DOS JOGOS ============ -->
    <section class="py-4" id="secaoResultados">
        <div class="container">
            <div class="card-custom">
                <div class="card-header-custom">
                    <i class="fas fa-medal"></i> Resultados e Jogos
                </div>
                <div class="card-body-custom">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body text-center p-4">
                                    <i class="fas fa-calendar-day fa-3x text-danger mb-3"></i>
                                    <h5 class="fw-bold">19/05/2026</h5>
                                    <p class="text-muted mb-2">8&ordm; e 9&ordm; Ano</p>
                                    <span class="badge-serie">Handebol</span>
                                    <span class="badge-modalidade">Volei</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body text-center p-4">
                                    <i class="fas fa-calendar-day fa-3x text-danger mb-3"></i>
                                    <h5 class="fw-bold">20/05/2026</h5>
                                    <p class="text-muted mb-2">6&ordm; e 7&ordm; Ano</p>
                                    <span class="badge-serie">Handebol</span>
                                    <span class="badge-modalidade">Volei</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quadro de Resultados -->
                    <div class="mt-4">
                        <h5 class="fw-bold"><i class="fas fa-trophy text-warning me-2"></i>Quadro de Jogos</h5>
                        <div class="table-responsive mt-3">
                            <table class="table table-custom table-hover">
                                <thead>
                                    <tr>
                                        <th>Equipe 1</th>
                                        <th>Placar</th>
                                        <th>Equipe 2</th>
                                        <th>Modalidade</th>
                                        <th>Serie</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody id="tabelaResultados">
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-3">
                                            <i class="fas fa-hourglass-half me-1"></i> Os jogos ainda nao comecaram. Aguarde!
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Ranking -->
                    <div class="mt-4">
                        <h5 class="fw-bold"><i class="fas fa-ranking-star text-warning me-2"></i>Ranking das Turmas</h5>
                        <div id="rankingContainer" class="mt-3">
                            <div class="text-center text-muted py-3">
                                <i class="fas fa-trophy fa-2x mb-2 d-block text-muted"></i>
                                O ranking sera atualizado apos os jogos.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ FOOTER ============ -->
    <footer class="footer-custom">
        <div class="container">
            <p class="mb-1">
                <i class="fas fa-trophy text-danger me-1"></i>
                <strong>Jogos Escolares Esportivos 2026</strong>
            </p>
            <p class="mb-0">
                <small>Ensino Fundamental II - Sistema de Cadastro de Atletas</small>
            </p>
        </div>
    </footer>

    <!-- ============ MODAL EDITAR ============ -->
    <div class="modal fade" id="modalEditar" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header modal-header-custom">
                    <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Editar Aluno</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <form id="formEditar">
                        <input type="hidden" id="editId" name="id">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-bold">Nome Completo</label>
                                <input type="text" class="form-control" id="editNome" name="nome" required>
                            </div>
                            <div class="col-md-4 col-6">
                                <label class="form-label fw-bold">Idade</label>
                                <input type="number" class="form-control" id="editIdade" name="idade" min="9" max="18" required>
                            </div>
                            <div class="col-md-4 col-6">
                                <label class="form-label fw-bold">Serie</label>
                                <select class="form-select" id="editSerie" name="serie" required>
                                    <option value="6o Ano">6&ordm; Ano</option>
                                    <option value="7o Ano">7&ordm; Ano</option>
                                    <option value="8o Ano">8&ordm; Ano</option>
                                    <option value="9o Ano">9&ordm; Ano</option>
                                </select>
                            </div>
                            <div class="col-md-4 col-12">
                                <label class="form-label fw-bold">Turma</label>
                                <select class="form-select" id="editTurma" name="turma" required>
                                    <option value="A">Turma A</option>
                                    <option value="B">Turma B</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Genero</label>
                                <select class="form-select" id="editGenero" name="genero" required>
                                    <option value="Masculino">Masculino</option>
                                    <option value="Feminino">Feminino</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Modalidade</label>
                                <select class="form-select" id="editModalidade" name="modalidade" required>
                                </select>
                            </div>
                            <input type="hidden" id="editDiaJogo" name="dia_jogo">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-vermelho" onclick="salvarEdicao()">
                        <i class="fas fa-save me-1"></i> Salvar Alteracoes
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- ============ MODAL EXCLUIR ============ -->
    <div class="modal fade" id="modalExcluir" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header modal-header-custom">
                    <h5 class="modal-title"><i class="fas fa-trash-alt me-2"></i>Confirmar Exclusao</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center p-4">
                    <i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i>
                    <p class="fs-5">Deseja realmente excluir o aluno:</p>
                    <p class="fw-bold fs-4 text-danger" id="excluirNome"></p>
                    <p class="text-muted">Esta acao nao pode ser desfeita.</p>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-danger" id="btnConfirmarExclusao">
                        <i class="fas fa-trash-alt me-1"></i> Excluir
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- ============ MODAL QR CODE ============ -->
    <div class="modal fade" id="modalQRCode" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-header modal-header-custom">
                    <h5 class="modal-title"><i class="fas fa-qrcode me-2"></i>QR Code do Aluno</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="qrcode-container">
                        <p class="fw-bold mb-3" id="qrcodeNome"></p>
                        <div id="qrcodeCanvas"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Fechar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- ============ SCRIPTS ============ -->
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <!-- QR Code -->
    <script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
    <!-- jsPDF -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <!-- jsPDF AutoTable -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.1/jspdf.plugin.autotable.min.js"></script>
    <!-- App JS -->
    <script src="js/app.js"></script>

</body>
</html>
