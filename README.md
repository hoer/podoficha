# Podoficha

Micro SaaS **multi-tenant** para podólogas administrarem **clientes** e suas **fichas de anamnese** — feito para ser
muito simples de usar no celular ou tablet (botões grandes, letras grandes, poucas perguntas por tela, respostas
por toque em vez de digitação).

- **CakePHP 5.4** (PHP ≥ 8.2) + **MySQL/MariaDB**
- **Tailwind CSS v4** (compilado e versionado — a hospedagem **não precisa de Node**)
- Login com `cakephp/authentication`
- Pensado para rodar em **hospedagem compartilhada (Hostinger)**

---

## Funcionalidades

**Página inicial (`/`)** — somente o formulário de login. Depois do login:
super admin → `/dashboard`, podóloga → `/anamnese`.

**Painel da podóloga (`/anamnese`)**
- Busca rápida de clientes por **nome ou telefone** (ignora pontuação do telefone), clientes recentes,
  atendimentos do dia e botão grande **“Novo cliente”**.
- Cadastro de cliente: nome, telefone/WhatsApp, data de nascimento; “mais informações (opcional)”: CPF (validado),
  endereço, anotações. Botões de ligar e abrir WhatsApp.
- **Ficha de anamnese em 9 etapas curtas** (modelo padrão de podologia, `src/Anamnesis/Template.php`):
  1. Queixa principal · 2–3. Saúde (diabetes, hipertensão, circulação, cardiopatia, marcapasso, gestação, alergias,
  medicamentos, anticoagulante, cirurgias, fumo, doenças contagiosas, cicatrização) · 4. Hábitos (calçados, número,
  atividade física, horas em pé, meias) · 5. Unhas (onicocriptose, onicomicose, onicogrifose, onicólise…) por pé
  **Esquerdo/Direito** · 6. Pele (calos, calosidades, fissuras, hiperqueratose, verrugas, micose interdigital,
  bromidrose, hiperidrose…) · 7. Sensibilidade e circulação por pé · 8. Pisada, tipo de pé e deformidades
  (hallux valgus, dedos em garra/martelo…) · 9. Observações, plano de tratamento e retorno.
  - Respostas Sim/Não por toque, campo “Qual?” aparece só quando a resposta é **Sim**.
  - Salva a cada etapa (dá para parar e continuar depois), barra de progresso, “Salvar e sair”.
  - **Alertas** (diabetes, alergia, marcapasso, anticoagulante…) em destaque na tela do cliente.
  - Respostas gravadas em **JSON** (`anamneses.answers`) — o modelo pode crescer sem mudar o banco.
- **Versão para impressão / PDF** da ficha (A4, use “Imprimir → Salvar como PDF” do navegador).
- **Fotos dos pés** pela câmera do celular (`capture="environment"`), com pé e descrição. As fotos são
  reduzidas para no máx. 1600 px, giradas conforme o EXIF e salvas **sem metadados** (GPS) em JPEG.
- **Termo de consentimento LGPD** com **assinatura desenhada na tela** (dedo/caneta), gravado com data/hora,
  IP, navegador, texto do termo e **hash SHA-256** (termo + data + assinatura).
- **Atendimentos / evolução**: data, procedimentos (toque nos mais comuns + “outro”), anotações e fotos.
- “Minha conta”: trocar a própria senha.
- Pode ser “instalado” na tela inicial do celular (manifest PWA).

**Painel do super admin (`/dashboard`)**
- Visão geral com totais (consultórios, podólogas, clientes, fichas, atendimentos).
- Consultórios (tenants): criar, editar, ativar/desativar (desativar bloqueia o acesso na hora).
- Usuários: criar acesso de podóloga para um consultório (senha sugerida fácil de ditar), editar,
  ativar/desativar, **redefinir senha**; criar outros super admins.

---

## Multi-tenant (isolamento entre consultórios)

- Tabela `tenants`; toda tabela de dados do consultório tem `tenant_id`
  (`clients`, `anamneses`, `appointments`, `photos`, `consents`).
- `App\Middleware\TenantMiddleware` recarrega o usuário logado a cada requisição e define o tenant em
  `App\Tenant\TenantContext` (conta ou consultório desativado perde o acesso imediatamente).
- `App\Model\Behavior\TenantScopeBehavior` (em todas as tabelas acima):
  - adiciona `tenant_id = <tenant logado>` em **toda consulta** (find, get, contain, exists, regras `existsIn`);
  - **sem tenant, nenhuma linha** é retornada (fail-closed). Só o painel admin usa `skipTenant: true`,
    explicitamente, para contagens;
  - ao salvar, preenche `tenant_id` sozinho, **ignora `tenant_id` vindo de formulário** e bloqueia mover
    registros entre consultórios; ao apagar, só permite registros do próprio tenant.
- Fotos e assinaturas ficam **fora do webroot** em `storage/tenant_<id>/…` (ou `STORAGE_PATH`) e só são
  entregues pelo controller depois da checagem do tenant. Registro de outro consultório → **404**.
- Testes que provam o isolamento: `tests/TestCase/Model/Behavior/TenantScopeBehaviorTest.php` e
  `tests/TestCase/Controller/TenantIsolationTest.php`.

**Segurança:** CSRF em todos os formulários, senhas com `password_hash` (bcrypt), sessão renovada no login,
cookie `HttpOnly` + `SameSite=Lax`, validação no servidor de todas as respostas da ficha (só aceita opções do
modelo), upload validado como imagem real, cabeçalhos `X-Frame-Options`/`nosniff`, `robots noindex`.

---

## Requisitos

- PHP **8.2+** com extensões `intl`, `mbstring`, `pdo_mysql`, `gd`, `zip`, `json`, `fileinfo` (recomendado `exif`)
- MySQL 5.7+/8 ou MariaDB 10.4+
- Composer 2
- Node 18+ **apenas** para recompilar o CSS (não é usado em produção)

## Instalação local

```bash
composer install
cp config/.env.example config/.env          # e edite (veja variáveis abaixo)
cp config/app_local.example.php config/app_local.php
bin/cake migrations migrate                 # cria as tabelas
bin/cake seeds run Database                 # dados iniciais (confirme com "y"; ou use -q)
bin/cake server -p 8765                     # http://localhost:8765
```

### Variáveis do `config/.env`

| Variável | Para que serve |
|---|---|
| `APP_NAME` | Nome interno (`podoficha`) |
| `DEBUG` | `true` em desenvolvimento, **`false` em produção** |
| `DEBUG_KIT` | Mostra a barra do DebugKit em dev (`true`/`false`) |
| `APP_DEFAULT_LOCALE` | `pt_BR` |
| `APP_DEFAULT_TIMEZONE` | `America/Sao_Paulo` |
| `APP_FULL_BASE_URL` | Endereço do site, ex. `https://app.podoficha.com.br` (**obrigatório em produção**) |
| `SECURITY_SALT` | Texto aleatório longo (gere com `php -r 'echo bin2hex(random_bytes(32));'`) |
| `DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME` | Banco de dados principal |
| `DB_TEST_NAME` (+ opcionais `DB_TEST_HOST/USER/PASS`) | Banco **separado** para os testes automatizados |
| `STORAGE_PATH` | Pasta privada das fotos/assinaturas (vazio = `<app>/storage`) |

`config/app_local.php` lê o banco de `env('DB_HOST')`, `env('DB_USER')`, `env('DB_PASS')`, `env('DB_NAME')`.
**Nunca** versione `config/.env` nem `config/app_local.php` (já estão no `.gitignore`).

> Se a senha do banco tiver caracteres especiais (`^ + | : $`…), mantenha-a entre aspas no `.env`.

### Logins criados pelo seed

| Perfil | E-mail | Senha |
|---|---|---|
| Super admin | `admin@podoficha.com.br` | `Admin@2026` |
| Podóloga (consultório “Podologia Demo”) | `podologa@demo.com.br` | `Demo@2026` |

O seed também cria 5 clientes de exemplo, uma ficha completa e 3 atendimentos. Ele só insere o que ainda não
existe (pode rodar de novo). **Troque essas senhas em produção** (Painel admin → Usuários → Senha) ou não rode o
seed de demonstração lá.

## CSS (Tailwind)

O arquivo final `webroot/css/app.css` **já está compilado e versionado**. Só recompile quando mudar classes nos
templates:

```bash
npm install
npm run build:css      # gera webroot/css/app.css minificado
npm run watch:css      # recompila ao salvar (desenvolvimento)
```

Fonte: `resources/css/app.css` (tema, componentes `btn-*`, `card`, `input`, botões de escolha `.choice`).
Faça commit do `webroot/css/app.css` gerado.

## Testes

```bash
vendor/bin/phpunit                 # unitários + integração (usa o banco DB_TEST_NAME)
bin/cake server -p 8765 &          # testes ponta a ponta com curl contra o banco de desenvolvimento:
bash tests/e2e/run_e2e.sh
node tests/e2e/screenshots.js      # (opcional) prints com Chrome headless — requer: npm i -D playwright-core
```

## Publicar na Hostinger (hospedagem compartilhada)

1. **hPanel → Avançado → Configuração do PHP**: escolha PHP **8.2 ou superior** e confira as extensões
   `intl`, `mbstring`, `pdo_mysql`, `gd`, `zip`, `exif`, `fileinfo`.
2. **hPanel → Bancos de dados MySQL**: crie o banco e o usuário (anote host, nome, usuário e senha).
3. **Envie o código** (Git do hPanel, SSH/`git clone` ou upload do .zip/.tgz pelo Gerenciador de Arquivos).
   Recomendado: deixar o app **fora** da `public_html` e apontar a pasta pública para `webroot`:
   ```bash
   # via SSH (hPanel → Avançado → Acesso SSH)
   cd ~/domains/SEU-DOMINIO
   git clone <repo> podoficha        # ou descompacte o pacote aqui
   mv public_html public_html.bak
   ln -s podoficha/webroot public_html
   ```
   Alternativa simples: colocar o conteúdo do app **dentro** da `public_html`. O `.htaccess` da raiz manda tudo
   para `webroot/`, então `config/`, `vendor/` e `storage/` não ficam acessíveis (a pasta `storage/` também tem
   seu próprio `.htaccess` negando acesso).
4. Instale as dependências **sem** as de desenvolvimento (a Hostinger já tem Composer no SSH):
   ```bash
   cd ~/domains/SEU-DOMINIO/podoficha
   composer install --no-dev --optimize-autoloader
   ```
5. Configure:
   ```bash
   cp config/.env.example config/.env
   cp config/app_local.example.php config/app_local.php
   nano config/.env     # DEBUG="false", APP_FULL_BASE_URL, SECURITY_SALT, DB_*
   ```
6. Crie as tabelas (e, se quiser, os dados iniciais):
   ```bash
   bin/cake migrations migrate
   bin/cake seeds run Database -q    # cria o super admin e o consultório demo — troque as senhas depois!
   ```
7. Permissões de escrita: `chmod -R 775 tmp logs storage`.
8. Ative o **SSL** (hPanel → Segurança → SSL) e acesse `https://SEU-DOMINIO/`.
9. Limites de upload: `webroot/.user.ini` já pede 20 MB por foto; se o painel sobrescrever, ajuste em
   *Configuração do PHP → Opções do PHP* (`upload_max_filesize`, `post_max_size`).
10. **Backup**: ative os backups do hPanel e copie periodicamente o banco **e** a pasta `storage/`
    (fotos e assinaturas). Se usar `STORAGE_PATH`, faça backup dessa pasta.

Atualizações: `git pull && composer install --no-dev -o && bin/cake migrations migrate && bin/cake cache clear_all`.

## Produção atual (podoficha.com.br) — como atualizar com segurança

Configuração em `.hostinger/site.json`. Resumo:

- Site **vazio** (sem auto-instalador) na conta Hostinger `u994201089`, PHP 8.3, app inteiro dentro da
  `public_html` (o `.htaccess` da raiz manda tudo para `webroot/`).
- Banco `u994201089_podoficha` (usuário `u994201089_podoficha`, host `localhost` no servidor).
- **Fora da `public_html`**, em `~/domains/podoficha.com.br/podoficha-private/`:
  - `.env` de produção (o `config/bootstrap.php` procura primeiro ali, depois `config/.env`);
  - `storage/` com fotos e assinaturas (`STORAGE_PATH`).

- Domínio temporário da Hostinger: `https://sterling-seashell-camel-37.hostingersite.com/` (funciona por HTTPS;
  o HTTP dá 500 no proxy da Hostinger). Ele está liberado em `config/app_local.production.php`
  (`App.allowedHosts`, sobrescrevível por `APP_ALLOWED_HOSTS`) e o `HostHeaderMiddleware` faz os
  redirecionamentos ficarem nesse mesmo domínio. Quando não for mais necessário, remova-o da lista.

**Regras para atualizar (importante):**

1. **Deploy só de arquivos.** Gere o pacote (cópia limpa do git + `composer install --no-dev -o` +
   `config/app_local.production.php` copiado como `config/app_local.php`), compacte em `.zip` **sem** `config/.env`,
   envie como `site.zip` e use o deploy de arquivo estático da Hostinger
   (`hosting_websites_deploy-static-site-archive`). Esse deploy **apaga e recria a `public_html`**, mas não mexe
   no banco nem em `podoficha-private/` (testado em 09/12/2026).
2. **Nunca** usar auto-instalador, instalação de WordPress, tipos "headless" ou qualquer fluxo da Hostinger que
   crie/recrie banco de dados — eles já apagaram bancos em atualizações.
3. **Migrações rodam separadas do deploy**, depois de um backup do banco: `bin/cake migrations migrate` via SSH no
   servidor, ou (sem SSH) aplicando o SQL gerado das migrações com um script de uso único protegido por token que se
   apaga no final. Nunca apagar/recriar tabelas existentes.
4. Faça backup do banco **e** de `podoficha-private/storage/` regularmente.

## Estrutura principal

```
config/Migrations/          esquema do banco (cakephp/migrations)
config/Seeds/DatabaseSeed   dados iniciais
src/Tenant/                 TenantContext (tenant da requisição)
src/Middleware/             TenantMiddleware, SecurityHeadersMiddleware
src/Model/Behavior/         TenantScopeBehavior (isolamento automático)
src/Anamnesis/Template.php  modelo padrão da ficha (etapas, campos, alertas, resumo)
src/Storage/PrivateStorage  fotos e assinaturas fora do webroot
src/Controller/Admin/       /dashboard (super admin)
src/Controller/Anamnese/    /anamnese (podóloga)
templates/                  telas (Tailwind)
resources/css/app.css       fonte do CSS → webroot/css/app.css
webroot/js/app.js           máscaras, Sim/Não, prévia de fotos, quadro de assinatura
tests/                      PHPUnit (isolamento, login, fluxos) e tests/e2e (curl)
```

## Próximos passos sugeridos (para abrir ao público)

- Cadastro aberto de novos consultórios + planos/cobrança (ex.: Asaas, Mercado Pago, Stripe).
- “Esqueci minha senha” por e-mail (configurar SMTP da Hostinger em `EMAIL_TRANSPORT_DEFAULT_URL`).
- Limite de tentativas de login, registro de auditoria (quem viu/alterou cada ficha).
- Modelo de ficha personalizável por consultório (o JSON já permite).
- Agenda de retornos e lembrete por WhatsApp.
