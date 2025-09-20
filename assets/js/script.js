document.addEventListener('DOMContentLoaded', () => {
    const carGrid = document.getElementById('carGrid');
    const filterButtons = document.querySelectorAll('.filter-btn');

    async function loadCars() {
        try {
            const res = await fetch('/rental-mobil/api/mobil.php');
            if (!res.ok) throw new Error('Network response was not ok');
            const json = await res.json();
            const cars = json.data || [];
            renderCars(cars);
        } catch (err) {
            carGrid.innerHTML = '<p class="text-error">Gagal memuat katalog mobil.</p>';
            console.error(err);
        }
    }

    function renderCars(cars) {
        if (!cars.length) {
            carGrid.innerHTML = '<p class="text-center">Tidak ada mobil tersedia saat ini.</p>';
            return;
        }

    carGrid.innerHTML = cars.map(car => {
            const harga = car.harga_per_hari ? `Rp ${Number(car.harga_per_hari).toLocaleString()}/hari` : '-';
            const stok = car.stok ? `${car.stok} unit` : 'Habis';
            const waText = encodeURIComponent(`Halo, saya mau sewa ${car.nama} (${car.jenis}). Apakah tersedia?`);
            const waUrl = `https://wa.me/6281993371188?text=${waText}`;
            const gambar = car.gambar ? car.gambar.replace(/^(\.\.\/)?/, '/rental-mobil/') : '/rental-mobil/assets/images/placeholder-car.png';

            return `
                <div class="scene">
                    <div class="car-card card-3d" data-type="${car.jenis}">
                        <div class="car-image card-layer">
                            <img src="${gambar}" alt="${escapeHtml(car.nama)}" loading="lazy">
                        </div>
                        <div class="car-content card-layer">
                            <h3 class="car-name">${escapeHtml(car.nama)}</h3>
                            <p class="car-type">${escapeHtml(car.jenis)}</p>
                            <p class="car-price">${harga}</p>
                            <p class="car-stock"><span class="stock-indicator ${car.stok > 0 ? 'available' : 'unavailable'}"></span><span class="stock-text">${stok}</span></p>
                            <p class="car-desc">${escapeHtml(car.deskripsi || '')}</p>
                            <div class="car-actions">
                                <a href="${waUrl}" target="_blank" class="btn-whatsapp" aria-label="Booking via WhatsApp">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                        <path d="M20.52 3.48A11.93 11.93 0 0012 0C5.373 0 .02 5.354.02 12c0 2.115.552 4.182 1.6 6.02L0 24l6.207-1.623A11.947 11.947 0 0012 24c6.627 0 12-5.373 12-12 0-3.2-1.244-6.194-3.48-8.52z" fill="#25D366"/>
                                        <path d="M17.49 14.34c-.29-.15-1.71-.84-1.98-.94-.27-.1-.47-.15-.67.15-.2.29-.78.94-.96 1.13-.18.2-.36.22-.67.07-.31-.15-1.31-.48-2.49-1.54-.92-.82-1.54-1.83-1.72-2.14-.18-.31-.02-.48.13-.63.13-.13.29-.35.44-.52.15-.17.2-.29.31-.48.1-.2.05-.37-.02-.52-.07-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51-.17-.01-.37-.01-.57-.01s-.52.08-.79.37c-.27.29-1.03 1.01-1.03 2.46s1.05 2.86 1.2 3.06c.15.2 2.07 3.17 5.02 4.44 2.95 1.28 2.95.85 3.48.8.53-.05 1.71-.69 1.95-1.36.24-.68.24-1.26.17-1.38-.07-.12-.27-.2-.56-.35z" fill="#fff"/>
                                    </svg>
                                    Booking
                                </a>
                                <a href="#" class="btn-detail" data-id="${car.id}" data-nama="${escapeHtml(car.nama)}" data-jenis="${escapeHtml(car.jenis)}" data-harga="${escapeHtml(car.harga_per_hari)}" data-stok="${escapeHtml(car.stok)}" data-desc="${escapeHtml(car.deskripsi || '')}" data-gambar="${gambar}">Detail</a>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }).join('');
        // Attach direct click handlers to ensure dynamic elements respond
        setTimeout(()=>{
            const detailButtons = carGrid.querySelectorAll('.btn-detail');
            detailButtons.forEach(btn => {
                btn.removeEventListener('click', onDetailButtonClick);
                btn.addEventListener('click', onDetailButtonClick);
            });
        }, 30);
    }

    // helper to open detail modal from a button element
    function openDetailFromButton(detailBtn){
        if (!detailBtn) return;
        const id = detailBtn.getAttribute('data-id');
        const nama = detailBtn.getAttribute('data-nama');
        const jenis = detailBtn.getAttribute('data-jenis');
        const harga = detailBtn.getAttribute('data-harga');
        const stok = detailBtn.getAttribute('data-stok');
        const desc = detailBtn.getAttribute('data-desc');
        const gambar = detailBtn.getAttribute('data-gambar');

        const modal = document.getElementById('detailModal');
        const body = document.getElementById('detailBody');
        const title = document.getElementById('detailTitle');
        const waLink = document.getElementById('detailWhatsApp');

        if (!modal || !body || !title) return console.warn('Modal elements missing');

        title.textContent = nama || 'Detail Mobil';
        body.innerHTML = `
            <div style="display:flex;gap:1rem;align-items:flex-start;flex-wrap:wrap;">
                <div style="flex:0 0 260px;min-width:220px;">
                    <img src="${gambar}" alt="${nama}" style="width:100%;height:180px;object-fit:cover;border-radius:8px;">
                </div>
                <div style="flex:1;min-width:200px;">
                    <p><strong>Jenis:</strong> ${jenis || '-'}</p>
                    <p><strong>Harga / hari:</strong> ${harga ? 'Rp ' + Number(harga).toLocaleString() : '-'}</p>
                    <p><strong>Stok:</strong> ${stok}</p>
                    <p><strong>Deskripsi:</strong><br>${desc || '-'}</p>
                </div>
            </div>
        `;

        const phone = (window.RMConfig && window.RMConfig.whatsappNumber) ? window.RMConfig.whatsappNumber : '6281993371188';
        let template = (window.RMConfig && window.RMConfig.whatsappTemplate) ? window.RMConfig.whatsappTemplate : 'Halo, saya mau sewa {nama} ({jenis}). Apakah tersedia?';
        template = template.replace('{nama}', nama || '').replace('{jenis}', jenis || '');
        if (waLink) waLink.href = `https://wa.me/${phone}?text=${encodeURIComponent(template)}`;

        // show
        modal.classList.add('open');
        modal.style.zIndex = '99999';
        modal.style.display = 'flex';
        modal.setAttribute('aria-hidden', 'false');
        setTimeout(()=> modal.classList.add('visible'), 10);
    }

    // delegated click handler fallback
    function onDetailButtonClick(e){
        e.preventDefault();
        const btn = (e.currentTarget) ? e.currentTarget : (e.target.closest ? e.target.closest('.btn-detail') : null);
        if (!btn) return;
        openDetailFromButton(btn);
    }

    // also keep a delegated document-level listener as backup
    document.addEventListener('click', (e) => {
        const detailBtn = e.target.closest && e.target.closest('.btn-detail');
        if (detailBtn) {
            e.preventDefault();
            openDetailFromButton(detailBtn);
        }
    });

    // Close modal
    const detailClose = document.getElementById('detailClose');
    const detailCloseBtn = document.getElementById('detailCloseBtn');
    if (detailClose) detailClose.addEventListener('click', () => document.getElementById('detailModal').style.display = 'none');
    if (detailCloseBtn) detailCloseBtn.addEventListener('click', () => document.getElementById('detailModal').style.display = 'none');

    // overlay click-to-close and ESC
    (function(){
        const modal = document.getElementById('detailModal');
        if (!modal) return;
        // click outside content to close
        modal.addEventListener('click', function(e){
            if (e.target === modal) {
                modal.classList.remove('visible');
                setTimeout(()=>{ modal.style.display = 'none'; modal.classList.remove('open'); }, 240);
            }
        });
        // close buttons
        if (detailClose) detailClose.addEventListener('click', ()=>{ modal.style.display = 'none'; modal.classList.remove('open'); });
        if (detailCloseBtn) detailCloseBtn.addEventListener('click', ()=>{ modal.style.display = 'none'; modal.classList.remove('open'); });

        // ESC to close
        document.addEventListener('keydown', function(e){
            if (e.key === 'Escape' && modal.style.display === 'flex') {
                modal.style.display = 'none'; modal.classList.remove('open');
            }
        });
    })();

    function escapeHtml(text) {
        return String(text)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    // Filter functionality
    filterButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            filterButtons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            const filter = btn.getAttribute('data-filter');
            applyFilter(filter);
        });
    });

    function applyFilter(filter) {
        const cards = document.querySelectorAll('.car-card');
        cards.forEach(card => {
            const type = card.getAttribute('data-type') || '';
            if (filter === 'all' || type.toLowerCase() === filter.toLowerCase()) {
                card.style.display = '';
            } else {
                card.style.display = 'none';
            }
        });
    }

    loadCars();
});

// header scroll behavior (separate scope)
document.addEventListener('DOMContentLoaded', function(){
    const header = document.querySelector('.header');
    const navLinks = document.querySelectorAll('.nav-link');
    function onScroll(){
        if (!header) return;
        if (window.scrollY > 40) header.classList.add('scrolled'); else header.classList.remove('scrolled');
    }
    window.addEventListener('scroll', onScroll);
    onScroll();
    // nav link active state
    navLinks.forEach(link => link.addEventListener('click', ()=>{ navLinks.forEach(l=>l.classList.remove('active')); link.classList.add('active'); }));
});
