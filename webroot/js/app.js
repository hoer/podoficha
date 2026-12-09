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
})();
