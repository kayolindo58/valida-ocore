# Deploy do ValidaCore

O projeto é PHP, então **não roda no GitHub Pages**. O GitHub Pages serve apenas a vitrine (`docs/`); a aplicação real precisa de um host com PHP.

Duas opções testadas para este projeto:

- **Render** (Docker, grátis) — mais rápido de publicar, mas o disco é temporário.
- **InfinityFree** (FTP, grátis) — disco persistente, configuração manual.

---

## Opção 1 — Render (Docker)

### 1. Suba os arquivos para o GitHub

Precisam estar no repositório:

```
Dockerfile
docker-entrypoint.sh
render.yaml
front/beck/uploads/.htaccess
front/beck/uploads/.gitkeep
```

O `.gitignore` já impede que PDFs enviados sejam versionados.

### 2. Crie o serviço no Render

1. Acesse <https://dashboard.render.com> e entre com o GitHub.
2. **New → Blueprint** (ou **New → Web Service** e escolha o repositório).
3. Selecione o repositório `valida-ocore`.
4. Se usar Blueprint, o `render.yaml` já configura tudo. Se for manual:
   - **Runtime:** Docker
   - **Dockerfile Path:** `./Dockerfile`
   - **Plan:** Free
5. Clique em **Deploy**.

O primeiro build instala o `mbstring` e sobe o Apache. Quando terminar, o Render mostra uma URL parecida com:

```
https://valida-core.onrender.com
```

### 3. Aponte a vitrine para a URL real

Em `docs/index.html`, troque:

```html
<a class="btn primario" href="https://SEU-APP.onrender.com" ...>
```

pela URL que o Render gerou.

### 4. Publique a vitrine no GitHub Pages

1. No repositório: **Settings → Pages**.
2. **Source:** *Deploy from a branch*.
3. **Branch:** `main` e **folder:** `/docs`.
4. **Save**.

A página fica em `https://kayolindo58.github.io/valida-ocore/` e o botão leva para a demo em PHP.

### Limitações do plano free do Render

- **Disco efêmero:** os PDFs enviados somem quando o serviço reinicia ou é redeployado. Para portfólio, tudo bem; se precisar persistir, use um *Render Disk* (pago) ou armazenamento externo (S3).
- **Spin down:** após ~15 minutos sem acesso, o serviço dorme e a primeira visita demora ~30–60 s.
- **Uma instância:** sessões em memória funcionam porque não há balanceamento entre múltiplas instâncias.

---

## Opção 2 — InfinityFree (FTP)

1. Crie a conta e o site em <https://www.infinityfree.com>.
2. No painel, abra o **File Manager** ou conecte por FTP.
3. Envie o conteúdo do projeto para `htdocs/`:
   - `index.php`
   - `front/beck/processo.php`
   - `front/beck/sucesso.php`
   - `front/beck/uploads/.htaccess`
   - `front/beck/uploads/.gitkeep`
4. **Não envie** `docs/`, `Dockerfile`, `render.yaml` e `docker-entrypoint.sh` (são do deploy no Render).
5. Confirme no painel que a versão do PHP é 8.x e que `mbstring` e `fileinfo` estão habilitadas.
6. Garanta que `front/beck/uploads/` exista e tenha permissão de escrita (`755`).
7. Ative o **SSL gratuito** e acesse pela URL `https://`.

O InfinityFree mantém os arquivos entre reinícios, então os currículos ficam salvos.

---

## Checklist depois do deploy

Teste nesta ordem:

- [ ] Abrir a home: o formulário aparece com o visual azul/roxo.
- [ ] Enviar com nome vazio → volta com a mensagem de erro e os campos preservados.
- [ ] Enviar e-mail inválido → mensagem específica de e-mail.
- [ ] Enviar sem arquivo → "O envio do currículo é obrigatório."
- [ ] Enviar um `.txt` renomeado para `.pdf` → "não é um PDF válido".
- [ ] Enviar PDF acima de 2 MB → mensagem de tamanho.
- [ ] Enviar PDF válido → página "Tudo certo!" com o nome.
- [ ] Conferir que `data/candidaturas.json` foi criado com o registro.
- [ ] Acessar `https://SEU-APP/data/candidaturas.json` → deve dar **403**.
- [ ] Acessar `https://SEU-APP/front/beck/uploads/` → deve dar **403**, não listar arquivos.
- [ ] Acessar `https://SEU-APP/front/beck/uploads/qualquer.php` → deve dar **403**.
- [ ] Clicar em "Voltar ao formulário" → volta para a home.

## Onde ficam as candidaturas

Cada envio válido grava um registro em `data/candidaturas.json`:

```json
[
  {
    "nome": "Kayo Julian",
    "email": "kayo@exemplo.com",
    "arquivo": "cv_1a2b3c4d5e6f7a8b.pdf",
    "tamanho_bytes": 48213,
    "enviado_em": "2026-11-30T20:00:00-03:00"
  }
]
```

- O PDF fica em `front/beck/uploads/`.
- A pasta `data/` tem um `.htaccess` que bloqueia o acesso pela web.
- **No Render:** abra a aba **Shell** do serviço e rode `cat data/candidaturas.json`.
- **No InfinityFree:** baixe o arquivo por FTP.
- No plano free do Render o disco é temporário: JSON e PDFs somem ao reiniciar. Para guardar de verdade, use o InfinityFree (disco persistente) ou um Render Disk (pago).

## Problemas comuns

| Sintoma | Causa provável | Solução |
|---|---|---|
| 500 ao abrir | erro de PHP ou extensão faltando | ver os logs do Render / painel do host |
| `.htaccess` ignorado | Apache com `AllowOverride None` | no Render já vem `AllowOverride All`; em VPS, ajuste o `apache2.conf` |
| Upload falha | pasta sem permissão | `chmod 755 front/beck/uploads` e dono `www-data` |
| "Sessão expirada" sempre | cookies bloqueados ou sessão não persiste | conferir HTTPS e se o host mantém sessões |
| PDF válido recusado | `mime_content_type` indisponível | habilitar a extensão `fileinfo` |
| Página em branco após envio | saída antes de `header()` | não imprimir nada antes de redirecionar |

## Segurança já aplicada

- Cookie de sessão com `HttpOnly`, `SameSite=Lax` e `Secure` automático em HTTPS.
- Token CSRF de uso único comparado com `hash_equals()`.
- Validação de extensão, MIME e tamanho do PDF.
- Nome de arquivo aleatório (`random_bytes`).
- `.htaccess` bloqueando execução de scripts e listagem em `uploads/`.
- Candidaturas gravadas em `data/candidaturas.json`, com a pasta bloqueada para acesso web.
- `.gitignore` impedindo o envio de currículos e do JSON para o repositório.
