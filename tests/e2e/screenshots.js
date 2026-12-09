// Gera prints do Podoficha (Chrome headless) e os ícones PNG.
const { chromium } = require('playwright-core') // npm i -D playwright-core;
const path = require('path');
const BASE = process.env.BASE || 'http://localhost:8765';
const OUT = process.env.OUT || path.join(__dirname, '../../tmp/screens');
const APP = path.join(__dirname, '../..');

(async () => {
  require('fs').mkdirSync(OUT, { recursive: true });
  const browser = await chromium.launch({ executablePath: process.env.CHROME || '/usr/bin/google-chrome', args: ['--no-sandbox'] });

  // Ícones PNG a partir do SVG
  const ic = await browser.newPage();
  for (const size of [192, 512]) {
    await ic.setViewportSize({ width: size, height: size });
    await ic.setContent(`<html><body style="margin:0"><img src="${BASE}/img/icon.svg" style="width:${size}px;height:${size}px;display:block"></body></html>`);
    await ic.waitForTimeout(200);
    await ic.screenshot({ path: path.join(APP, 'webroot/img', `icon-${size}.png`), omitBackground: true });
  }
  await ic.close();

  const mobile = await browser.newContext({ viewport: { width: 390, height: 844 }, deviceScaleFactor: 2, isMobile: true, hasTouch: true, locale: 'pt-BR', timezoneId: 'America/Sao_Paulo' });
  const p = await mobile.newPage();
  await p.goto(BASE + '/');
  await p.evaluate(() => window.scrollTo(0, 0)); await p.screenshot({ path: `${OUT}/01-login-mobile.png`, });
  await p.fill('#email', 'podologa@demo.com.br');
  await p.fill('#password', 'Demo@2026');
  await Promise.all([p.waitForNavigation(), p.click('button[type=submit]')]);
  await p.evaluate(() => window.scrollTo(0, 0)); await p.screenshot({ path: `${OUT}/02-anamnese-inicio-mobile.png` });

  // Cliente com ficha (Antônio)
  await p.goto(BASE + '/anamnese/clientes?q=Antônio');
  await p.click('a[href*="/anamnese/clientes/"] >> text=Antônio Pereira');
  await p.waitForLoadState();
  const clientUrl = p.url();
  await p.evaluate(() => window.scrollTo(0, 0)); await p.screenshot({ path: `${OUT}/03-cliente-mobile.png` });
  await p.evaluate(() => window.scrollTo(0, 620)); await p.screenshot({ path: `${OUT}/03b-cliente-mobile-historico.png` });

  // Ficha: etapa de saúde (Sim/Não) e etapa de unhas (E/D)
  const fichaLink = await p.locator('a[href*="/anamnese/fichas/"]').first().getAttribute('href');
  const fichaId = fichaLink.match(/fichas\/(\d+)/)[1];
  await p.goto(`${BASE}/anamnese/fichas/${fichaId}/etapa/2`);
  await p.evaluate(() => window.scrollTo(0, 0)); await p.screenshot({ path: `${OUT}/04-ficha-saude-mobile.png` });
  await p.goto(`${BASE}/anamnese/fichas/${fichaId}/etapa/5`);
  await p.evaluate(() => window.scrollTo(0, 0)); await p.screenshot({ path: `${OUT}/05-ficha-unhas-mobile.png` });
  await p.goto(`${BASE}/anamnese/fichas/${fichaId}/etapa/7`);
  await p.evaluate(() => window.scrollTo(0, 0)); await p.screenshot({ path: `${OUT}/06-ficha-sensibilidade-mobile.png` });

  // Novo cliente
  await p.goto(BASE + '/anamnese/clientes/novo');
  await p.evaluate(() => window.scrollTo(0, 0)); await p.screenshot({ path: `${OUT}/07-novo-cliente-mobile.png` });

  // Termo LGPD com assinatura desenhada
  const clientId = clientUrl.match(/clientes\/(\d+)/)[1];
  await p.goto(`${BASE}/anamnese/clientes/${clientId}/termo`);
  const canvas = p.locator('canvas');
  await p.check('input[name=agree]');
  await canvas.scrollIntoViewIfNeeded();
  const box = await canvas.boundingBox();
  await p.mouse.move(box.x + 40, box.y + box.height * 0.6);
  await p.mouse.down();
  for (let i = 0; i <= 40; i++) {
    const x = box.x + 40 + i * ((box.width - 80) / 40);
    const y = box.y + box.height * 0.6 - Math.sin(i / 3) * 30;
    await p.mouse.move(x, y);
  }
  await p.mouse.up();
  await p.evaluate(() => window.scrollTo(0, document.body.scrollHeight)); await p.waitForTimeout(150); await p.screenshot({ path: `${OUT}/08-termo-lgpd-mobile.png` });
  await Promise.all([p.waitForNavigation(), p.click('button:has-text("Confirmar assinatura")')]);

  // Novo atendimento
  await p.goto(`${BASE}/anamnese/clientes/${clientId}/novo-atendimento`);
  await p.evaluate(() => window.scrollTo(0, 0)); await p.screenshot({ path: `${OUT}/09-novo-atendimento-mobile.png` });

  // Ficha concluída e impressão (tablet / A4)
  const tablet = await browser.newContext({ viewport: { width: 1024, height: 1366 }, deviceScaleFactor: 1, locale: 'pt-BR', storageState: await mobile.storageState() });
  const t = await tablet.newPage();
  await t.goto(`${BASE}/anamnese/fichas/${fichaId}`);
  await t.screenshot({ path: `${OUT}/10-ficha-resumo-tablet.png`, fullPage: true });
  await t.goto(`${BASE}/anamnese/fichas/${fichaId}/imprimir`);
  await t.screenshot({ path: `${OUT}/11-ficha-impressao.png`, fullPage: true });
  await t.emulateMedia({ media: 'print' });
  await t.pdf({ path: `${OUT}/ficha-exemplo.pdf`, format: 'A4', printBackground: true });
  await t.emulateMedia({ media: 'screen' });
  await t.goto(BASE + '/anamnese');
  await t.screenshot({ path: `${OUT}/12-anamnese-inicio-tablet.png`, fullPage: true });

  // Admin
  const desk = await browser.newContext({ viewport: { width: 1366, height: 900 }, locale: 'pt-BR' });
  const a = await desk.newPage();
  await a.goto(BASE + '/');
  await a.fill('#email', 'admin@podoficha.com.br');
  await a.fill('#password', 'Admin@2026');
  await Promise.all([a.waitForNavigation(), a.click('button[type=submit]')]);
  await a.screenshot({ path: `${OUT}/13-dashboard-admin.png`, fullPage: true });
  await a.goto(BASE + '/dashboard/consultorios');
  await a.locator('a:has-text("Abrir")').first().click();
  await a.waitForLoadState();
  await a.screenshot({ path: `${OUT}/14-dashboard-consultorio.png`, fullPage: true });
  await a.goto(BASE + '/dashboard/usuarios');
  await a.screenshot({ path: `${OUT}/15-dashboard-usuarios.png`, fullPage: true });

  await browser.close();
  console.log('ok');
})().catch(e => { console.error(e); process.exit(1); });
