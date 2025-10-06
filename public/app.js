// Interacciones del formulario y ejemplo
(function(){
  const radios = document.querySelectorAll('input[name="tiene_cd"]');
  const drivers = document.getElementById('drivers');
  if (radios.length) {
    radios.forEach(r => r.addEventListener('change', () => {
      if (r.checked && r.value === 'no') drivers.classList.add('hide');
      if (r.checked && r.value === 'si') drivers.classList.remove('hide');
    }));
  }

  const bindRow = (chk) => {
    chk.addEventListener('change', (e) => {
      const tr = e.target.closest('tr');
      const sel = tr.querySelector('select.sel');
      sel.disabled = !e.target.checked;
    });
  };
  document.querySelectorAll('input.chk').forEach(bindRow);

  const btn = document.getElementById('btn-ejemplo');
  if (btn) {
    btn.addEventListener('click', () => {
      const si = document.querySelector('input[name="tiene_cd"][value="si"]');
      if (si) { si.checked = true; drivers.classList.remove('hide'); }

      const modo = document.getElementById('modo'); if (modo) modo.value = 'organico';
      const ksloc = document.getElementById('ksloc'); if (ksloc) ksloc.value = '30';
      const salario = document.getElementById('salario'); if (salario) salario.value = '1350';

      document.querySelectorAll('input.chk').forEach(chk => {
        chk.checked = false;
        const tr = chk.closest('tr');
        const sel = tr.querySelector('select.sel');
        if (sel) sel.disabled = true;
      });

      const setDriver = (key, nivel) => {
        const chk = document.querySelector(`input.chk[name="include[${key}]"]`);
        const sel = document.querySelector(`select.sel[name="nivel[${key}]"]`);
        if (chk && sel) {
          chk.checked = true; sel.disabled = false; bindRow(chk);
          const opt = [...sel.options].find(o => o.value === nivel);
          if (opt) sel.value = nivel;
        }
      };

      setDriver('CPLX','Alto');
      setDriver('ACAP','Muy Alto');
      setDriver('PCAP','Muy Alto');
      setDriver('LEXP','Muy Alto');

      const tbl = document.querySelector('table.table');
      if (tbl) tbl.scrollIntoView({behavior:'smooth'});
    });
  }
})();