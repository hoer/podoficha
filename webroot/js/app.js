/*
 * Podoficha — pequenos comportamentos da interface (sem dependências).
 */
(function () {
  'use strict';

  // Máscara de telefone: (11) 98888-7777
  function maskPhone(v) {
    var d = v.replace(/\D/g, '').slice(0, 11);
    if (d.length <= 2) return d.length ? '(' + d : '';
    if (d.length <= 6) return '(' + d.slice(0, 2) + ') ' + d.slice(2);
    if (d.length <= 10) return '(' + d.slice(0, 2) + ') ' + d.slice(2, 6) + '-' + d.slice(6);
    return '(' + d.slice(0, 2) + ') ' + d.slice(2, 7) + '-' + d.slice(7);
  }
  function maskCpf(v) {
    var d = v.replace(/\D/g, '').slice(0, 11);
    return d.replace(/(\d{3})(\d)/, '$1.$2').replace(/(\d{3})(\d)/, '$1.$2').replace(/(\d{3})(\d{1,2})$/, '$1-$2');
  }
  document.querySelectorAll('[data-mask]').forEach(function (el) {
    var fn = el.dataset.mask === 'cpf' ? maskCpf : maskPhone;
    el.addEventListener('input', function () { el.value = fn(el.value); });
  });

  // Campo "Qual?" aparece só quando a resposta é Sim
  document.querySelectorAll('[data-detail-for]').forEach(function (box) {
    var name = box.dataset.detailFor;
    var radios = document.querySelectorAll('input[type=radio][name="' + name + '"]');
    function sync() {
      var yes = document.querySelector('input[type=radio][name="' + name + '"][value="sim"]');
      box.hidden = !(yes && yes.checked);
    }
    radios.forEach(function (r) { r.addEventListener('change', sync); });
    sync();
  });

  // Toque de novo num Sim/Não já marcado desmarca (para corrigir sem querer)
  document.querySelectorAll('.choice input[type=radio]').forEach(function (r) {
    var label = r.closest('label') || r;
    label.addEventListener('pointerdown', function () { r.dataset.was = r.checked ? '1' : ''; });
    r.addEventListener('keydown', function () { r.dataset.was = ''; });
    r.addEventListener('click', function () {
      if (r.dataset.was === '1') { r.checked = false; r.dispatchEvent(new Event('change', { bubbles: true })); }
      r.dataset.was = '';
    });
  });

  // Prévia das fotos escolhidas
  document.querySelectorAll('[data-photo-input]').forEach(function (input) {
    var target = document.querySelector(input.dataset.photoInput);
    input.addEventListener('change', function () {
      if (!target) return;
      target.innerHTML = '';
      Array.prototype.forEach.call(input.files || [], function (f) {
        var img = document.createElement('img');
        img.className = 'h-28 w-28 rounded-2xl object-cover border-2 border-slate-200';
        img.src = URL.createObjectURL(f);
        target.appendChild(img);
      });
    });
  });

  // Quadro de assinatura (canvas)
  document.querySelectorAll('[data-signature]').forEach(function (wrap) {
    var canvas = wrap.querySelector('canvas');
    var input = document.querySelector(wrap.dataset.signature);
    var clearBtn = wrap.querySelector('[data-signature-clear]');
    var hint = wrap.querySelector('[data-signature-hint]');
    var ctx = canvas.getContext('2d');
    var drawing = false, hasInk = false, last = null;

    function resize() {
      var ratio = Math.max(window.devicePixelRatio || 1, 1);
      var rect = canvas.getBoundingClientRect();
      var data = hasInk ? canvas.toDataURL() : null;
      canvas.width = rect.width * ratio;
      canvas.height = rect.height * ratio;
      ctx.setTransform(ratio, 0, 0, ratio, 0, 0);
      ctx.lineWidth = 3;
      ctx.lineCap = 'round';
      ctx.lineJoin = 'round';
      ctx.strokeStyle = '#0f172a';
      if (data) {
        var img = new Image();
        img.onload = function () { ctx.drawImage(img, 0, 0, rect.width, rect.height); };
        img.src = data;
      }
    }
    function pos(e) {
      var r = canvas.getBoundingClientRect();
      return { x: e.clientX - r.left, y: e.clientY - r.top };
    }
    canvas.addEventListener('pointerdown', function (e) {
      e.preventDefault();
      canvas.setPointerCapture(e.pointerId);
      drawing = true;
      last = pos(e);
      ctx.beginPath();
      ctx.arc(last.x, last.y, 1.2, 0, Math.PI * 2);
      ctx.fillStyle = '#0f172a';
      ctx.fill();
      hasInk = true;
      if (hint) hint.hidden = true;
    });
    canvas.addEventListener('pointermove', function (e) {
      if (!drawing) return;
      e.preventDefault();
      var p = pos(e);
      ctx.beginPath();
      ctx.moveTo(last.x, last.y);
      ctx.lineTo(p.x, p.y);
      ctx.stroke();
      last = p;
    });
    function end() {
      if (!drawing) return;
      drawing = false;
      if (input) input.value = hasInk ? exportPng() : '';
    }
    canvas.addEventListener('pointerup', end);
    canvas.addEventListener('pointercancel', end);
    canvas.addEventListener('pointerleave', end);

    // Exporta com fundo branco
    function exportPng() {
      var out = document.createElement('canvas');
      out.width = canvas.width; out.height = canvas.height;
      var o = out.getContext('2d');
      o.fillStyle = '#ffffff';
      o.fillRect(0, 0, out.width, out.height);
      o.drawImage(canvas, 0, 0);
      return out.toDataURL('image/png');
    }
    if (clearBtn) {
      clearBtn.addEventListener('click', function () {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        hasInk = false;
        if (input) input.value = '';
        if (hint) hint.hidden = false;
      });
    }
    window.addEventListener('resize', resize);
    resize();

    var form = wrap.closest('form');
    if (form) {
      form.addEventListener('submit', function (e) {
        if (!hasInk) {
          e.preventDefault();
          alert('Peça para o cliente assinar no quadro branco.');
        } else if (input) {
          input.value = exportPng();
        }
      });
    }
  });

  // Procedimento "Outro"
  document.querySelectorAll('[data-autosubmit]').forEach(function (el) {
    el.addEventListener('change', function () { el.form && el.form.submit(); });
  });

  // Endereço do cliente: CEP primeiro, busca automática no ViaCEP
  function maskCep(v) {
    var d = v.replace(/\D/g, '').slice(0, 8);
    return d.length > 5 ? d.slice(0, 5) + '-' + d.slice(5) : d;
  }
  document.querySelectorAll('[data-address]').forEach(function (box) {
    var cep = box.querySelector('[data-address-cep]');
    var status = box.querySelector('[data-address-status]');
    var full = box.querySelector('[data-address-full]');
    var form = box.closest('form');
    if (!cep) return;
    var fields = {};
    box.querySelectorAll('[data-address-field]').forEach(function (el) { fields[el.dataset.addressField] = el; });
    var lastCep = cep.value.replace(/\D/g, '').length === 8 ? cep.value.replace(/\D/g, '') : '';
    var seq = 0, controller = null;

    function show(msg, kind) {
      if (!status) return;
      status.hidden = !msg;
      status.textContent = msg || '';
      status.className = 'mt-2 text-base font-medium ' + (kind === 'error' ? 'text-red-700' : kind === 'ok' ? 'text-brand-700' : 'text-slate-600');
    }
    function val(name) { return fields[name] ? fields[name].value.trim() : ''; }
    // Mesmo formato montado pelo servidor (App\Utility\Address::compose)
    function compose() {
      var rua = [val('logradouro'), val('numero'), val('complemento')].filter(Boolean).join(', ');
      var cidade = val('cidade'), uf = val('uf').toUpperCase();
      var cidadeUf = cidade + (uf ? (cidade ? '/' : '') + uf : '');
      var d = cep.value.replace(/\D/g, '');
      var c = d.length === 8 ? d.slice(0, 5) + '-' + d.slice(5) : d;
      return [rua, val('bairro'), cidadeUf, c ? 'CEP ' + c : ''].filter(Boolean).join(' - ');
    }
    function lookup(d) {
      var my = ++seq;
      if (controller) controller.abort();
      controller = window.AbortController ? new AbortController() : null;
      var timeout = setTimeout(function () { if (controller) controller.abort(); }, 8000);
      show('Buscando endereço...', 'info');
      fetch('https://viacep.com.br/ws/' + d + '/json/', { signal: controller ? controller.signal : undefined, headers: { Accept: 'application/json' } })
        .then(function (r) { if (!r.ok) throw new Error('http ' + r.status); return r.json(); })
        .then(function (data) {
          if (my !== seq) return;
          if (!data || data.erro) {
            show('CEP não encontrado. Confira o número ou preencha o endereço manualmente.', 'error');
            return;
          }
          if (fields.logradouro) fields.logradouro.value = data.logradouro || '';
          if (fields.bairro) fields.bairro.value = data.bairro || '';
          if (fields.cidade) fields.cidade.value = data.localidade || '';
          if (fields.uf) fields.uf.value = data.uf || '';
          if (!data.logradouro && fields.logradouro) {
            show('CEP encontrado. Digite o nome da rua e o número.', 'ok');
            fields.logradouro.focus();
          } else {
            show('Endereço encontrado ✓  Agora é só colocar o número.', 'ok');
            if (fields.numero) fields.numero.focus();
          }
        })
        .catch(function () {
          if (my !== seq) return;
          show('Não foi possível buscar o CEP agora. Você pode preencher o endereço manualmente.', 'error');
        })
        .then(function () { clearTimeout(timeout); });
    }
    function check() {
      var d = cep.value.replace(/\D/g, '');
      if (d.length !== 8) {
        if (d.length === 0) show('', '');
        lastCep = '';
        return;
      }
      if (d === lastCep) return;
      lastCep = d;
      lookup(d);
    }
    cep.value = maskCep(cep.value);
    cep.addEventListener('input', function () {
      cep.value = maskCep(cep.value);
      if (cep.value.replace(/\D/g, '').length === 8) check();
      else if (status) show('', '');
    });
    cep.addEventListener('blur', function () {
      var d = cep.value.replace(/\D/g, '');
      if (d.length > 0 && d.length < 8) show('CEP incompleto. São 8 números, ex.: 01001-000.', 'error');
    });
    if (form && full) {
      form.addEventListener('submit', function () { full.value = compose(); });
    }
  });
})();
