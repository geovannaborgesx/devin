# GestaoRH - Sistema de Gestao de Funcionarios

Sistema completo de gestao de funcionarios desenvolvido em PHP, JavaScript e CSS com tema azul UX/UI.

## Funcionalidades

### Funcionario
- **Cadastro e Login** - Registro com Email, Telefone, CPF e Senha; login com email/senha
- **Folha de Ponto** - Registro de entrada/saida, separado por meses, com calendario anual
- **Calendario Visual** - Bolinhas verdes (dias trabalhados), vermelhas (nao trabalhou), amarelas (feriados)
- **Hora Extra** - Trabalho em feriados e fins de semana e automaticamente marcado como hora extra
- **Folha de Pagamento** - Salario bruto, liquido, INSS, IRRF, vale transporte, vale alimentacao
- **Chat** - Comunicacao direta com a administracao

### Administrador
- **Login com ID e Senha** - Acesso restrito ao painel administrativo
- **Dashboard** - Visao geral com metricas da empresa
- **Gestao de Funcionarios** - Cadastro, edicao e visualizacao de todos os funcionarios
- **Grafico Network** - Grafico de crescimento empresarial (receita, lucro, despesas)
- **Chat** - Comunicacao com todos os funcionarios
- **Folha de Pagamento** - Geracao de folhas para cada funcionario

### Controle de Acesso
- **Funcionario**: acessa seus proprios registros de ponto e pagamento
- **RH / Coordenacao**: pode visualizar registros de ponto de outros funcionarios
- **Administrador**: acesso total ao sistema

## Tecnologias

- **Backend**: PHP 8+ com SQLite
- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **Graficos**: Chart.js
- **Banco de Dados**: SQLite (arquivo local, sem necessidade de servidor MySQL)

## Como Executar

### Requisitos
- PHP 8.0 ou superior
- Extensoes PHP: sqlite3, json, mbstring

### Instalacao

```bash
# Clonar o repositorio
git clone https://github.com/geovannaborgesx/devin.git
cd devin

# Iniciar o servidor PHP
php -S localhost:8000

# Acessar no navegador
# http://localhost:8000
```

### Credenciais Padrao (Admin)
- **ID**: 1
- **Senha**: admin123

## Estrutura do Projeto

```
devin/
├── index.html              # Login do funcionario
├── cadastro.html           # Cadastro de funcionario
├── admin-login.html        # Login do administrador (ID + senha)
├── dashboard.html          # Painel do funcionario
├── ponto.html              # Folha de ponto + calendario anual
├── pagamento.html          # Folha de pagamento
├── chat-funcionario.html   # Chat (lado funcionario)
├── admin.html              # Painel administrativo completo
├── config/
│   └── database.php        # Configuracao do banco de dados
├── api/
│   ├── auth.php            # Autenticacao (login, registro, logout)
│   ├── ponto.php           # API de folha de ponto
│   ├── pagamento.php       # API de folha de pagamento
│   ├── funcionarios.php    # API de perfil do funcionario
│   ├── admin.php           # API do painel administrativo
│   └── chat.php            # API do chat
├── database/
│   └── schema.sql          # Schema do banco de dados
├── css/
│   └── style.css           # Estilos (tema azul UX/UI)
└── js/
    ├── api.js              # Helper de requisicoes HTTP
    └── calendar.js         # Renderizacao de calendarios
```

## Calendario 2026

O sistema inclui calendarios completos do ano de 2026 com:
- **Verde**: Dias em que o funcionario bateu ponto
- **Vermelho**: Dias uteis sem registro de ponto
- **Amarelo**: Feriados nacionais (Carnaval, Tiradentes, Natal, etc.)

Feriados nacionais de 2026 ja cadastrados automaticamente.

## Calculo de Folha de Pagamento

- **INSS**: Calculado com aliquotas progressivas (7.5% a 14%)
- **IRRF**: Calculado sobre base (salario - INSS) com aliquotas progressivas
- **Vale Transporte e Alimentacao**: Descontados conforme cadastro
- **Horas Extras**: Calculadas a 150% do valor da hora normal
