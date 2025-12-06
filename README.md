# Sistema de Gestão - Associação Devs do RN

Sistema para gerenciamento de associados e suas anuidades da associação "Devs do RN". 

## Funcionalidades

- Cadastro de associados (Nome, E-mail, CPF, Data de filiação)
- Cadastro de anuidades com valores personalizados por ano
- Visualização de cobranças por associado
- Pagamento individual de anuidades
- Identificação de associados em dia ou em atraso

## Tecnologias Utilizadas

- PHP 8.2 (Puro, sem framework)
- MySQL 8.0
- Docker e Docker Compose
- HTML5 e CSS3

## Como Executar

### Pré-requisitos

- Docker instalado
- Docker Compose instalado

### Passos

1. Clone o repositório:
```bash
git clone https://github.com/Augusto240/desafio-estagio-php.git
cd desafio-estagio-php
```

2. Inicie os containers:
```bash
docker-compose up -d
```

3. Aguarde alguns segundos para o banco de dados inicializar. 

4. Acesse a aplicação no navegador:
```
http://localhost:8080
```

### Credenciais do Banco de Dados

- Host: localhost (ou mysql dentro do container)
- Porta: 3306
- Banco: associacao_db
- Usuário: dev_user
- Senha: dev_senha123

## Estrutura do Projeto

```
├── docker-compose.yml    # Configuração do Docker
├── Dockerfile            # Imagem PHP
├── meu_database.sql      # Script de criação do banco
├── README.md             # Este arquivo
└── src/                  # Código fonte
    ├── index.php         # Página principal
    ├── config/           # Configurações
    ├── classes/          # Classes PHP
    ├── css/              # Estilos
    └── pages/            # Páginas da aplicação
```

Desenvolvido para o desafio de estágio Dev PHP 2026.1 na TecnoTech