(() => {
  const toast = document.getElementById('opsToast') || (() => {
    const node = document.createElement('div');
    node.id = 'opsToast';
    node.className = 'ops-toast';
    node.setAttribute('role', 'status');
    document.body.appendChild(node);
    return node;
  })();
  let toastTimer;
  const showToast = (message) => {
    toast.textContent = message;
    toast.classList.add('is-visible');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => toast.classList.remove('is-visible'), 2600);
  };
  const csrfMeta = document.querySelector('meta[name="csrf-token"]');
  async function postJson(url, payload) {
    const response = await fetch(url, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrfMeta?.content || '',
        'Accept': 'application/json'
      },
      body: JSON.stringify(payload)
    });
    const body = await response.json().catch(() => ({ error: 'Respons server tidak terbaca.' }));
    if (body.csrf && csrfMeta) csrfMeta.content = body.csrf;
    if (!response.ok) throw new Error(body.error || 'Permintaan gagal.');
    return body;
  }

  document.querySelectorAll('[data-simulated-action]').forEach((button) => {
    button.addEventListener('click', () => showToast('Mode simulasi — perubahan tidak disimpan.'));
  });

  document.querySelectorAll('.table-node').forEach((button) => {
    button.addEventListener('click', () => {
      document.querySelectorAll('.table-node').forEach((node) => node.classList.remove('is-selected'));
      button.classList.add('is-selected');
      const target = document.getElementById('selectedTable');
      if (target) target.textContent = `${button.dataset.tableName} · ${button.dataset.tableCapacity} kursi`;
    });
  });

  let menuCategory = 'all';
  const menuSearch = document.querySelector('[data-menu-search]');
  const menuCards = [...document.querySelectorAll('[data-menu-card]')];
  const menuEmpty = document.querySelector('[data-menu-empty]');
  function filterMenu() {
    const query = (menuSearch?.value || '').trim().toLocaleLowerCase('id');
    let visible = 0;
    menuCards.forEach((card) => {
      const matchCategory = menuCategory === 'all' || card.dataset.category === menuCategory;
      const matchText = (card.dataset.search || '').toLocaleLowerCase('id').includes(query);
      card.hidden = !(matchCategory && matchText);
      if (!card.hidden) visible++;
    });
    if (menuEmpty) menuEmpty.hidden = visible !== 0;
  }
  document.querySelectorAll('[data-menu-filter]').forEach((button) => {
    button.addEventListener('click', () => {
      menuCategory = button.dataset.menuFilter;
      document.querySelectorAll('[data-menu-filter]').forEach((item) => item.classList.toggle('is-active', item === button));
      filterMenu();
    });
  });
  menuSearch?.addEventListener('input', filterMenu);

  let posCategory = 'all';
  const posSearch = document.getElementById('posSearch');
  const posCards = [...document.querySelectorAll('[data-pos-product]')];
  function filterPos() {
    const query = (posSearch?.value || '').trim().toLocaleLowerCase('id');
    posCards.forEach((card) => {
      card.hidden = !((posCategory === 'all' || card.dataset.category === posCategory) && (card.dataset.search || '').toLocaleLowerCase('id').includes(query));
    });
  }
  document.querySelectorAll('[data-pos-filter]').forEach((button) => {
    button.addEventListener('click', () => {
      posCategory = button.dataset.posFilter;
      document.querySelectorAll('[data-pos-filter]').forEach((item) => item.classList.toggle('is-active', item === button));
      filterPos();
    });
  });
  posSearch?.addEventListener('input', filterPos);

  document.querySelectorAll('[data-kds-next]').forEach((button) => {
    button.addEventListener('click', async () => {
      button.disabled = true;
      try {
        await postJson('/kds/update', { ticket_id: Number(button.dataset.ticketId), status: button.dataset.kdsNext });
        location.reload();
      } catch (error) {
        showToast(error.message);
        button.disabled = false;
      }
    });
  });
  document.querySelectorAll('[data-kds-priority]').forEach((select) => {
    select.addEventListener('change', async () => {
      select.disabled = true;
      try {
        await postJson('/kds/priority', { ticket_id: Number(select.dataset.ticketId), priority: select.value });
        showToast('Prioritas tiket demo tersimpan.');
      } catch (error) {
        showToast(error.message);
      } finally {
        select.disabled = false;
      }
    });
  });
})();
