# ValidaCore

Aplicação web em **PHP** para simular o recebimento e a validação inicial de candidaturas com currículo em PDF. O usuário preenche nome e e-mail, anexa o currículo e recebe mensagens de erro ou confirmação conforme o resultado das verificações.

> Projeto de estudo voltado à prática de formulários, processamento de arquivos, sessões e validações no back-end com PHP.

## 🌐 Demonstração online

[Acessar o ValidaCore](https://kayolindo58.github.io/valida-ocore/)

[Testar o formulário](https://kayolindo58.github.io/valida-ocore/demo.html) — demo interativa; as candidaturas ficam salvas em JSON no navegador.

## ✨ Funcionalidades

- Formulário de candidatura com nome completo, e-mail e envio de currículo.
- Validação de campos obrigatórios.
- Verificação do nome (entre 3 e 100 caracteres).
- Validação do formato do e-mail com `FILTER_VALIDATE_EMAIL`.
- Recebimento de currículo em PDF, com limite de 2 MB.
- Verificação da extensão e do tipo MIME do arquivo.
- Proteção CSRF por token associado à sessão.
- Mensagens de erro e preservação dos campos de texto após uma tentativa inválida.
- Geração de nome aleatório para o arquivo enviado.
- Página de confirmação após o processamento bem-sucedido.
- Registro das candidaturas em `data/candidaturas.json`.

## 🧰 Tecnologias utilizadas

- **PHP** — sessões, validações, processamento do formulário e upload de arquivos.
- **HTML5** — estrutura do formulário e das páginas.
- **CSS3** — estilização e layout responsivo.
- **Git e GitHub** — versionamento do projeto.

## 📁 Estrutura do projeto

```text
valida-ocore/
├── front/
│   └── beck/
│       ├── processo.php
│       └── sucesso.php
├── index.php
└── README.md
```

- `index.php`: apresenta o formulário e cria/recupera o token CSRF da sessão.
- `front/beck/processo.php`: recebe o POST, valida os dados e o arquivo e realiza o upload.
- `front/beck/sucesso.php`: exibe a confirmação quando existe uma candidatura processada com sucesso.

A pasta `front/beck/uploads/` é criada automaticamente no servidor quando ocorre o primeiro envio válido. Os currículos são armazenados nela com nomes aleatórios.

## ⚙️ Como executar localmente

### Pré-requisitos

- PHP instalado e disponível no terminal.
- Extensão **mbstring** habilitada (utilizada na validação do tamanho do nome).
- Extensão **Fileinfo** habilitada (utilizada para verificar o tipo MIME do arquivo).

### Passo a passo

1. Clone o repositório:

   ```bash
   git clone https://github.com/kayolindo58/valida-ocore.git
   ```

2. Entre na pasta:

   ```bash
   cd valida-ocore
   ```

3. Inicie o servidor embutido do PHP:

   ```bash
   php -S localhost:8000
   ```

4. Acesse no navegador:

   [http://localhost:8000](http://localhost:8000)

5. Preencha o formulário e teste o envio com um arquivo PDF de até 2 MB.

> **Atenção:** o servidor embutido do PHP é indicado para desenvolvimento local, não para publicação em produção.

## 🔐 Validações e cuidados de segurança

O processamento inclui algumas medidas importantes:

| Verificação | Comportamento |
|---|---|
| Método HTTP | Aceita o processamento somente por requisição POST |
| CSRF | Compara o token da sessão com o token enviado no formulário |
| Nome | Exige preenchimento e limita o tamanho entre 3 e 100 caracteres |
| E-mail | Verifica se o endereço possui formato válido |
| Currículo | Exige o envio de um arquivo |
| Formato | Confere a extensão PDF e, quando disponível, o tipo MIME |
| Tamanho | Limita o arquivo a 2 MB |
| Nome do arquivo | Gera um identificador aleatório para o arquivo salvo |
| Saída HTML | Escapa valores exibidos com `htmlspecialchars()` |

## ⚠️ Limitações atuais

- O projeto realiza validação e armazenamento local do currículo; **não envia o arquivo por e-mail**.
- As candidaturas são registradas em `data/candidaturas.json`; não há banco de dados.
- Os arquivos enviados ficam no diretório `front/beck/uploads/` do servidor. Em hospedagem, é necessário configurar permissões e armazenamento adequados e impedir que arquivos enviados sejam executados ou acessados publicamente sem controle.
- O limite de upload também depende das configurações do PHP no servidor, como `upload_max_filesize` e `post_max_size`.

## 🎯 Objetivo de aprendizagem

Este projeto permite praticar conceitos fundamentais de desenvolvimento back-end com PHP:

- Manipulação de formulários via método POST.
- Uso de sessões para controlar o fluxo entre páginas.
- Validação e sanitização de dados.
- Upload e verificação de arquivos.
- Proteção contra requisições CSRF.
- Redirecionamento e mensagens de feedback ao usuário.
- Organização de responsabilidades entre arquivos.

## 👨‍💻 Autor

**Kayo Julian** — Desenvolvedor Full Stack em formação.

- GitHub: [@kayolindo58](https://github.com/kayolindo58)
- Portfólio: [Acessar portfólio](https://kayolindo58.github.io/site-de-kayo/)

---

<div align="center">

Feito para aprender, praticar e evoluir no desenvolvimento de aplicações com PHP.

</div>
