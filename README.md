# Jogos Escolares Esportivos 2026

Sistema moderno, responsivo e profissional para cadastro de alunos do Ensino Fundamental II (6o ao 9o ano) voltado para jogos escolares esportivos.

## Tecnologias

- **Front-end:** HTML5, CSS3, JavaScript, Bootstrap 5
- **Back-end:** PHP
- **Banco de dados:** MySQL
- **Ambiente:** Compativel com XAMPP

## Funcionalidades

- Cadastro de alunos com validacao
- Logica dinamica de modalidades por genero
- Dia dos jogos automatico por serie
- Dashboard administrativo com graficos (Chart.js)
- Pesquisa por nome e filtros por serie/modalidade
- Editar e excluir alunos
- Exportacao em PDF e Excel
- QR Code do participante
- Contagem regressiva para os jogos
- Login administrativo
- Sistema de equipes e resultados
- Layout responsivo (celular, tablet e desktop)
- Tema vermelho e preto esportivo

## Como Rodar no XAMPP

1. Copie a pasta do projeto para `C:\xampp\htdocs\jogos_escolares`
2. Inicie o Apache e MySQL no XAMPP
3. Acesse o phpMyAdmin: `http://localhost/phpmyadmin`
4. Importe o arquivo `database/jogos_escolares.sql`
5. Acesse: `http://localhost/jogos_escolares/`

## Login Administrativo

- **Usuario:** admin
- **Senha:** admin123

## Estrutura do Projeto

```
jogos_escolares/
├── css/
│   └── style.css
├── js/
│   └── app.js
├── php/
│   ├── conexao/
│   │   └── conexao.php
│   ├── buscar_aluno.php
│   ├── cadastrar.php
│   ├── editar.php
│   ├── equipes.php
│   ├── estatisticas.php
│   ├── excluir.php
│   ├── exportar_excel.php
│   ├── exportar_pdf.php
│   ├── listar.php
│   ├── login.php
│   ├── logout.php
│   └── resultados.php
├── database/
│   └── jogos_escolares.sql
├── images/
├── index.php
└── README.md
```

## Logica das Modalidades

- **Masculino:** Handebol Masculino, Volei Misto
- **Feminino:** Handebol Feminino, Volei Misto

## Datas dos Jogos

- **8o e 9o Ano:** 19/05/2026
- **6o e 7o Ano:** 20/05/2026
