/* ============================================================
   PRINS Cobranza PWA — PRODUCCIÓN: sapren.shop/appdemo
   ============================================================ */
const API_BASE = 'https://sapren.shop/appdemo/apimovil';
const CURRENCY = 'C$';

const App = {
  token: null,
  user: null,
  portfolio: [],
  currentLoan: null,

  // ---- INIT ----
  init() {
    this.token = localStorage.getItem('token');
    this.user = JSON.parse(localStorage.getItem('user') || 'null');
    this.portfolio = JSON.parse(localStorage.getItem('portfolio') || '[]');

    // Si hay token guardado, entrar directo (funciona offline)
    if (this.token && this.user) {
      this.showApp();
      // Cargar desde cache inmediatamente
      this.renderPortfolio();
      this.loadDashboard();
      // Si hay red, sincronizar en background
      if (navigator.onLine) this.syncPull();
    } else {
      document.getElementById('login-screen').style.display = 'flex';
    }

    window.addEventListener('online', () => {
      document.getElementById('offline-banner').classList.remove('show');
      this.toast('Conexión restaurada ✓', 'success');
      // Auto-sincronizar al recuperar red
      this.syncNow();
    });
    window.addEventListener('offline', () => {
      document.getElementById('offline-banner').classList.add('show');
      this.toast('Sin conexión — modo offline', 'error');
    });
    if (!navigator.onLine) document.getElementById('offline-banner').classList.add('show');
  },

  // ---- API (con detección automática de sesión expirada) ----
  async api(endpoint, method = 'GET', body = null) {
    const opts = { method, headers: { 'Accept': 'application/json' } };
    if (this.token) opts.headers['Authorization'] = this.token;
    if (body) {
      if (body instanceof FormData) { opts.body = body; }
      else {
        const fd = new FormData();
        Object.entries(body).forEach(([k, v]) => fd.append(k, v));
        opts.body = fd;
      }
    }
    try {
        const r = await fetch(API_BASE + endpoint, opts);
        const text = await r.text();
        
        let json;
        try {
          json = text ? JSON.parse(text) : {};
        } catch (e) {
          console.error('Respuesta no JSON de la API:', endpoint, text);
          return {
            estado: 0,
            server_error: true,
            datos: 'La API respondió con un error interno. No es falta de conexión.',
            debug: text.substring(0, 250)
          };
        }
        
        if (json.estado === 2 && json.datos === 'Error de Acceso' && navigator.onLine) {
          this._handleExpiredToken();
        }
        
        return json;
      // Si el servidor dice "Error de Acceso" y hay internet → token expirado
      if (json.estado === 2 && json.datos === 'Error de Acceso' && navigator.onLine) {
        this._handleExpiredToken();
      }
      return json;
    } catch (e) {
      // Sin red: retornar objeto de error para que el código offline lo maneje
      return { estado: 0, offline: true, datos: 'Sin conexión' };
    }
  },

  _handleExpiredToken() {
    // Solo desloguear si el usuario está viendo la app (no en login)
    if (document.getElementById('app').style.display !== 'none') {
      this.toast('Sesión expirada — Por favor vuelve a iniciar sesión', 'error');
      setTimeout(() => this.logout(), 2000);
    }
  },


  // ---- AUTH ----
  async login() {
    const user = document.getElementById('inp-user').value.trim();
    const pass = document.getElementById('inp-pass').value.trim();
    const errEl = document.getElementById('login-error');
    const btn = document.getElementById('btn-login');
    if (!user || !pass) { errEl.textContent = 'Ingrese usuario y contraseña'; errEl.style.display = 'block'; return; }

    // ---- MODO OFFLINE: si hay token guardado del mismo usuario ----
    if (!navigator.onLine) {
      const savedUser = JSON.parse(localStorage.getItem('user') || 'null');
      const savedToken = localStorage.getItem('token');
      const savedUsername = localStorage.getItem('lastUsername');
      if (savedToken && savedUser) {
        // Verificar que el usuario coincide (o permitir si no hay username guardado)
        if (savedUsername && user.toLowerCase() !== savedUsername.toLowerCase()) {
          errEl.textContent = 'El usuario no coincide con la sesión guardada (' + savedUsername + ')';
          errEl.style.display = 'block';
          return;
        }
        errEl.style.display = 'none';
        this.token = savedToken;
        this.user = savedUser;
        this.portfolio = JSON.parse(localStorage.getItem('portfolio') || '[]');
        this.showApp();
        this.renderPortfolio();
        this.loadDashboard();
        this.toast('Modo offline — datos guardados localmente', 'success');
        return;
      } else {
        errEl.textContent = 'Sin conexión y sin sesión guardada. Conéctate una vez primero.';
        errEl.style.display = 'block';
        return;
      }
    }

    btn.disabled = true; btn.innerHTML = '<div class="spinner"></div> Ingresando...';
    try {
      const data = await this.api('/login', 'POST', {
        username: user, password: pass,
        device_uuid: this.getDeviceId(),
        device_model: navigator.userAgent.substring(0, 50),
        device_os: navigator.platform,
        app_version: '1.0.0'
      });
      if (data.estado === 1 && data.token) {
        this.token = data.token;
        this.user = { id: data.id, nombre: data.nombre, codigo: data.codigo, permisos: data.permisos, tipo: data.tipo || '' };
        localStorage.setItem('token', this.token);
        localStorage.setItem('user', JSON.stringify(this.user));
        localStorage.setItem('lastUsername', user);
        errEl.style.display = 'none';
        this.showApp();
        this.loadDashboard();
        // Pre-cargar y cachear cartera para uso offline
        this.toast('Descargando cartera para uso offline...', 'success');
        this.loadPortfolio().then(() => {
          this.toast(`✓ ${this.portfolio.length} clientes guardados offline`, 'success');
        });
        this.syncPull();
      } else {
        errEl.textContent = data.datos || data.error || 'Credenciales incorrectas';
        errEl.style.display = 'block';
      }
    } catch (e) {
      errEl.textContent = 'Error de conexión. Verifique su red.';
      errEl.style.display = 'block';
    }
    btn.disabled = false; btn.innerHTML = '<span class="material-symbols-rounded">login</span> Iniciar Sesión';
  },

  logout() {
    const q = JSON.parse(localStorage.getItem('syncQueue') || '[]');
    if (!navigator.onLine && q.length > 0) {
      if (!confirm(`⚠️ Tienes ${q.length} operaciones sin sincronizar.\n\nSi cierras sesión SIN internet, se perderán.\n\n¿Deseas continuar?`)) return;
    } else if (!navigator.onLine) {
      if (!confirm('Estás sin conexión. ¿Cerrar sesión de todos modos?')) return;
    }
    // Preservar cola de sync para no perder datos
    const syncQueue = localStorage.getItem('syncQueue');
    const deviceId = localStorage.getItem('deviceId');
    localStorage.clear();
    if (syncQueue && JSON.parse(syncQueue).length > 0) localStorage.setItem('syncQueue', syncQueue);
    if (deviceId) localStorage.setItem('deviceId', deviceId);
    this.token = null; this.user = null;
    document.getElementById('app').style.display = 'none';
    document.getElementById('login-screen').style.display = 'flex';
    document.getElementById('inp-pass').value = '';
  },

  showApp() {
    document.getElementById('login-screen').style.display = 'none';
    document.getElementById('app').style.display = 'flex';
    document.getElementById('header-subtitle').textContent = this.user?.nombre || '';
  },

  // ---- NAVIGATION ----
  navigate(page) {
    document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
    document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));
    const el = document.getElementById('page-' + page);
    if (el) { el.classList.add('active'); }
    const titles = { dashboard: 'Dashboard', portfolio: 'Cartera', payment: 'Registrar Cobro', receipts: 'Recibos', expenses: 'Gastos', cashbox: 'Caja', client_request: 'Nueva Solicitud', 'client-detail': 'Detalle Cliente', 'receipt-detail': 'Recibo de Pago', route: 'Ruta de Cobro', scheduled: 'Cobros del Día', statement: 'Estado de Cuenta' };
    document.getElementById('header-title').textContent = titles[page] || page;
    const navMap = { dashboard: 0, portfolio: 1, receipts: 2, expenses: 3, cashbox: 4 };
    if (navMap[page] !== undefined) document.querySelectorAll('.nav-item')[navMap[page]]?.classList.add('active');
    if (page === 'dashboard') this.loadDashboard();
    if (page === 'portfolio') this.loadPortfolio();
    if (page === 'receipts') this.loadReceipts();
    if (page === 'expenses') this.loadExpenses();
    if (page === 'cashbox') this.loadCashbox();
    if (page === 'client_request') this.loadClientRequests();
    if (page === 'route') this.loadRoute();
    if (page === 'scheduled') this.loadScheduled();
  },

  // ---- DASHBOARD ----
  async loadDashboard() {
    // Mostrar datos desde cache local primero (funciona offline)
    const q = JSON.parse(localStorage.getItem('syncQueue') || '[]');
    const lastSync = localStorage.getItem('lastSync');
    const portfolio = JSON.parse(localStorage.getItem('portfolio') || '[]');
    document.getElementById('dash-pendientes').textContent = q.length;
    document.getElementById('dash-clientes').textContent = portfolio.length || 0;

    // Si hay red, obtener datos actualizados del servidor
    if (navigator.onLine) {
      try {
        const data = await this.api('/report/daily');
        if (data.estado === 1) {
          const d = data.datos || data;
          const cobros = d.cobros || d;
          document.getElementById('dash-cobrado').textContent = CURRENCY + this.fmt(cobros.total || cobros.total_cobrado || 0);
          document.getElementById('dash-recibos').textContent = cobros.num_recibos || 0;
          // Clientes: usar total de cartera, no solo cobrados hoy
          document.getElementById('dash-clientes').textContent = d.cartera?.total_prestamos || portfolio.length || 0;
          localStorage.setItem('dashCache', JSON.stringify({ cobros, cartera: d.cartera, ts: Date.now() }));
        }
      } catch (e) { /* offline fallback below */ }
    } else {
      // Offline: usar cache del dashboard
      const cached = JSON.parse(localStorage.getItem('dashCache') || 'null');
      if (cached) {
        document.getElementById('dash-cobrado').textContent = CURRENCY + this.fmt(cached.cobros?.total || cached.cobros?.total_cobrado || 0);
        document.getElementById('dash-recibos').textContent = cached.cobros?.num_recibos || 0;
        document.getElementById('dash-clientes').textContent = cached.cartera?.total_prestamos || portfolio.length || 0;
      } else {
        document.getElementById('dash-cobrado').textContent = CURRENCY + '0.00';
        document.getElementById('dash-recibos').textContent = '0';
      }
    }
    // Load recent receipts
    this.loadRecentReceipts();
  },

  async loadRecentReceipts() {
    const el = document.getElementById('dash-recent-list');
    // Siempre mostrar desde cache local primero
    const cached = JSON.parse(localStorage.getItem('receiptsToday') || '[]');
    const renderList = (items) => {
      if (items.length > 0) {
        el.innerHTML = items.slice(0, 5).map(r => `
          <div class="receipt-item" onclick="App.openReceiptDetail('${r.id_recibo}')" style="cursor:pointer">
            <div class="receipt-icon"><span class="material-symbols-rounded">receipt_long</span></div>
            <div class="receipt-info">
              <div class="receipt-name">${r.customer_name || 'Cliente'}</div>
              <div class="receipt-detail">Recibo #${r.id_recibo}</div>
            </div>
            <div class="receipt-amount">${CURRENCY}${this.fmt(r.total)}</div>
          </div>`).join('');
      } else {
        el.innerHTML = '<div class="empty-state"><span class="material-symbols-rounded">receipt_long</span><p>No hay cobros hoy</p></div>';
      }
    };
    // Mostrar cache inmediatamente
    renderList(cached);
    // Si hay red, actualizar
    if (navigator.onLine) {
      try {
        const data = await this.api('/receipts/today');
        if (data.estado === 1) {
          const items = data.datos || [];
          localStorage.setItem('receiptsToday', JSON.stringify(items));
          renderList(items);
        }
      } catch(e) {}
    }
  },

  // ---- PORTFOLIO ----
  async loadPortfolio() {
    const el = document.getElementById('portfolio-list');

    // 1. Mostrar desde cache local INMEDIATAMENTE (funciona offline)
    if (this.portfolio.length > 0) {
      this.renderPortfolio();
    } else {
      el.innerHTML = '<div class="loading-screen"><div class="spinner"></div>Cargando cartera...</div>';
    }

    // 2. Si hay red, actualizar en background
    if (navigator.onLine) {
      try {
        const data = await this.api('/portfolio');
        if (data.estado === 1) {
          this.portfolio = data.datos || [];
          localStorage.setItem('portfolio', JSON.stringify(this.portfolio));
          this.renderPortfolio();
        }
      } catch (e) {
        if (this.portfolio.length === 0) {
          el.innerHTML = '<div class="empty-state"><span class="material-symbols-rounded">cloud_off</span><p>Sin conexión. No hay datos guardados.</p></div>';
        }
      }
    } else {
      // Offline: mostrar banner informativo si ya renderizó desde cache
      if (this.portfolio.length > 0) {
        this.renderPortfolio();
      } else {
        el.innerHTML = '<div class="empty-state"><span class="material-symbols-rounded">wifi_off</span><p>Sin conexión</p><p style="font-size:12px;margin-top:4px">Inicia sesión con red primero para descargar la cartera</p></div>';
      }
    }
  },

  portfolioFilter: 'all',
  filterPortfolio() {
    const q = document.getElementById('search-portfolio').value.toLowerCase();
    this.renderPortfolio(q);
  },
  filterPortfolioTab(tab) {
    this.portfolioFilter = tab;
    document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
    event.target.classList.add('active');
    this.renderPortfolio(document.getElementById('search-portfolio').value.toLowerCase());
  },

  renderPortfolio(filter = '') {
    const el = document.getElementById('portfolio-list');
    let items = this.portfolio;
    if (this.portfolioFilter === 'overdue') items = items.filter(i => i.vencido > 0);
    else if (this.portfolioFilter === 'pending') items = items.filter(i => i.estado_pago === 'No');
    else if (this.portfolioFilter === 'current') items = items.filter(i => !(i.vencido > 0) && i.estado_pago !== 'No');
    if (filter) items = items.filter(i => (i.name || '').toLowerCase().includes(filter) || (i.cedula || '').includes(filter) || (i.customer_acc_no || '').includes(filter));
    if (items.length === 0) {
      el.innerHTML = '<div class="empty-state"><span class="material-symbols-rounded">search_off</span><p>No se encontraron clientes</p></div>';
      return;
    }
    el.innerHTML = items.map(c => {
      const saldo = parseFloat(c.saldo) || 0;
      const cuota = parseFloat(c.cuota) || 0;
      const badge = c.vencido > 0 ? '<span class="client-badge badge-overdue">Vencido</span>' : (c.estado_pago === 'No' ? '<span class="client-badge badge-pending">Pendiente</span>' : '<span class="client-badge badge-today">Al día</span>');
      return `<div class="client-item" onclick="App.openClientDetail(${c.loan_id})">
        <div class="card-row">
          <div class="client-name">${c.name}</div>
          ${badge}
        </div>
        <div class="client-meta">
          <span>Cuota: ${CURRENCY}${this.fmt(cuota)}</span>
          <span>Saldo: ${CURRENCY}${this.fmt(saldo)}</span>
        </div>
        <div style="margin-top:8px" class="card-row">
          <span style="font-size:12px;color:var(--text-muted)">${c.telefonos || ''}</span>
          <span class="client-amount">${CURRENCY}${this.fmt(cuota)}</span>
        </div>
      </div>`;
    }).join('');
  },

  // ---- PAYMENT ----
  openPayment(loanId) {
    const loan = this.portfolio.find(l => l.loan_id == loanId);
    if (!loan) return;
    this.currentLoan = loan;
    const cuota = parseFloat(loan.cuota) || 0;
    const saldo = parseFloat(loan.saldo) || 0;
    document.getElementById('pay-client-info').innerHTML = `
      <div class="client-name" style="margin-bottom:4px">${loan.name}</div>
      <div class="client-meta"><span>Préstamo #${loan.id_prestamo || loan.loan_id}</span><span>${loan.telefonos || ''}</span></div>`;
    document.getElementById('pay-amount').value = cuota > 0 ? cuota : '';
    document.getElementById('pay-suggested').textContent = CURRENCY + this.fmt(cuota);
    document.getElementById('pay-balance').textContent = CURRENCY + this.fmt(saldo);
    this.navigate('payment');
  },

  async submitPayment() {
    if (!this.currentLoan) return;
    const amount = parseFloat(document.getElementById('pay-amount').value);
    if (!amount || amount <= 0) { this.toast('Ingrese un monto válido', 'error'); return; }
    const btn = document.getElementById('btn-pay');
    btn.disabled = true;
    const uuid = this.uuid();
    const payload = { loan_id: this.currentLoan.loan_id, deposit_amount: amount, local_uuid: uuid, device_uuid: this.getDeviceId(), latitude: '0', longitude: '0' };
    try {
      const pos = await this.getGPS();
      payload.latitude = pos.coords.latitude;
      payload.longitude = pos.coords.longitude;
    } catch (e) {}
    try {
      if (navigator.onLine) {
        const data = await this.api('/payments', 'POST', payload);
        if (data.estado === 1) {
          this.toast(`Cobro de ${CURRENCY}${this.fmt(amount)} registrado ✓`, 'success');
          // Refrescar cache de recibos
          const rd = await this.api('/receipts/today');
          if (rd.estado === 1) {
            const local = JSON.parse(localStorage.getItem('receiptsToday') || '[]').filter(r => r._local);
            localStorage.setItem('receiptsToday', JSON.stringify([...(rd.datos || []), ...local]));
          }
          this.navigate('receipts');
        } else {
          this.toast(data.datos || data.error || 'Error al registrar cobro', 'error');
        }
      } else {
        this.queueOffline({ type: 'payment', payload, timestamp: Date.now() });
        this._addLocalReceipt(uuid, amount);
        this.toast(`Cobro offline guardado ✓ Se sincronizará al tener internet.`, 'success');
        this.navigate('receipts');
      }
    } catch (e) {
      this.queueOffline({ type: 'payment', payload, timestamp: Date.now() });
      this._addLocalReceipt(uuid, amount);
      this.toast('Sin conexión. Cobro guardado para enviar después.', 'success');
      this.navigate('receipts');
    }
    btn.disabled = false;
  },

  _addLocalReceipt(uuid, amount) {
    const loan = this.currentLoan;
    const recs = JSON.parse(localStorage.getItem('receiptsToday') || '[]');
    recs.unshift({ id_recibo: 'LOCAL-' + uuid, customer_name: loan?.name || 'Cliente', total: amount, _local: true, _ts: Date.now() });
    localStorage.setItem('receiptsToday', JSON.stringify(recs));
    const q = JSON.parse(localStorage.getItem('syncQueue') || '[]');
    const el = document.getElementById('dash-pendientes');
    if (el) el.textContent = q.length;
  },


  // ---- RECEIPTS ----
  async loadReceipts() {
    const list = document.getElementById('receipts-list');
    const summary = document.getElementById('receipts-summary');

    const renderReceipts = (items) => {
      const total = items.reduce((s, r) => s + parseFloat(r.total || 0), 0);
      const offline = !navigator.onLine ? '<span style="font-size:11px;color:var(--warning)"> ⚠ Offline</span>' : '';
      summary.innerHTML = `<div class="card-row"><div><div class="card-label">Total cobrado hoy${offline}</div><div style="font-size:24px;font-weight:800;color:var(--accent)">${CURRENCY}${this.fmt(total)}</div></div><div style="text-align:right"><div class="card-label">Recibos</div><div style="font-size:24px;font-weight:800">${items.length}</div></div></div>`;
      if (items.length > 0) {
        list.innerHTML = items.map(r => `
          <div class="receipt-item" onclick="App.openReceiptDetail('${r.id_recibo}')" style="cursor:pointer">
            <div class="receipt-icon"><span class="material-symbols-rounded">receipt_long</span></div>
            <div class="receipt-info">
              <div class="receipt-name">${r.customer_name || 'Cliente'}</div>
              <div class="receipt-detail">Recibo #${r.id_recibo} • ${r.hora ? new Date(r.hora * 1000).toLocaleTimeString('es', {hour:'2-digit',minute:'2-digit'}) : r._local ? '📥 Offline' : ''}</div>
            </div>
            <div class="receipt-amount">${CURRENCY}${this.fmt(r.total)}</div>
          </div>`).join('');
      } else {
        list.innerHTML = '<div class="empty-state"><span class="material-symbols-rounded">receipt_long</span><p>No hay recibos hoy</p></div>';
      }
    };

    // 1. Mostrar cache local inmediatamente
    const cached = JSON.parse(localStorage.getItem('receiptsToday') || '[]');
    if (cached.length > 0) {
      renderReceipts(cached);
    } else {
      list.innerHTML = '<div class="loading-screen"><div class="spinner"></div>Cargando...</div>';
    }

    // 2. Si hay red, actualizar desde servidor
    if (navigator.onLine) {
      try {
        const data = await this.api('/receipts/today');
        if (data.estado === 1) {
          const serverItems = data.datos || [];
          // Fusionar con cobros offline locales (los que aun no se han sincronizado)
          const localItems = JSON.parse(localStorage.getItem('receiptsToday') || '[]').filter(r => r._local);
          const merged = [...serverItems, ...localItems.filter(l => !serverItems.find(s => s.id_recibo == l.id_recibo))];
          localStorage.setItem('receiptsToday', JSON.stringify(merged));
          renderReceipts(merged);
        }
      } catch(e) {
        if (cached.length === 0) {
          list.innerHTML = '<div class="empty-state"><span class="material-symbols-rounded">cloud_off</span><p>Sin conexión</p></div>';
        }
      }
    }
  },

  // ---- RECEIPT DETAIL ----
  currentReceipt: null,

  async openReceiptDetail(idRecibo) {
    const el = document.getElementById('receipt-detail-content');
    el.innerHTML = '<div class="loading-screen"><div class="spinner"></div>Cargando recibo...</div>';
    this.navigate('receipt-detail');

    // Intentar cargar desde cache local primero
    const cacheKey = 'receipt_' + idRecibo;
    const cachedReceipt = JSON.parse(localStorage.getItem(cacheKey) || 'null');

    // Si es un recibo local offline, mostrarlo directamente
    const localReceipts = JSON.parse(localStorage.getItem('receiptsToday') || '[]');
    const localEntry = localReceipts.find(r => r.id_recibo == idRecibo && r._local);
    if (localEntry) {
      this.currentReceipt = localEntry;
      this._renderReceiptTicket(el, localEntry, idRecibo);
      return;
    }

    // Si hay cache del recibo, mostrar inmediatamente
    if (cachedReceipt) {
      this.currentReceipt = cachedReceipt;
      this._renderReceiptHTML(el, cachedReceipt, idRecibo);
      if (!navigator.onLine) return; // offline: usar cache
    }

    // Si hay red, cargar del servidor
    if (navigator.onLine) {
      try {
        const data = await this.api('/receipts/' + idRecibo);
        if (data.estado !== 1) {
          if (!cachedReceipt) el.innerHTML = '<div class="empty-state"><p>Recibo no encontrado</p></div>';
          return;
        }
        // Guardar en cache local
        localStorage.setItem(cacheKey, JSON.stringify(data));
        this.currentReceipt = data;
        this._renderReceiptHTML(el, data, idRecibo);
      } catch(e) {
        if (!cachedReceipt) el.innerHTML = '<div class="empty-state"><span class="material-symbols-rounded">cloud_off</span><p>Sin conexión</p></div>';
      }
    } else if (!cachedReceipt) {
      el.innerHTML = '<div class="empty-state"><span class="material-symbols-rounded">wifi_off</span><p>Sin conexión</p><p style="font-size:12px">Este recibo no está en caché</p></div>';
    }
  },

  // Render para recibo local (offline sin datos completos)
  _renderReceiptTicket(el, entry, idRecibo) {
    const fecha = new Date().toLocaleDateString('es');
    el.innerHTML = `<div id="receipt-ticket" style="background:#fff;color:#111827;border-radius:8px;padding:12px;font-size:12px;font-family:Arial,Helvetica,sans-serif;line-height:1.4;max-width:320px;margin:0 auto">
      <div style="text-align:center;margin-bottom:6px">
        <div style="font-size:14px;font-weight:800;text-transform:uppercase">PRINS Cobranza</div>
        <div style="color:#64748b;font-size:11px">Recibo de pago</div>
        <div style="background:#fef3c7;border:1px solid #f59e0b;border-radius:4px;padding:4px 8px;margin-top:4px;font-size:11px;color:#92400e">⚠️ Pendiente de sincronizar</div>
      </div>
      <div style="border-top:1px dashed #94a3b8;margin:8px 0"></div>
      <div style="display:flex;justify-content:space-between;margin:3px 0"><span style="color:#64748b">Fecha</span><strong>${fecha}</strong></div>
      <div style="display:flex;justify-content:space-between;margin:3px 0"><span style="color:#64748b">Recibo</span><strong>#${idRecibo}</strong></div>
      <div style="border-top:1px dashed #94a3b8;margin:8px 0"></div>
      <div style="color:#64748b;font-size:11px">Cliente</div>
      <div style="font-size:13px;font-weight:800;text-transform:uppercase;margin:2px 0 4px">${entry.customer_name || 'Cliente'}</div>
      <div style="background:#ecfdf5;border:1px solid #99f6e4;border-radius:6px;padding:7px;margin:9px 0">
        <div style="display:flex;justify-content:space-between">
          <span style="color:#064e3b;font-size:15px">Total pagado</span>
          <strong style="color:#064e3b;font-size:15px">C$ ${this.fmt(entry.total)}</strong>
        </div>
      </div>
      <div style="text-align:center;margin-top:16px">
        <div style="border-top:1px solid #111827;margin:22px auto 4px;width:75%"></div>
        <div style="font-size:11px">Firma del depositante</div>
        <p style="font-size:11px;margin:8px 0 0;color:#64748b">Gracias por su pago. Se sincronizará cuando haya conexión.</p>
      </div>
    </div>`;
  },

  // Render para recibo completo (con datos del servidor)
  _renderReceiptHTML(el, data, idRecibo) {
      const opts = data.options || {};
      const ld = data.loan_detail || {};
      const items = data.items || [];
      const total = data.total || 0;
      const recibo = data.recibo || {};
      const fecha = recibo.fecha || new Date().toLocaleDateString('es');
      const cn = items[0]?.customer_name || 'Cliente';
      const sucursal = ld.sucursal || opts.company_trade_name || 'INVERSIONES PRINS';
      const gestor = ld.gestor_code || this.user?.codigo || '';
      const ciclo = ld.ciclo || '';
      const accNo = items[0]?.customer_acc_no || '';
      const cedula = items[0]?.num_identificacion || '';
      const hora = items[0]?.hora ? new Date(items[0].hora * 1000).toLocaleTimeString('es',{hour:'2-digit',minute:'2-digit'}) : '';
      const branchPhone = opts.company_mob || opts.company_tel || '';
      const totalPenalty = parseFloat(ld.total_penalty || 0);
      const grandTotal = parseFloat(total) + totalPenalty;

      el.innerHTML = `<div id="receipt-ticket" style="background:#fff;color:#111827;border-radius:8px;padding:12px;font-size:12px;font-family:Arial,Helvetica,sans-serif;line-height:1.4;max-width:320px;margin:0 auto">

        <div style="text-align:center;margin-bottom:6px">
          <div style="font-size:14px;font-weight:800;text-transform:uppercase;letter-spacing:.5px">${sucursal}</div>
          ${branchPhone ? `<div style="color:#64748b;font-size:11px">Tel. ${branchPhone}</div>` : ''}
          <div style="color:#64748b;font-size:11px">Recibo de pago</div>
        </div>

        <div style="border-top:1px dashed #94a3b8;margin:8px 0"></div>

        <div style="display:flex;justify-content:space-between;margin:3px 0"><span style="color:#64748b">Fecha</span><strong>${fecha}</strong></div>
        <div style="display:flex;justify-content:space-between;margin:3px 0"><span style="color:#64748b">Hora</span><strong>${hora}</strong></div>
        <div style="display:flex;justify-content:space-between;margin:3px 0"><span style="color:#64748b">Recibo</span><strong>${idRecibo}</strong></div>
        <div style="display:flex;justify-content:space-between;margin:3px 0"><span style="color:#64748b">Cajero/Gestor</span><strong>${gestor}</strong></div>
        <div style="display:flex;justify-content:space-between;margin:3px 0"><span style="color:#64748b">Prestamo</span><strong>${ciclo}</strong></div>

        <div style="border-top:1px dashed #94a3b8;margin:8px 0"></div>

        <div style="color:#64748b;font-size:11px">Cliente</div>
        <div style="font-size:13px;font-weight:800;text-transform:uppercase;word-break:break-word;margin:2px 0 4px">${cn}</div>
        ${accNo ? `<div style="display:flex;justify-content:space-between;margin:3px 0"><span style="color:#64748b">Cuenta</span><strong>${accNo}</strong></div>` : ''}
        ${cedula ? `<div style="display:flex;justify-content:space-between;margin:3px 0"><span style="color:#64748b">Identificacion</span><strong>${cedula}</strong></div>` : ''}

        <div style="background:#ecfdf5;border:1px solid #99f6e4;border-radius:6px;padding:7px;margin:9px 0">
          <div style="display:flex;justify-content:space-between">
            <span style="color:#064e3b;font-size:15px">Total pagado</span>
            <strong style="color:#064e3b;font-size:15px">C$ ${this.fmt(grandTotal)}</strong>
          </div>
        </div>

        <div style="display:flex;justify-content:space-between;margin:3px 0"><span style="color:#64748b">Cuota recibida</span><strong>C$ ${this.fmt(total)}</strong></div>
        ${totalPenalty > 0 ? `<div style="display:flex;justify-content:space-between;margin:3px 0"><span style="color:#64748b">Mora recibida</span><strong>C$ ${this.fmt(totalPenalty)}</strong></div>` : ''}

        <div style="border-top:1px dashed #94a3b8;margin:8px 0"></div>

        <div style="display:flex;justify-content:space-between;margin:3px 0"><span style="color:#64748b">Saldo anterior</span><strong>C$ ${this.fmt(ld.saldo_anterior||0)}</strong></div>
        <div style="display:flex;justify-content:space-between;margin:3px 0"><span style="color:#64748b">Saldo actual</span><strong>C$ ${this.fmt(ld.saldo_actual||0)}</strong></div>
        <div style="display:flex;justify-content:space-between;margin:3px 0"><span style="color:#64748b">Saldo pendiente</span><strong>C$ ${this.fmt(ld.saldo_pendiente||0)}</strong></div>
        <div style="display:flex;justify-content:space-between;margin:3px 0"><span style="color:#64748b">Dias atraso</span><strong>${ld.dias_atraso||0}</strong></div>
        <div style="display:flex;justify-content:space-between;margin:3px 0"><span style="color:#64748b">Cuotas atrasadas</span><strong>${this.fmt(ld.cuotas_atrasadas||0)}</strong></div>

        <div style="border-top:1px dashed #94a3b8;margin:8px 0"></div>

        <div style="display:flex;justify-content:space-between;margin:3px 0"><span style="color:#64748b">Desembolso</span><strong>${ld.fecha_desembolso||'-'}</strong></div>
        <div style="display:flex;justify-content:space-between;margin:3px 0"><span style="color:#64748b">Vencimiento</span><strong>${ld.fecha_vencimiento||'-'}</strong></div>
        <div style="display:flex;justify-content:space-between;margin:3px 0"><span style="color:#64748b">Monto desemb.</span><strong>C$ ${this.fmt(ld.monto_desembolsado||0)}</strong></div>

        <div style="text-align:center;margin-top:16px">
          <div style="border-top:1px solid #111827;margin:22px auto 4px;width:75%"></div>
          <div style="font-size:11px">Firma del depositante</div>
          <p style="font-size:11px;margin:8px 0 0;color:#64748b">Gracias por su pago. Agradecemos mantener su cuenta al dia.</p>
        </div>
      </div>`;
  },

  _buildPrintHTML() {
    if (!this.currentReceipt) return '';
    const ticket = document.getElementById('receipt-ticket');
    return ticket ? ticket.outerHTML : '';
  },

  printReceipt() {
    const html = this._buildPrintHTML();
    if (!html) { this.toast('No hay recibo cargado', 'error'); return; }
    document.getElementById('print-area').innerHTML = html;
    window.print();
  },

  downloadReceiptPDF() {
    const html = this._buildPrintHTML();
    if (!html) { this.toast('No hay recibo cargado', 'error'); return; }
    const fullHTML = `<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Recibo</title><style>body{margin:0;padding:16px;font-family:Arial,sans-serif;font-size:12px}</style></head><body>${html}</body></html>`;
    const w = window.open('', '_blank');
    if (w) { w.document.write(fullHTML); w.document.close(); w.focus(); setTimeout(() => w.print(), 500); }
    else { this.toast('Habilite ventanas emergentes', 'error'); }
  },

  async shareReceiptWhatsApp() {
    const ticket = document.getElementById('receipt-ticket');
    if (!ticket) { this.toast('No hay recibo cargado', 'error'); return; }
    this.toast('Generando imagen...', 'success');
    try {
      const canvas = await html2canvas(ticket, { scale: 2, backgroundColor: '#ffffff', useCORS: true });
      canvas.toBlob(async (blob) => {
        if (navigator.share && blob) {
          const file = new File([blob], 'recibo.png', { type: 'image/png' });
          try {
            await navigator.share({ title: 'Recibo de Pago', files: [file] });
            return;
          } catch(e) { /* fallback below */ }
        }
        // Fallback: download + open WhatsApp
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url; a.download = 'recibo_' + (this.currentReceipt?.recibo?.id || '') + '.png';
        a.click(); URL.revokeObjectURL(url);
        this.toast('Imagen descargada. Adjúntela en WhatsApp', 'success');
        setTimeout(() => window.open('https://wa.me/', '_blank'), 800);
      }, 'image/png');
    } catch(e) {
      this.toast('Error al generar imagen', 'error');
    }
  },

  // ---- EXPENSES ----
  async submitExpense() {
    const amount = parseFloat(document.getElementById('exp-amount').value);
    const concept = document.getElementById('exp-concept').value.trim();
    const category = document.getElementById('exp-category').value;
    if (!amount || amount <= 0) { this.toast('Ingrese un monto', 'error'); return; }
    if (!concept) { this.toast('Ingrese un concepto', 'error'); return; }
    const uuid = this.uuid();
    const payload = { amount, concept, category, local_uuid: uuid, device_uuid: this.getDeviceId(), latitude: '0', longitude: '0' };
    try { const pos = await this.getGPS(); payload.latitude = pos.coords.latitude; payload.longitude = pos.coords.longitude; } catch(e){}
    try {
      if (navigator.onLine) {
        const data = await this.api('/expenses', 'POST', payload);
        if (data.estado === 1) {
          this.toast('Gasto registrado ✓', 'success');
          document.getElementById('exp-amount').value = '';
          document.getElementById('exp-concept').value = '';
          this.loadExpenses();
        } else { this.toast(data.error || 'Error', 'error'); }
      } else {
        this.queueOffline({ type: 'expense', payload, timestamp: Date.now() });
        // Crear entrada local para ver offline
        const exps = JSON.parse(localStorage.getItem('expensesToday') || '[]');
        exps.unshift({ id: 'LOCAL-'+uuid, concept, category, amount, _local: true });
        localStorage.setItem('expensesToday', JSON.stringify(exps));
        this.toast('Gasto guardado offline ✓', 'success');
        document.getElementById('exp-amount').value = '';
        document.getElementById('exp-concept').value = '';
        this.loadExpenses();
      }
    } catch (e) {
      this.queueOffline({ type: 'expense', payload, timestamp: Date.now() });
      this.toast('Sin conexión. Gasto guardado.', 'success');
    }
  },

  async loadExpenses() {
    const el = document.getElementById('expenses-list');

    const renderExpenses = (items) => {
      this._expensesList = items;
      if (items.length === 0) {
        const offline = !navigator.onLine ? ' (offline)' : '';
        el.innerHTML = `<div class="empty-state"><span class="material-symbols-rounded">receipt</span><p>No hay gastos hoy${offline}</p></div>`;
        return;
      }
      const total = items.reduce((s, e) => s + parseFloat(e.amount || 0), 0);
      const offBadge = !navigator.onLine ? '<span style="font-size:11px;color:var(--warning)"> ⚠ Offline</span>' : '';
      el.innerHTML = `<div class="card" style="cursor:default;margin-bottom:12px"><div class="card-row"><div><div class="card-label">Total gastos hoy${offBadge}</div><div style="font-size:20px;font-weight:800;color:var(--danger)">${CURRENCY}${this.fmt(total)}</div></div><div style="text-align:right"><div class="card-label">Registros</div><div style="font-size:20px;font-weight:800">${items.length}</div></div></div></div>` +
        items.map(e => `<div class="receipt-item"><div class="receipt-icon" style="background:var(--warning-soft);color:var(--warning)"><span class="material-symbols-rounded">receipt</span></div><div class="receipt-info"><div class="receipt-name">${e.concept}</div><div class="receipt-detail">${e.category || ''}${e._local ? ' 📥 Offline' : ''}</div></div><div class="receipt-amount" style="color:var(--danger)">-${CURRENCY}${this.fmt(e.amount)}</div></div>`).join('') +
        `<div style="display:flex;gap:8px;margin-top:12px"><button class="btn btn-outline btn-sm" onclick="App.printExpenses()" style="flex:1"><span class="material-symbols-rounded">print</span> Imprimir</button><button class="btn btn-sm" onclick="App.shareExpensesWhatsApp()" style="flex:1;background:#25D366;color:#fff"><span class="material-symbols-rounded">share</span> WhatsApp</button></div>`;
    };

    // 1. Mostrar cache inmediatamente
    const cached = JSON.parse(localStorage.getItem('expensesToday') || '[]');
    renderExpenses(cached);

    // 2. Actualizar desde servidor si hay red
    if (navigator.onLine) {
      try {
        const data = await this.api('/expenses');
        if (data.estado === 1) {
          const serverItems = data.datos || [];
          const localItems = cached.filter(e => e._local);
          const merged = [...serverItems, ...localItems.filter(l => !serverItems.find(s => s.id == l.id))];
          localStorage.setItem('expensesToday', JSON.stringify(merged));
          renderExpenses(merged);
        }
      } catch(e) {}
    }
  },



  _expensesList: [],

  printExpenses() {
    if (!this._expensesList?.length) { this.toast('No hay gastos', 'error'); return; }
    const total = this._expensesList.reduce((s, e) => s + parseFloat(e.amount || 0), 0);
    const html = `<div class="print-header"><div class="print-company">INVERSIONES PRINS</div><div class="print-subtitle">Reporte de Gastos Operativos</div></div>
      <div class="print-title">GASTOS DEL DÍA — ${new Date().toLocaleDateString('es')}</div>
      <table><thead><tr><th>Concepto</th><th>Categoría</th><th style="text-align:right">Monto</th></tr></thead><tbody>
      ${this._expensesList.map(e => `<tr><td>${e.concept}</td><td>${e.category||''}</td><td style="text-align:right">C$${parseFloat(e.amount).toFixed(2)}</td></tr>`).join('')}
      </tbody></table>
      <div class="print-total">TOTAL GASTOS: C$${total.toFixed(2)}</div>
      <div class="print-footer">Gestor: ${this.user?.nombre || ''} — ${new Date().toLocaleDateString('es')}</div>`;
    document.getElementById('print-area').innerHTML = html;
    window.print();
  },

  shareExpensesWhatsApp() {
    if (!this._expensesList?.length) { this.toast('No hay gastos', 'error'); return; }
    const total = this._expensesList.reduce((s, e) => s + parseFloat(e.amount || 0), 0);
    let txt = `*INVERSIONES PRINS*\n📋 *REPORTE DE GASTOS*\n📅 ${new Date().toLocaleDateString('es')}\n👤 ${this.user?.nombre || ''}\n\n`;
    this._expensesList.forEach(e => { txt += `• ${e.concept} (${e.category||''}): C$${parseFloat(e.amount).toFixed(2)}\n`; });
    txt += `\n💰 *TOTAL: C$${total.toFixed(2)}*`;
    window.open('https://wa.me/?text=' + encodeURIComponent(txt), '_blank');
  },

  // ---- CASHBOX ----
  async loadCashbox() {
    const statusEl = document.getElementById('cashbox-status');
    const actionsEl = document.getElementById('cashbox-actions');
    const txEl = document.getElementById('cashbox-tx-list');

    const renderCashbox = (c, txList) => {
      if (!c) { statusEl.innerHTML = '<div class="empty-state"><p>Sin datos de caja</p></div>'; actionsEl.innerHTML = ''; return; }
      const isOpen = c.caja_abierta == 1 || c.caja_abierta === true;
      const offTag = !navigator.onLine ? ' <span style="font-size:11px;color:var(--warning)">⚠ Offline</span>' : '';
      statusEl.innerHTML = `<div class="card-row" style="margin-bottom:12px"><div class="card-label">Estado de Caja${offTag}</div><span class="client-badge ${isOpen ? 'badge-today' : 'badge-overdue'}">${isOpen ? 'Abierta' : 'Cerrada'}</span></div>${isOpen ? `<div class="card-row"><span class="card-label">Monto apertura</span><span class="card-value">${CURRENCY}${this.fmt(c.monto_apertura || 0)}</span></div>` : ''}`;
      if (!isOpen) {
        actionsEl.innerHTML = `<div class="form-group" style="margin-top:12px"><label class="form-label">Monto de apertura (C$)</label><input type="number" id="cashbox-open-amount" class="form-input" value="0" min="0"></div><button class="btn btn-primary" onclick="App.openCashbox()"><span class="material-symbols-rounded">lock_open</span> Abrir Caja</button>`;
      } else {
        actionsEl.innerHTML = `<button class="btn btn-danger" onclick="App.closeCashbox()" style="margin-top:12px"><span class="material-symbols-rounded">lock</span> Cerrar Caja</button>`;
      }
      if (txList && txList.length > 0) {
        txEl.innerHTML = txList.slice(0, 20).map(t => {
          const tipo = (t.tipo_transaccion || '').toUpperCase();
          const isIng = tipo.includes('INGRESO') || tipo.includes('APERTURA');
          return `<div class="receipt-item"><div class="receipt-icon" ${!isIng ? 'style="background:var(--danger-soft);color:var(--danger)"' : ''}><span class="material-symbols-rounded">${isIng ? 'arrow_downward' : 'arrow_upward'}</span></div><div class="receipt-info"><div class="receipt-name">${t.descripcion || t.tipo_transaccion || '-'}</div><div class="receipt-detail">${t.hora_transaccion || t.fecha_transaccion || ''}</div></div><div class="receipt-amount" style="color:${isIng ? 'var(--accent)' : 'var(--danger)'}">${isIng ? '+' : '-'}${CURRENCY}${this.fmt(t.monto || 0)}</div></div>`;
        }).join('');
      } else { txEl.innerHTML = '<div class="empty-state"><p>Sin movimientos</p></div>'; }
    };

    // 1. Cache local primero
    const cachedCB = JSON.parse(localStorage.getItem('cashboxData') || 'null');
    const cachedTx = JSON.parse(localStorage.getItem('cashboxTx') || '[]');
    if (cachedCB) renderCashbox(cachedCB, cachedTx);

    // 2. Red: actualizar
    if (navigator.onLine) {
      try {
        const data = await this.api('/cashbox');
        if (data.estado === 1) {
          const c = data.datos || data;
          localStorage.setItem('cashboxData', JSON.stringify(c));
          const txData = await this.api('/cashbox/transactions');
          const txList = (txData.estado === 1 && txData.datos) ? txData.datos : [];
          localStorage.setItem('cashboxTx', JSON.stringify(txList));
          renderCashbox(c, txList);
        }
      } catch(e) {
        if (!cachedCB) { statusEl.innerHTML = '<div class="empty-state"><span class="material-symbols-rounded">cloud_off</span><p>Sin conexión</p></div>'; actionsEl.innerHTML = ''; }
      }
    } else if (!cachedCB) {
      statusEl.innerHTML = '<div class="empty-state"><span class="material-symbols-rounded">wifi_off</span><p>Sin conexión</p><p style="font-size:12px">Carga la caja con internet primero</p></div>';
      actionsEl.innerHTML = '';
    }
  },

  async openCashbox() {
    const monto = document.getElementById('cashbox-open-amount')?.value || 0;
    try {
      const data = await this.api('/cashbox/open', 'POST', { monto, monto_dolar: 0 });
      if (data.estado === 1) { this.toast('Caja abierta ✓', 'success'); this.loadCashbox(); }
      else { this.toast(data.datos || data.error || 'Error al abrir caja', 'error'); }
    } catch (e) { this.toast('Error de conexión', 'error'); }
  },

  async closeCashbox() {
    if (!confirm('¿Cerrar la caja del día?')) return;
    try {
      const data = await this.api('/cashbox/close', 'POST', { device_uuid: this.getDeviceId(), local_uuid: this.uuid() });
      if (data.estado === 1) { this.toast('Caja cerrada ✓', 'success'); this.loadCashbox(); }
      else { this.toast(data.datos || data.error || 'Error al cerrar caja', 'error'); }
    } catch (e) { this.toast('Error de conexión', 'error'); }
  },

  // ---- SYNC ----
  async syncPull() {
    try {
      const data = await this.api('/sync/pull');
      if (data.estado === 1 && data.datos) {
        localStorage.setItem('syncData', JSON.stringify(data.datos));
        localStorage.setItem('lastSync', new Date().toISOString());
      }
    } catch (e) { /* offline */ }
  },

  async syncNow() {
    this.toast('Sincronizando...', 'success');
    const queue = JSON.parse(localStorage.getItem('syncQueue') || '[]');
    const remaining = [];
    const endpointMap = { payment: '/payments', expense: '/expenses', location: '/locations', client_request: '/client_request' };
    for (const item of queue) {
      try {
        const endpoint = endpointMap[item.type] || '/sync/push';
        const data = await this.api(endpoint, 'POST', item.payload);
        if (data.estado !== 1) remaining.push(item);
      } catch (e) { remaining.push(item); }
    }
    localStorage.setItem('syncQueue', JSON.stringify(remaining));
    // Limpiar entradas locales de caches si se sincronizaron
    if (remaining.length < queue.length) {
      const cleanLocal = (key) => {
        const items = JSON.parse(localStorage.getItem(key) || '[]');
        localStorage.setItem(key, JSON.stringify(items.filter(i => !i._local)));
      };
      cleanLocal('receiptsToday');
      cleanLocal('expensesToday');
    }
    // Pull fresh data
    await this.syncPull();
    await this.loadPortfolio();
    this.loadDashboard();
    this.loadReceipts();
    this.loadExpenses();
    this.loadCashbox();
    const synced = queue.length - remaining.length;
    if (synced > 0) this.toast(`${synced} operaciones sincronizadas ✓`, 'success');
    else if (queue.length === 0) this.toast('Todo sincronizado ✓', 'success');
    else this.toast(`${remaining.length} pendientes (sin conexión)`, 'error');
  },

  queueOffline(item) {
    const queue = JSON.parse(localStorage.getItem('syncQueue') || '[]');
    queue.push(item);
    localStorage.setItem('syncQueue', JSON.stringify(queue));
    document.getElementById('dash-pendientes').textContent = queue.length;
  },

  // ---- UTILITIES ----
  fmt(n) { return parseFloat(n || 0).toLocaleString('es-HN', { minimumFractionDigits: 2, maximumFractionDigits: 2 }); },
  uuid() { return 'xxxx-xxxx-xxxx'.replace(/x/g, () => Math.floor(Math.random() * 16).toString(16)); },
  getDeviceId() {
    let id = localStorage.getItem('deviceId');
    if (!id) { id = 'PWA-' + this.uuid(); localStorage.setItem('deviceId', id); }
    return id;
  },
  getGPS() {
    return new Promise((resolve, reject) => {
      if (!navigator.geolocation) return reject('No GPS');
      navigator.geolocation.getCurrentPosition(resolve, reject, { timeout: 5000, maximumAge: 30000 });
    });
  },

  toast(msg, type = 'success') {
    const c = document.getElementById('toast-container');
    const t = document.createElement('div');
    t.className = 'toast ' + type;
    t.innerHTML = `<span class="material-symbols-rounded">${type === 'success' ? 'check_circle' : 'error'}</span>${msg}`;
    c.appendChild(t);
    setTimeout(() => { t.style.opacity = '0'; t.style.transform = 'translateY(16px)'; setTimeout(() => t.remove(), 300); }, 3000);
  },

  closeModal() { document.getElementById('modal-overlay').classList.remove('show'); },
  openModal(html) { document.getElementById('modal-body').innerHTML = html; document.getElementById('modal-overlay').classList.add('show'); },

  // ---- CLIENT DETAIL ----
  async openClientDetail(loanId) {
    const loan = this.portfolio.find(l => l.loan_id == loanId);
    if (!loan) return;
    this.currentLoan = loan;
    const el = document.getElementById('client-detail-content');
    el.innerHTML = '<div class="loading-screen"><div class="spinner"></div>Cargando...</div>';
    this.navigate('client-detail');
    try {
      const data = await this.api('/customer/' + (loan.customer_id || loan.loan_id));
      const c = (data.estado === 1) ? (data.datos || loan) : loan;
      const saldo = parseFloat(loan.saldo) || 0;
      const cuota = parseFloat(loan.cuota) || 0;
      el.innerHTML = `
        <div class="card" style="cursor:default">
          <div class="client-name" style="font-size:18px;margin-bottom:8px">${loan.name}</div>
          <div class="client-meta"><span>📞 ${loan.telefonos || 'Sin teléfono'}</span></div>
          <div class="client-meta" style="margin-top:4px"><span>📍 ${c.customer_address || c.direccion || 'Sin dirección'}</span></div>
        </div>
        <div class="card" style="cursor:default;margin-top:12px">
          <div class="section-title" style="margin:0 0 8px">Préstamo #${loan.id_prestamo || loan.loan_id}</div>
          <div class="card-row"><span class="card-label">Cuota</span><span class="card-value">${CURRENCY}${this.fmt(cuota)}</span></div>
          <div class="card-row"><span class="card-label">Saldo</span><span class="card-value">${CURRENCY}${this.fmt(saldo)}</span></div>
          <div class="card-row"><span class="card-label">No. Cuenta</span><span class="card-value">${loan.customer_acc_no || '-'}</span></div>
          <div class="card-row"><span class="card-label">Estado</span><span>${loan.vencido > 0 ? '<span class="client-badge badge-overdue">Vencido</span>' : '<span class="client-badge badge-today">Al día</span>'}</span></div>
        </div>
        <div style="display:flex;gap:8px;margin-top:12px">
          <button class="btn btn-primary" style="flex:1" onclick="App.openPayment(${loan.loan_id})">
            <span class="material-symbols-rounded">payments</span> Cobrar
          </button>
          <button class="btn btn-outline" style="flex:1" onclick="App.openStatement(${loan.loan_id})">
            <span class="material-symbols-rounded">description</span> Edo. Cuenta
          </button>
        </div>`;
    } catch(e) {
      el.innerHTML = `<div class="card" style="cursor:default"><div class="client-name">${loan.name}</div><p>${loan.telefonos||''}</p></div>
        <button class="btn btn-primary" style="margin-top:12px" onclick="App.openPayment(${loan.loan_id})"><span class="material-symbols-rounded">payments</span> Registrar Cobro</button>`;
    }
  },

  // ---- CLIENT REQUEST ----
  async submitClientRequest() {
    const nombre = document.getElementById('cr-nombre').value.trim();
    if (!nombre) { this.toast('Nombre completo requerido', 'error'); return; }
    const cedVal = document.getElementById('cr-cedula').value.trim();
    if (!cedVal) { this.toast('No. de cédula/identificación requerido', 'error'); return; }
    const btn = document.getElementById('btn-cr-submit');
    btn.disabled = true; btn.innerHTML = '<div class="spinner"></div> Enviando...';
    const uuid = this.uuid();
    const payload = {
      nombre_completo: nombre,
      cedula: document.getElementById('cr-cedula').value.trim(),
      telefono: document.getElementById('cr-telefono').value.trim(),
      direccion_domicilio: document.getElementById('cr-direccion').value.trim(),
      nombre_negocio: document.getElementById('cr-negocio').value.trim(),
      tipo_negocio: document.getElementById('cr-tipo-negocio').value,
      direccion_negocio: document.getElementById('cr-dir-negocio').value.trim(),
      monto_solicitado: document.getElementById('cr-monto').value || 0,
      plazo_sugerido: document.getElementById('cr-plazo').value || 0,
      frecuencia_sugerida: document.getElementById('cr-frecuencia').value,
      observaciones: document.getElementById('cr-observaciones').value.trim(),
      device_uuid: this.getDeviceId(), local_uuid: uuid, latitude: '0', longitude: '0'
    };
    try { const pos = await this.getGPS(); payload.latitude = pos.coords.latitude; payload.longitude = pos.coords.longitude; } catch(e){}
    try {
      const data = await this.api('/client_request', 'POST', payload);
      if (data.estado === 1) {
        const reqId = data.id;
        // Upload photos
        const fotoCedula = document.getElementById('cr-foto-cedula').files[0];
        const fotoNegocio = document.getElementById('cr-foto-negocio').files[0];
        if (fotoCedula) { const fd = new FormData(); fd.append('photo', fotoCedula); fd.append('photo_type', 'cedula'); await this.apiRaw('/client_request/upload/' + reqId, 'POST', fd); }
        if (fotoNegocio) { const fd = new FormData(); fd.append('photo', fotoNegocio); fd.append('photo_type', 'negocio'); await this.apiRaw('/client_request/upload/' + reqId, 'POST', fd); }
        this.toast('Solicitud enviada a Comité ✓', 'success');
        // Clear form
        ['cr-nombre','cr-cedula','cr-telefono','cr-direccion','cr-negocio','cr-dir-negocio','cr-monto','cr-plazo','cr-observaciones'].forEach(id => { const e = document.getElementById(id); if(e) e.value = ''; });
        document.getElementById('cr-foto-cedula').value = '';
        document.getElementById('cr-foto-negocio').value = '';
        this.loadClientRequests();
      } else { this.toast(data.datos || 'Error al enviar', 'error'); }
    } catch(e) {
      this.queueOffline({ type: 'client_request', payload, timestamp: Date.now() });
      this.toast('Sin conexión. Solicitud guardada offline.', 'success');
    }
    btn.disabled = false; btn.innerHTML = '<span class="material-symbols-rounded">send</span> Enviar Solicitud';
  },

  async apiRaw(endpoint, method, body) {
    const opts = { method, headers: {} };
    if (this.token) opts.headers['Authorization'] = this.token;
    opts.body = body;
    const r = await fetch(API_BASE + endpoint, opts);
    return r.json();
  },

  async loadClientRequests() {
    const el = document.getElementById('cr-list');
    if (!el) return;
    const statusMap = { pendiente: '🟡 Pendiente', aprobada: '🟢 Aprobada', rechazada: '🔴 Rechazada', procesada: '✅ Procesada' };
    const renderReqs = (items) => {
      if (items.length > 0) {
        el.innerHTML = items.slice(0, 15).map(r => `<div class="receipt-item"><div class="receipt-icon" style="background:rgba(167,139,250,0.15);color:#a78bfa"><span class="material-symbols-rounded">person</span></div><div class="receipt-info"><div class="receipt-name">${r.nombre_completo}</div><div class="receipt-detail">${r.telefono || ''} • ${CURRENCY}${this.fmt(r.monto_solicitado)}</div></div><div style="font-size:12px;text-align:right">${statusMap[r.status] || r.status || '📥 Offline'}</div></div>`).join('');
      } else {
        el.innerHTML = '<div class="empty-state"><span class="material-symbols-rounded">person_add</span><p>No hay solicitudes</p></div>';
      }
    };
    // 1. Cache local
    const cached = JSON.parse(localStorage.getItem('clientRequests') || '[]');
    renderReqs(cached);
    // 2. Red
    if (navigator.onLine) {
      try {
        const data = await this.api('/client_requests');
        if (data.estado === 1) {
          localStorage.setItem('clientRequests', JSON.stringify(data.datos || []));
          renderReqs(data.datos || []);
        }
      } catch(e) {}
    }
  },

  // ---- ROUTE ----
  async loadRoute() {
    const el = document.getElementById('route-list');
    if (!el) return;
    const renderRoute = (items) => {
      if (items.length === 0) { el.innerHTML = '<div class="empty-state"><span class="material-symbols-rounded">route</span><p>Sin ruta programada</p></div>'; return; }
      el.innerHTML = items.map((c, i) => `<div class="receipt-item" onclick="App.openClientDetail(${c.loan_id || c.id})" style="cursor:pointer"><div class="receipt-icon" style="background:linear-gradient(135deg,#6366f1,#8b5cf6);color:#fff;font-weight:800;font-size:14px">${i+1}</div><div class="receipt-info"><div class="receipt-name">${c.name || c.customer_name || 'Cliente'}</div><div class="receipt-detail">${c.direccion || c.customer_address || ''}</div></div><div style="text-align:right"><div class="receipt-amount">${CURRENCY}${this.fmt(c.cuota || c.emi_amount || 0)}</div><div style="font-size:11px;color:${c.vencido > 0 ? 'var(--danger)' : 'var(--accent)'}">${c.vencido > 0 ? c.vencido+' días' : 'Al día'}</div></div></div>`).join('');
    };
    // Cache first
    const cached = this.portfolio.length > 0 ? this.portfolio : JSON.parse(localStorage.getItem('portfolio') || '[]');
    renderRoute(cached);
    // Fetch route order from server
    if (navigator.onLine) {
      try {
        const data = await this.api('/route');
        if (data.estado === 1 && data.datos?.length > 0) {
          const ordered = data.datos.map(r => cached.find(c => c.loan_id == r.loan_id)).filter(Boolean);
          if (ordered.length > 0) renderRoute(ordered);
        }
      } catch(e) {}
    }
  },

  // ---- SCHEDULED TODAY ----
  async loadScheduled() {
    const el = document.getElementById('scheduled-list');
    if (!el) return;
    const renderSch = (items) => {
      if (items.length === 0) { el.innerHTML = '<div class="empty-state"><span class="material-symbols-rounded">event</span><p>No hay cobros programados hoy</p></div>'; return; }
      const total = items.reduce((s, c) => s + parseFloat(c.cuota || c.emi_amount || 0), 0);
      el.innerHTML = `<div class="card" style="cursor:default;margin-bottom:12px"><div class="card-row"><div><div class="card-label">Cobros programados hoy</div><div style="font-size:20px;font-weight:800">${items.length} clientes</div></div><div style="text-align:right"><div class="card-label">Total esperado</div><div style="font-size:20px;font-weight:800;color:var(--accent)">${CURRENCY}${this.fmt(total)}</div></div></div></div>` +
        items.map(c => `<div class="receipt-item" onclick="App.openClientDetail(${c.loan_id || c.id})" style="cursor:pointer"><div class="receipt-icon ${c.vencido > 0 ? '' : ''}" style="background:${c.vencido > 0 ? 'var(--danger-soft)' : 'var(--accent-soft)'};color:${c.vencido > 0 ? 'var(--danger)' : 'var(--accent)'}"><span class="material-symbols-rounded">${c.vencido > 0 ? 'warning' : 'event_available'}</span></div><div class="receipt-info"><div class="receipt-name">${c.name || c.customer_name}</div><div class="receipt-detail">${c.telefonos || ''}</div></div><div style="text-align:right"><div class="receipt-amount">${CURRENCY}${this.fmt(c.cuota || c.emi_amount || 0)}</div></div></div>`).join('');
    };
    // Cobros del día = cartera con pago para hoy
    const portfolio = this.portfolio.length > 0 ? this.portfolio : JSON.parse(localStorage.getItem('portfolio') || '[]');
    const today = new Date().toISOString().split('T')[0];
    // Filtrar clientes con pago para hoy o vencido
    const scheduled = portfolio.filter(c => {
      if (c.vencido > 0) return true; // vencidos siempre
      if (c.next_payment_date) {
        const npd = new Date(c.next_payment_date * 1000).toISOString().split('T')[0];
        return npd <= today;
      }
      return true; // si no tiene fecha, mostrar
    });
    renderSch(scheduled);
  },

  // ---- STATEMENT ----
  async openStatement(loanId) {
    loanId = parseInt(loanId, 10);

    if (!loanId || isNaN(loanId)) {
      const el = document.getElementById('statement-content');
      if (el) {
        el.innerHTML = `
          <div class="empty-state">
            <span class="material-symbols-rounded">error</span>
            <p>No se pudo identificar el préstamo. Actualiza la cartera y vuelve a intentar.</p>
          </div>
        `;
      }
      return;
    }
    const el = document.getElementById('statement-content');
    if (!el) return;
    el.innerHTML = '<div class="loading-screen"><div class="spinner"></div>Cargando estado de cuenta...</div>';
    this.navigate('statement');

    const renderStatement = (d) => {
      const payments = d.payments || [];
      const loan = d.loan || {};
      const customer = d.customer || {};
      const saldo = loan.saldo || (loan.total_a_pagar - loan.paid_amount) || 0;
      const pctPaid = loan.total_a_pagar > 0 ? Math.min(100, Math.round((loan.paid_amount / loan.total_a_pagar) * 100)) : 0;
      const freqMap = {'1':'Diario','7':'Semanal','15':'Quincenal','30':'Mensual'};
      const freq = freqMap[loan.frecuencia] || loan.frecuencia || '-';

      el.innerHTML = `
        <div id="statement-printable">
          <!-- Header -->
          <div class="card" style="cursor:default;background:linear-gradient(135deg,#0f766e,#059669);margin-bottom:12px">
            <div style="text-align:center;color:#fff">
              <div style="font-weight:800;font-size:18px;margin-bottom:2px">INVERSIONES PRINS</div>
              <div style="font-size:12px;opacity:.8">ESTADO DE CUENTA</div>
            </div>
          </div>

          <!-- Info cliente -->
          <div class="card" style="cursor:default">
            <div class="client-name" style="font-size:16px;margin-bottom:8px">${customer.customer_name || 'Cliente'}</div>
            <div class="card-row"><span class="card-label">No. Cuenta</span><span class="card-value">${loan.customer_acc_no || '-'}</span></div>
            <div class="card-row"><span class="card-label">Teléfono</span><span class="card-value">${customer.customer_mobile || '-'}</span></div>
            <div class="card-row"><span class="card-label">Dirección</span><span class="card-value" style="font-size:12px;max-width:60%;text-align:right">${customer.customer_address || '-'}</span></div>
          </div>

          <!-- Info préstamo -->
          <div class="card" style="cursor:default">
            <div class="section-title" style="margin:0 0 8px">Préstamo #${loan.loan_id || loanId}</div>
            <div class="card-row"><span class="card-label">Monto desembolsado</span><span class="card-value">${CURRENCY}${this.fmt(loan.loan_amount || 0)}</span></div>
            <div class="card-row"><span class="card-label">Total a pagar</span><span class="card-value">${CURRENCY}${this.fmt(loan.total_a_pagar || 0)}</span></div>
            <div class="card-row"><span class="card-label">Cuota</span><span class="card-value">${CURRENCY}${this.fmt(loan.emi_amount || 0)} ${freq}</span></div>
            <div class="card-row"><span class="card-label">Interés</span><span class="card-value">${loan.interest_rate || 0}%</span></div>
            <div class="card-row"><span class="card-label">Plazo</span><span class="card-value">${loan.time_periods || '-'} meses</span></div>
            <div class="card-row"><span class="card-label">Fecha desembolso</span><span class="card-value">${loan.fecha_desembolso || '-'}</span></div>
            <div class="divider" style="margin:10px 0"></div>
            <div class="card-row"><span class="card-label" style="font-weight:700">Total pagado</span><span class="card-value" style="color:var(--accent);font-size:18px;font-weight:800">${CURRENCY}${this.fmt(loan.paid_amount || 0)}</span></div>
            <div class="card-row"><span class="card-label" style="font-weight:700">Saldo pendiente</span><span class="card-value" style="color:var(--danger);font-size:18px;font-weight:800">${CURRENCY}${this.fmt(saldo)}</span></div>
            <!-- Progress bar -->
            <div style="margin-top:10px;background:var(--surface);border-radius:8px;height:8px;overflow:hidden">
              <div style="width:${pctPaid}%;height:100%;background:linear-gradient(90deg,var(--accent),#06d6a0);border-radius:8px;transition:width .5s"></div>
            </div>
            <div style="text-align:center;font-size:11px;color:var(--text-muted);margin-top:4px">${pctPaid}% pagado • ${d.num_pagos || payments.length} abonos</div>
          </div>

          <!-- Historial de pagos -->
          <div class="section-title" style="margin:16px 0 8px">Historial de Abonos (${payments.length})</div>
          ${payments.length > 0 ? payments.map((p, i) => `
            <div class="receipt-item">
              <div class="receipt-icon" style="background:var(--accent-soft);color:var(--accent);font-weight:800;font-size:12px">${i + 1}</div>
              <div class="receipt-info">
                <div class="receipt-name">Recibo #${p.id_recibo || p.payment_id}</div>
                <div class="receipt-detail">${p.fecha || ''} ${p.hora || ''}</div>
              </div>
              <div class="receipt-amount" style="color:var(--accent)">${CURRENCY}${this.fmt(p.amount || 0)}</div>
            </div>`).join('') : '<div class="empty-state"><span class="material-symbols-rounded">receipt_long</span><p>Sin abonos registrados</p></div>'}
        </div>

        <!-- Botones de acción -->
        <div style="display:flex;gap:8px;margin-top:16px">
          <button class="btn btn-primary btn-sm" onclick="App.printStatement()" style="flex:1">
            <span class="material-symbols-rounded">print</span> Imprimir
          </button>
          <button class="btn btn-sm" onclick="App.shareStatementWhatsApp(${loanId})" style="flex:1;background:#25D366;color:#fff">
            <span class="material-symbols-rounded">share</span> WhatsApp
          </button>
        </div>`;
      localStorage.setItem('statement_' + loanId, JSON.stringify(d));
    };

    try {
      const data = await this.api('/statement/' + loanId);
      if (data.estado === 1) {
        renderStatement(data.datos);
      } else {
        el.innerHTML = '<div class="empty-state"><span class="material-symbols-rounded">error</span><p>' + (data.datos || 'No se pudo cargar') + '</p></div>';
      }
    } catch(e) {
      const cached = JSON.parse(localStorage.getItem('statement_' + loanId) || 'null');
      if (cached) {
        renderStatement(cached);
        el.insertAdjacentHTML('afterbegin', '<div style="background:var(--warning-soft);color:var(--warning);padding:8px 12px;border-radius:8px;font-size:12px;margin-bottom:8px;text-align:center">⚠ Modo offline — datos guardados</div>');
      } else {
        el.innerHTML = '<div class="empty-state"><span class="material-symbols-rounded">cloud_off</span><p>Sin conexión y sin datos guardados</p></div>';
      }
    }
  },

  printStatement() {
    const content = document.getElementById('statement-printable');
    if (!content) return;
    const printArea = document.getElementById('print-area');
    printArea.innerHTML = `<div class="print-header"><div class="print-company">INVERSIONES PRINS</div><div class="print-subtitle">ESTADO DE CUENTA</div></div>` + content.innerHTML;
    printArea.style.display = 'block';
    window.print();
    setTimeout(() => { printArea.style.display = 'none'; }, 1000);
  },

  shareStatementWhatsApp(loanId) {
    const cached = JSON.parse(localStorage.getItem('statement_' + loanId) || 'null');
    if (!cached) { this.toast('Sin datos para compartir', 'error'); return; }
    const loan = cached.loan || {};
    const customer = cached.customer || {};
    const payments = cached.payments || [];
    const saldo = loan.saldo || (loan.total_a_pagar - loan.paid_amount) || 0;
    let txt = `*INVERSIONES PRINS*\n📋 *ESTADO DE CUENTA*\n\n👤 *${customer.customer_name || 'Cliente'}*\n📱 ${customer.customer_mobile || ''}\n\n💳 Préstamo #${loan.loan_id || loanId}\n📅 Desembolso: ${loan.fecha_desembolso || '-'}\n💰 Monto: ${CURRENCY}${this.fmt(loan.loan_amount || 0)}\n📊 Total a pagar: ${CURRENCY}${this.fmt(loan.total_a_pagar || 0)}\n✅ Pagado: ${CURRENCY}${this.fmt(loan.paid_amount || 0)}\n⚠️ Saldo: ${CURRENCY}${this.fmt(saldo)}\n📝 Cuota: ${CURRENCY}${this.fmt(loan.emi_amount || 0)}\n\n*Últimos ${Math.min(10, payments.length)} abonos:*\n`;
    payments.slice(0, 10).forEach((p, i) => { txt += `${i+1}. ${p.fecha || '-'}: ${CURRENCY}${this.fmt(p.amount || 0)}\n`; });
    txt += `\n_Generado ${new Date().toLocaleDateString('es')}_`;
    window.open('https://wa.me/?text=' + encodeURIComponent(txt), '_blank');
  }
};

// Boot
document.addEventListener('DOMContentLoaded', () => App.init());
// Enter key on login
document.addEventListener('keydown', e => { if (e.key === 'Enter' && document.getElementById('login-screen').style.display !== 'none') App.login(); });
