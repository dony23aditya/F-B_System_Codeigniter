(() => {
  const money = (value) => 'Rp ' + Number(value || 0).toLocaleString('id-ID');
  const cart = {};
  let serviceType = 'takeaway';
  let activeOrder = null;
  const itemsEl = document.getElementById('cartItems');
  const subtotalEl = document.getElementById('subtotal');
  const discountEl = document.getElementById('discountAmount');
  const totalEl = document.getElementById('grandTotal');
  const countEl = document.getElementById('cartCount');
  const sendBtn = document.getElementById('sendOrder');
  const resultEl = document.getElementById('orderResult');
  const paymentPanel = document.getElementById('paymentPanel');
  const discountSelect = document.getElementById('discountPercent');
  const csrfMeta = document.querySelector('meta[name="csrf-token"]');

  function renderCart() {
    if (!itemsEl) return;
    itemsEl.replaceChildren();
    const entries = Object.values(cart);
    if (!entries.length) {
      const empty = document.createElement('p');
      empty.className = 'cart-empty';
      empty.textContent = 'Pilih menu demo untuk memulai pesanan.';
      itemsEl.appendChild(empty);
    } else {
      entries.forEach((item) => {
        const row = document.createElement('div');
        row.className = 'cart-row';
        const details = document.createElement('div');
        const name = document.createElement('b');
        name.textContent = item.name;
        const price = document.createElement('small');
        price.textContent = `${money(item.price)} / item`;
        details.append(name, price);
        const quantity = document.createElement('div');
        quantity.className = 'qty-control';
        const remove = document.createElement('button');
        remove.type = 'button'; remove.dataset.change = '-1'; remove.dataset.id = item.id; remove.textContent = '−'; remove.setAttribute('aria-label', 'Kurangi ' + item.name);
        const count = document.createElement('b'); count.textContent = item.qty;
        const add = document.createElement('button');
        add.type = 'button'; add.dataset.change = '1'; add.dataset.id = item.id; add.textContent = '+'; add.setAttribute('aria-label', 'Tambah ' + item.name);
        quantity.append(remove, count, add);
        row.append(details, quantity);
        itemsEl.appendChild(row);
      });
    }
    const count = entries.reduce((sum, item) => sum + item.qty, 0);
    const subtotal = entries.reduce((sum, item) => sum + item.price * item.qty, 0);
    const percent = Number(discountSelect?.value || 0);
    const discount = Math.round(subtotal * percent) / 100;
    countEl.textContent = `${count} item`;
    subtotalEl.textContent = money(subtotal);
    discountEl.textContent = '− ' + money(discount);
    totalEl.textContent = money(Math.max(0, subtotal - discount));
    sendBtn.disabled = count === 0 || activeOrder !== null;
  }

  document.querySelectorAll('.add-product').forEach((button) => {
    button.addEventListener('click', () => {
      if (activeOrder !== null) return;
      const id = button.dataset.id;
      if (!cart[id]) cart[id] = { id, name: button.dataset.name, price: Number(button.dataset.price), qty: 0 };
      cart[id].qty = Math.min(30, cart[id].qty + 1);
      renderCart();
    });
  });
  itemsEl?.addEventListener('click', (event) => {
    const button = event.target.closest('[data-change]');
    if (!button) return;
    const item = cart[button.dataset.id];
    if (!item) return;
    item.qty += Number(button.dataset.change);
    if (item.qty < 1) delete cart[button.dataset.id];
    renderCart();
  });
  document.getElementById('clearCart')?.addEventListener('click', () => {
    if (activeOrder !== null) {
      resultEl.textContent = 'Selesaikan pembayaran demo untuk order yang sudah dikirim.';
      return;
    }
    Object.keys(cart).forEach((id) => delete cart[id]);
    resultEl.textContent = '';
    renderCart();
  });
  discountSelect?.addEventListener('change', renderCart);

  document.querySelectorAll('.kind-btn').forEach((button) => {
    button.addEventListener('click', () => {
      document.querySelectorAll('.kind-btn').forEach((item) => item.classList.toggle('active', item === button));
      serviceType = button.dataset.kind;
      document.getElementById('tablePicker').hidden = serviceType !== 'dine_in';
    });
  });

  async function post(url, payload) {
    const response = await fetch(url, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfMeta?.content || '', 'Accept': 'application/json' },
      body: JSON.stringify(payload)
    });
    const body = await response.json().catch(() => ({ error: 'Respons server tidak terbaca.' }));
    if (body.csrf && csrfMeta) csrfMeta.content = body.csrf;
    if (!response.ok) throw new Error(body.error || 'Permintaan gagal.');
    return body;
  }

  sendBtn?.addEventListener('click', async () => {
    sendBtn.disabled = true;
    resultEl.textContent = 'Menyimpan order dan mengirim tiket dapur demo…';
    try {
      const response = await post('/pos/order', {
        service_type: serviceType,
        table_id: document.getElementById('tableId')?.value || null,
        discount_percent: Number(discountSelect?.value || 0),
        items: Object.values(cart).map((item) => ({ product_id: item.id, quantity: item.qty }))
      });
      activeOrder = response.order_id;
      resultEl.textContent = `${response.order_no}\nSubtotal ${money(response.subtotal)} · diskon ${response.discount_percent}% (${money(response.discount_amount)})\nTotal ${money(response.total)}\n${response.message}`;
      paymentPanel.hidden = false;
      document.querySelectorAll('.add-product').forEach((button) => { button.disabled = true; });
      Object.keys(cart).forEach((id) => delete cart[id]);
      renderCart();
    } catch (error) {
      resultEl.textContent = error.message;
      sendBtn.disabled = false;
    }
  });

  paymentPanel?.querySelectorAll('[data-pay]').forEach((button) => {
    button.addEventListener('click', async () => {
      if (activeOrder === null) return;
      button.disabled = true;
      resultEl.textContent = 'Mencatat pembayaran simulasi…';
      try {
        const response = await post('/pos/pay', { order_id: activeOrder, method: button.dataset.pay });
        resultEl.textContent = response.message;
        paymentPanel.hidden = true;
        setTimeout(() => location.reload(), 700);
      } catch (error) {
        resultEl.textContent = error.message;
        button.disabled = false;
      }
    });
  });
  renderCart();
})();
