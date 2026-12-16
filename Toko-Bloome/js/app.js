/* ==========================================================
   Bloomé Bags — logika toko tas
   Data toko, akun, dan pesanan disimpan di PostgreSQL lewat PHP (folder api/).
   Keranjang belanja tetap disimpan di browser (localStorage).
   Akun admin  : admin@bloome.com / admin123
   Akun contoh : dewi@mail.com / dewi123
   ========================================================== */
const K={u:'tb_users',p:'tb_products',o:'tb_orders',s:'tb_session',k:'tb_kategori',c:'tb_cart_'};
const WARNA={'Pink Dusty':'#d9a9a6','Krem':'#efe0c8','Putih':'#ffffff','Cokelat Susu':'#b89b86','Sage':'#a9b8a0','Hitam':'#3b3333','Nude':'#d8b8a4','Emas':'#d9c39a','Silver':'#c7ccd1'};

/* ---------- utilitas ---------- */
/* data dari PostgreSQL (diisi PHP lewat includes/navbar.php) */
const BOOT=window.__BOOT||{users:[],produk:[],kategori:[],pesanan:[],sesi:null};
const MEM={[K.u]:BOOT.users||[],[K.p]:BOOT.produk||[],[K.o]:BOOT.pesanan||[],[K.k]:BOOT.kategori||[]};
const load=(k,d)=>{
  if(k in MEM)return JSON.parse(JSON.stringify(MEM[k]));
  try{const v=JSON.parse(localStorage.getItem(k));return v===null?d:v}catch(e){return d}
};
const save=(k,v)=>{
  if(k in MEM){MEM[k]=JSON.parse(JSON.stringify(v));return}
  localStorage.setItem(k,JSON.stringify(v));
};
/* kirim perintah ke server (PHP + PostgreSQL) */
async function api(file,data){
  let r,j;
  try{
    r=await fetch('api/'+file,{method:'POST',headers:{'Content-Type':'application/json'},credentials:'same-origin',body:JSON.stringify(data||{})});
    j=await r.json();
  }catch(e){throw new Error('Gagal terhubung ke server. Pastikan Apache dan PostgreSQL berjalan.')}
  if(!r.ok||j.error)throw new Error(j.error||'Terjadi kesalahan di server');
  return j;
}
/* ambil ulang data terbaru dari database setelah ada perubahan */
async function segarkan(){
  let j;
  try{const r=await fetch('api/data.php',{credentials:'same-origin'});j=await r.json()}
  catch(e){throw new Error('Gagal memuat data dari server')}
  if(j.error)throw new Error(j.error);
  MEM[K.u]=j.users;MEM[K.p]=j.produk;MEM[K.k]=j.kategori;MEM[K.o]=j.pesanan;BOOT.sesi=j.sesi;
}
const rp=n=>'Rp '+Number(n||0).toLocaleString('id-ID');
const $=(s,r=document)=>r.querySelector(s);
const $$=(s,r=document)=>[...r.querySelectorAll(s)];
const param=n=>new URLSearchParams(location.search).get(n);
const tgl=iso=>new Date(iso).toLocaleDateString('id-ID',{day:'numeric',month:'long',year:'numeric'});
const tglLokal=d=>new Date(d).toLocaleDateString('en-CA');
const esc=s=>String(s==null?'':s).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const badge=s=>`<span class="badge ${s}">${s}</span>`;
const namaHalaman=()=>location.pathname.split('/').pop()||'index.php';

function toast(m,err){
  let t=$('#toast');
  if(!t){t=document.createElement('div');t.id='toast';document.body.appendChild(t)}
  t.textContent=m;t.className='show'+(err?' err':'');
  clearTimeout(t._h);t._h=setTimeout(()=>{t.className=''},2600);
}

/* ---------- ikon garis (SVG) ---------- */
const PATH={
  menu:'<path d="M4 7h16M4 12h16M4 17h16"/>',
  bag:'<path d="M5 8h14l-1 12H6z"/><path d="M9 8V6.5a3 3 0 0 1 6 0V8"/>',
  box:'<path d="M3.5 7.5 12 3l8.5 4.5v9L12 21l-8.5-4.5z"/><path d="M3.5 7.5 12 12l8.5-4.5M12 12v9"/>',
  receipt:'<path d="M6 3.5h12v17l-3-2-3 2-3-2-3 2z"/><path d="M9 8.5h6M9 12h6"/>',
  gift:'<rect x="3.5" y="9" width="17" height="11" rx="1.5"/><path d="M3.5 13h17M12 9v11"/><path d="M12 9c-1-3.5-4.5-4-5-2s2 2.5 5 2zM12 9c1-3.5 4.5-4 5-2s-2 2.5-5 2z"/>',
  truck:'<path d="M2.5 6.5h11v9h-11z"/><path d="M13.5 9.5h4l3 3v3h-7z"/><circle cx="7" cy="17.5" r="1.8"/><circle cx="17" cy="17.5" r="1.8"/>',
  home:'<path d="M4 11 12 4l8 7"/><path d="M6 10v10h12V10"/><path d="M10 20v-5h4v5"/>',
  chart:'<path d="M4 20V4M4 20h16"/><path d="M8 16v-4M12 16V8M16 16v-6"/>',
  users:'<circle cx="9" cy="8" r="3.2"/><path d="M3 20c0-3.5 2.7-6 6-6s6 2.5 6 6"/><path d="M16 5a3 3 0 0 1 0 6M18 14c2 .7 3 2.8 3 5"/>',
  check:'<path d="M5 12.5l4.5 4.5L19 7.5"/>',
  wa:'<path d="M4 20l1.3-4.2A8 8 0 1 1 8.4 18.8z"/><path d="M9 8.8c.2 2.8 2.6 5.2 5.7 5.9l1.2-1.4-2-1-.9.7c-.9-.4-1.7-1.2-2.1-2.1l.7-.9-1-2z"/>',
  mail:'<rect x="3.5" y="5.5" width="17" height="13" rx="2"/><path d="M4 7l8 6 8-6"/>',
  pin:'<path d="M12 21s6.5-5.6 6.5-11A6.5 6.5 0 0 0 5.5 10C5.5 15.4 12 21 12 21z"/><circle cx="12" cy="10" r="2.3"/>',
  clock:'<circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/>',
  printer:'<path d="M7 9V3.5h10V9"/><rect x="3.5" y="9" width="17" height="8" rx="1.5"/><path d="M7 14h10v6.5H7z"/>'
};
const IKON=n=>`<svg class="ik" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${PATH[n]||''}</svg>`;

/* ---------- gambar tas (SVG, dibuat otomatis per kategori & warna) ---------- */
const shade=(h,p)=>{
  const n=parseInt(h.slice(1),16),c=v=>Math.max(0,Math.min(255,v));
  return '#'+[c((n>>16)+p),c((n>>8&255)+p),c((n&255)+p)].map(v=>v.toString(16).padStart(2,'0')).join('');
};
function gambarTas(kat,hex){
  const d=shade(hex,-38),l=shade(hex,16);let b='';
  switch(kat){
    case 'Ransel':
      b=`<path d="M70 62a30 30 0 0 1 60 0" fill="none" stroke="${d}" stroke-width="7"/><rect x="48" y="55" width="104" height="125" rx="32" fill="${hex}" stroke="${d}" stroke-width="3"/><rect x="68" y="108" width="64" height="46" rx="12" fill="${l}" stroke="${d}" stroke-width="2"/><path d="M68 126h64" stroke="${d}" stroke-width="2"/><circle cx="100" cy="86" r="5" fill="${d}"/>`;break;
    case 'Tas Selempang':
      b=`<path d="M52 72Q100 -14 148 72" fill="none" stroke="${d}" stroke-width="6"/><rect x="42" y="72" width="116" height="84" rx="14" fill="${hex}" stroke="${d}" stroke-width="3"/><path d="M42 100q58 30 116 0" fill="${l}" stroke="${d}" stroke-width="2"/><circle cx="100" cy="118" r="6" fill="${d}"/>`;break;
    case 'Tas Tangan':
      b=`<path d="M70 84Q70 34 100 34Q130 34 130 84" fill="none" stroke="${d}" stroke-width="6"/><path d="M40 84h120l12 76a10 10 0 0 1-10 12H38a10 10 0 0 1-10-12z" fill="${hex}" stroke="${d}" stroke-width="3"/><rect x="88" y="98" width="24" height="18" rx="4" fill="${l}" stroke="${d}" stroke-width="2"/>`;break;
    case 'Clutch':
      b=`<rect x="28" y="68" width="144" height="84" rx="14" fill="${hex}" stroke="${d}" stroke-width="3"/><path d="M28 82q72 42 144 0" fill="${l}" stroke="${d}" stroke-width="2"/><circle cx="100" cy="114" r="7" fill="${d}"/>`;break;
    case 'Tote Bag':
    default:
      b=`<path d="M72 80V56a28 28 0 0 1 56 0v24" fill="none" stroke="${d}" stroke-width="7"/><path d="M44 80h112l-10 100H54z" fill="${hex}" stroke="${d}" stroke-width="3"/><path d="M60 112h80" stroke="${d}" stroke-width="2" stroke-dasharray="4 4"/>`;
  }
  return 'data:image/svg+xml;utf8,'+encodeURIComponent(`<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 200">${b}</svg>`);
}
const gambarProduk=(p,w)=>p.foto?p.foto:gambarTas(p.kat,WARNA[w||p.warna[0]]||'#d9a9a6');
const COVER={'Ransel':'images/ransel-mini-bloom.jpg','Tas Selempang':'images/selempang-duo-saddle.jpg','Tote Bag':'images/tote-peony.jpg','Tas Tangan':'images/tangan-mawar-klasik.jpg','Clutch':'images/clutch-pearl-evening.jpg'};

/* ---------- data awal ---------- */
const VER_DATA=3;
const PRODUK_AWAL=()=>{
  const mk=(id,nama,kat,harga,stok,warna,terjual,foto,desk)=>({id,nama,kat,harga,stok,warna,terjual,foto:'images/'+foto+'.jpg',desk,aktif:true});
  return [
    mk(1,'Ransel Mini Bloom','Ransel',189000,14,['Krem'],41,'ransel-mini-bloom','Ransel mungil warna krem dengan saku depan dan dua saku samping. Muat tablet 10\", botol minum kecil, dan dompet.'),
    mk(2,'Ransel Kampus Daisy','Ransel',249000,9,['Hitam'],28,'ransel-kampus-daisy','Ransel hitam bahan parasut ringan anti air, dengan resleting emas dan tali bahu empuk untuk harian kuliah.'),
    mk(11,'Ransel Bunny Blush','Ransel',239000,8,['Krem'],17,'ransel-bunny-blush','Ransel flap bertekstur anyaman dengan kancing kelinci emas. Manis untuk kuliah maupun jalan-jalan.'),
    mk(3,'Selempang Rosie','Tas Selempang',165000,20,['Nude'],52,'selempang-rosie','Tas selempang model saddle warna nude dengan kunci emas dan tali yang bisa diatur panjangnya.'),
    mk(4,'Selempang Duo Saddle','Tas Selempang',199000,5,['Krem','Cokelat Susu'],33,'selempang-duo-saddle','Tas selempang bertekstur kulit croco dengan rantai emas. Tersedia krem dan cokelat susu.'),
    mk(12,'Selempang Noir Classic','Tas Selempang',189000,11,['Hitam'],26,'selempang-noir-classic','Tas selempang hitam klasik dengan gesper emas. Tali panjang, simpel, cocok dipadukan dengan outfit apa pun.'),
    mk(5,'Tote Latte Bunny','Tote Bag',159000,25,['Krem'],60,'tote-latte-bunny','Tote krem bertekstur renda lembut dengan gantungan kelinci. Lega untuk buku, laptop, dan keperluan harian.'),
    mk(6,'Tote Bag Peony','Tote Bag',149000,12,['Krem','Pink Dusty'],37,'tote-peony','Tote krem dengan list pink dusty, motif timbul yang cantik, dan gantungan bulu lucu.'),
    mk(13,'Tote Ribbon Cocoa','Tote Bag',179000,10,['Krem','Cokelat Susu'],21,'tote-ribbon-cocoa','Tote bahu berstruktur dengan tali cokelat dan pita satin bermutiara. Tampilan manis tapi tetap rapi.'),
    mk(7,'Tas Tangan Mawar Klasik','Tas Tangan',279000,7,['Putih'],24,'tangan-mawar-klasik','Tas tangan putih elegan dengan gantungan pompom dan charm hati. Tali bahu bisa dilepas, cocok ke acara semi formal.'),
    mk(8,'Tas Tangan Petite Cream','Tas Tangan',259000,3,['Krem'],19,'tangan-petite-cream','Tas tangan kecil warna krem dengan kunci emas. Muat ponsel, lipstik, dan kartu.'),
    mk(14,'Tas Bahu Bow Pearl','Tas Tangan',239000,9,['Putih'],15,'tangan-bow-pearl','Tas bahu putih berbentuk bulan sabit dengan pita emas. Dilengkapi tali panjang yang bisa dilepas.'),
    mk(9,'Clutch Satin Blush','Clutch',119000,16,['Pink Dusty'],45,'clutch-satin-blush','Clutch beludru blush dengan list emas dan kancing kristal, pas untuk kondangan.'),
    mk(10,'Clutch Pearl Evening','Clutch',175000,6,['Krem'],22,'clutch-pearl-evening','Clutch malam warna krem champagne dengan kancing mutiara dan rantai bahu yang bisa disimpan.'),
    mk(15,'Clutch Glitter Quartet','Clutch',149000,13,['Hitam','Pink Dusty','Emas','Silver'],18,'clutch-glitter-quartet','Clutch berkilau dengan pegangan emas dan kancing kristal. Empat pilihan warna untuk pesta.')
  ];
};
function seed(){/* data awal sekarang ada di database/toko_tas.sql */}
/* kalau satu foto gagal dimuat, tampilkan ilustrasi supaya tidak kosong */
document.addEventListener('error',e=>{
  const t=e.target;
  if(t&&t.tagName==='IMG'&&!t.dataset.err&&!t.src.startsWith('data:')){t.dataset.err=1;t.src=gambarTas('Tote Bag','#d9a9a6')}
},true);

/* ---------- akun & sesi ---------- */
const sesi=()=>BOOT.sesi||null;
function wajibLogin(admin){
  const u=sesi();
  if(!u){location.href='login.php?next='+encodeURIComponent(namaHalaman()+location.search);return null}
  if(admin&&u.role!=='admin'){location.href='index.php';return null}
  return u;
}
async function keluar(){try{await api('auth.php',{aksi:'keluar'})}catch(e){}location.href='index.php'}
const ambilKeranjang=()=>{const u=sesi();return u?load(K.c+u.id,[]):[]};
const simpanKeranjang=c=>{const u=sesi();if(u)save(K.c+u.id,c)};
const semuaOrder=()=>load(K.o,[]);
const produkTayang=()=>{
  const k=load(K.k,[]).filter(x=>x.aktif).map(x=>x.nama);
  return load(K.p,[]).filter(p=>p.aktif&&k.includes(p.kat));
};
const LACAK={
  baru:[IKON('receipt'),'Pesanan dibuat','Pesananmu sudah kami terima dan menunggu konfirmasi pembayaran.'],
  diproses:[IKON('gift'),'Sedang diproses','Tas sedang disiapkan dan dikemas dengan rapi.'],
  dikirim:[IKON('truck'),'Dalam pengiriman','Paket sudah diserahkan ke kurir menuju alamatmu.'],
  selesai:[IKON('home'),'Diterima','Paket sudah sampai di tujuan. Terima kasih sudah belanja!']
};
function catat(o,status,ket){(o.log=o.log||[]).push({s:status,t:new Date().toISOString(),k:ket||''})}
/* kecilkan gambar bukti transfer supaya muat di localStorage */
function kecilkan(file,cb,maks=900){
  const r=new FileReader();
  r.onerror=()=>cb(null);
  r.onload=()=>{
    const im=new Image();
    im.onerror=()=>cb(null);
    im.onload=()=>{
      const k=Math.min(1,maks/Math.max(im.width,im.height));
      const c=document.createElement('canvas');
      c.width=Math.round(im.width*k);c.height=Math.round(im.height*k);
      const x=c.getContext('2d');x.fillStyle='#fff';x.fillRect(0,0,c.width,c.height);
      x.drawImage(im,0,0,c.width,c.height);
      cb(c.toDataURL('image/jpeg',.72));
    };
    im.src=r.result;
  };
  r.readAsDataURL(file);
}

/* ---------- komponen bersama ---------- */
function renderNav(){
  const el=$('#navbar');if(!el)return;
  const u=sesi();
  if(!u && el.dataset.phpNav==='1')return;
  const n=ambilKeranjang().reduce((a,i)=>a+i.qty,0),h=namaHalaman();
  const ln=(f,t,x='')=>`<a href="${f}" class="${h===f?'on':''}">${t}${x}</a>`;
  const akun=u?`<div class="akun" id="akun"><button type="button" class="lk akun-btn ${h==='profil.php'?'on':''}" id="akunBtn" aria-haspopup="true" aria-expanded="false">Profil <span class="car">▾</span></button><div class="akun-menu"><a href="profil.php" class="${h==='profil.php'?'on':''}">Profil</a><button type="button" class="lk" id="btnKeluar">Keluar (${esc(u.nama.split(' ')[0])})</button></div></div>`:'';
  let m=ln('index.php','Beranda')+ln('katalog.php','Katalog');
  if(u&&u.role==='pelanggan')m+=ln('keranjang.php','Keranjang',`<span class="bdg">${n}</span>`)+ln('riwayat.php','Pesanan')+ln('lacak.php','Lacak')+akun;
  if(u&&u.role==='admin')m+=ln('admin-dashboard.php','Dashboard Admin')+akun;
  if(!u)m+=ln('login.php','Masuk')+`<a href="register.php" class="daftar">Daftar</a>`;
  el.innerHTML=`<div class="wrap nav-in"><a class="logo" href="index.php">Bloomé<span>Bags</span></a><button class="burger" id="burger" aria-label="Menu">${IKON('menu')}</button><nav class="menu" id="menu">${m}</nav></div>`;
  $('#burger').onclick=()=>$('#menu').classList.toggle('open');
  const k=$('#btnKeluar');if(k)k.onclick=keluar;
  const ab=$('#akunBtn');
  if(ab){
    ab.onclick=e=>{e.stopPropagation();const o=$('#akun').classList.toggle('open');ab.setAttribute('aria-expanded',o)};
    if(!window._akunTutup){window._akunTutup=1;
      document.addEventListener('click',e=>{const a=$('#akun');if(a&&!a.contains(e.target))a.classList.remove('open')});
      document.addEventListener('keydown',e=>{if(e.key==='Escape'){const a=$('#akun');if(a)a.classList.remove('open')}});
    }
  }
}
/* ---------- data toko (ubah di sini, otomatis berubah di semua halaman) ---------- */
const TOKO={
  wa:'6281200000000',            /* format internasional tanpa + / 0 di depan */
  waTampil:'0812-0000-0000',
  email:'admin@bloome.com',
  alamat:'Jl. Melati No. 12, Surabaya, Jawa Timur 60111',
  jam:'Setiap hari, 08.00 – 21.00 WIB',
  bank:'BCA 8830-1122-33 a.n. Bloomé Bags',
  ig:''                           /* isi jika ada, mis. 'bloomebags' */
};
function renderFooter(){
  const el=$('#footer');if(!el)return;
  const pesanWA=encodeURIComponent('Halo Bloomé Bags, saya ingin bertanya tentang tas.');
  const waLink='https://wa.me/'+TOKO.wa+'?text='+pesanWA;
  el.innerHTML=`<footer>
  <div class="wrap foot">
    <div class="foot-brand">
      <a class="logo" href="index.php">Bloomé<span>Bags</span></a>
      <p>Tas cewek untuk dipakai harian sampai acara. Pesan lewat website, bayar transfer.</p>
      <a class="foot-wa" href="${waLink}" target="_blank" rel="noopener">${IKON('wa')}Chat WhatsApp</a>
    </div>
    <div id="tentang">
      <h4>Tentang Kami</h4>
      <p>Bloomé Bags jual tas cewek: ransel kuliah, tote, selempang, tas tangan, sampai clutch buat acara. Foto dan stok di website sesuai barang yang ada. Kalau habis, tertulis habis.</p>
    </div>
    <div id="cara-pesan">
      <h4>Cara Pesan</h4>
      <ol class="foot-steps">
        <li>Pilih tas di <a href="katalog.php">katalog</a></li>
        <li>Masukkan ke <a href="keranjang.php">keranjang</a></li>
        <li>Isi data &amp; alamat pengiriman</li>
        <li>Transfer sesuai total pesanan</li>
        <li>Pantau lewat <a href="lacak.php">Lacak Pesanan</a></li>
      </ol>
    </div>
    <div>
      <h4>Hubungi Kami</h4>
      <ul class="foot-list">
        <li>${IKON('wa')}<a href="${waLink}" target="_blank" rel="noopener">${TOKO.waTampil}</a></li>
        <li>${IKON('mail')}<a href="mailto:${TOKO.email}">${TOKO.email}</a></li>
        <li>${IKON('pin')}<span>${TOKO.alamat}</span></li>
        <li>${IKON('clock')}<span>${TOKO.jam}</span></li>
      </ul>
    </div>
    <div>
      <h4>Belanja</h4>
      <p><a href="katalog.php">Semua tas</a><br><a href="keranjang.php">Keranjang</a><br><a href="riwayat.php">Pesanan saya</a><br><a href="lacak.php">Lacak pesanan</a></p>
      <h4 style="margin-top:14px">Pembayaran</h4>
      <p>Transfer bank<br>${TOKO.bank}</p>
    </div>
  </div>
  <div class="copy">© ${new Date().getFullYear()} Bloomé Bags — Project Penjualan Tas</div>
</footer>`;
}
function adminNav(){
  const el=$('#adminNav');if(!el)return;
  const h=namaHalaman();
  el.innerHTML=[['admin-dashboard.php',`${IKON("chart")}Dashboard`],['admin-menu.php',`${IKON('bag')}Tas & Kategori`],['admin-pesanan.php',`${IKON('box')}Kelola Pesanan`],['admin-info.php',`${IKON('users')}Pengguna`],['admin-laporan.php',`${IKON('receipt')}Laporan`]]
    .map(([f,t])=>`<a href="${f}" class="${h===f?'on':''}">${t}</a>`).join('');
}
function kartu(p){
  const label=p.stok<=0?'<span class="tag hab">Habis</span>':p.stok<=5?`<span class="tag">Sisa ${p.stok}</span>`:'';
  return `<article class="card"><a href="detail.php?id=${p.id}" class="card-img"><img src="${gambarProduk(p)}" alt="${esc(p.nama)}" loading="lazy">${label}</a><div class="card-b"><small>${esc(p.kat)}</small><h3><a href="detail.php?id=${p.id}">${esc(p.nama)}</a></h3><div class="dots">${p.warna.map(w=>`<i style="background:${WARNA[w]}" title="${w}"></i>`).join('')}</div><div class="card-f"><b>${rp(p.harga)}</b><a class="btn sm" href="detail.php?id=${p.id}">Lihat</a></div></div></article>`;
}
function aman(next){return /^[a-z\-]+\.php(\?[\w=&%\-]*)?$/i.test(next||'')}

/* ==========================================================
   LOGIKA PER HALAMAN (dipilih lewat <body data-page="...">)
   ========================================================== */
const HALAMAN={

  /* ----- Beranda ----- */
  index(){
    const P=produkTayang(),Kt=load(K.k,[]).filter(k=>k.aktif);
    $('#kategoriList').innerHTML=Kt.map(k=>`<a class="kat" href="katalog.php?kat=${encodeURIComponent(k.nama)}">${COVER[k.nama]?`<img class="kimg" src="${COVER[k.nama]}" alt="${esc(k.nama)}" loading="lazy">`:`<span>${IKON('bag')}</span>`}<b>${esc(k.nama)}</b><small>${P.filter(p=>p.kat===k.nama).length} model</small></a>`).join('');
    $('#terbaruList').innerHTML=[...P].sort((a,b)=>b.id-a.id).slice(0,4).map(kartu).join('');
    $('#populerList').innerHTML=[...P].sort((a,b)=>b.terjual-a.terjual).slice(0,4).map(kartu).join('');
    $('#formCari').addEventListener('submit',e=>{e.preventDefault();location.href='katalog.php?q='+encodeURIComponent($('#kataKunci').value.trim())});
  },

  /* ----- Katalog ----- */
  katalog(){
    $('#filterKat').innerHTML='<option value="">Semua kategori</option>'+load(K.k,[]).filter(k=>k.aktif).map(k=>`<option>${esc(k.nama)}</option>`).join('');
    $('#filterKat').value=param('kat')||'';$('#cari').value=param('q')||'';$('#urut').value=param('urut')||'';
    const gambar=()=>{
      const q=$('#cari').value.toLowerCase().trim(),k=$('#filterKat').value,u=$('#urut').value;
      const d=produkTayang().filter(p=>(!k||p.kat===k)&&(!q||(p.nama+' '+p.kat).toLowerCase().includes(q)));
      if(u==='murah')d.sort((a,b)=>a.harga-b.harga);
      else if(u==='mahal')d.sort((a,b)=>b.harga-a.harga);
      else if(u==='laris')d.sort((a,b)=>b.terjual-a.terjual);
      else d.sort((a,b)=>b.id-a.id);
      $('#jumlah').textContent=d.length+' tas ditemukan';
      $('#daftar').innerHTML=d.length?d.map(kartu).join(''):'<div class="kosong" style="grid-column:1/-1">Tas yang kamu cari belum ada<br><small>Coba kata kunci atau kategori lain.</small></div>';
    };
    $('#barFilter').addEventListener('input',gambar);
    $('#barFilter').addEventListener('change',gambar);
    gambar();
  },

  /* ----- Detail tas ----- */
  detail(){
    const p=produkTayang().find(x=>String(x.id)===param('id')),box=$('#detailBox');
    if(!p){box.innerHTML='<div class="kosong" style="grid-column:1/-1">Tas tidak ditemukan.<br><a class="btn" href="katalog.php">Kembali ke katalog</a></div>';return}
    document.title=p.nama+' — Bloomé Bags';
    let w=p.warna[0];
    box.innerHTML=`<div class="detail-img"><img id="fotoTas" alt="${esc(p.nama)}"></div>
      <div><div class="meta"><span class="pill">${esc(p.kat)}</span><span class="pill">${p.stok>0?'Stok '+p.stok:'Stok habis'}</span><span class="pill">Terjual ${p.terjual}</span></div>
      <h1>${esc(p.nama)}</h1><div class="harga">${rp(p.harga)}</div><p>${esc(p.desk)}</p>
      <p style="margin-top:18px"><b>Warna:</b> <span id="namaWarna"></span></p>
      <div class="sw-row">${p.warna.map(x=>`<button class="sw" data-w="${x}" style="background:${WARNA[x]}" title="${x}"></button>`).join('')}</div>
      <div class="qty-row"><label for="qty"><b>Jumlah</b></label><div class="qty-c"><button type="button" id="qMin" aria-label="Kurangi">−</button><span id="qty">1</span><button type="button" id="qPlus" aria-label="Tambah">+</button></div></div>
      <button class="btn" id="btnTambah" ${p.stok<=0?'disabled':''}>${IKON('bag')}Tambah ke keranjang</button></div>`;
    $('#cr').textContent=p.nama;
    /* rekomendasi: kategori sama dulu, lalu yang paling laris; stok habis dilewati */
    const lain=produkTayang().filter(x=>x.id!==p.id&&x.stok>0).sort((a,b)=>(b.kat===p.kat)-(a.kat===p.kat)||b.terjual-a.terjual).slice(0,4);
    if(lain.length){$('#rekomList').innerHTML=lain.map(kartu).join('');$('#rekom').hidden=false}
    const pilih=()=>{$('#fotoTas').src=gambarProduk(p,w);$$('.sw').forEach(b=>b.classList.toggle('on',b.dataset.w===w));$('#namaWarna').textContent=w};
    $$('.sw').forEach(b=>b.onclick=()=>{w=b.dataset.w;pilih()});pilih();
    let jml=1;const maks=Math.max(p.stok,1);
    $('#qMin').onclick=()=>{if(jml>1){jml--;$('#qty').textContent=jml}};
    $('#qPlus').onclick=()=>{if(jml<maks){jml++;$('#qty').textContent=jml}else toast('Stok hanya '+p.stok,1)};
    $('#btnTambah').onclick=()=>{
      const u=sesi();
      if(!u){toast('Masuk dulu untuk mulai belanja',1);setTimeout(()=>{location.href='login.php?next='+encodeURIComponent('detail.php?id='+p.id)},900);return}
      if(u.role==='admin'){toast('Akun admin tidak dapat berbelanja',1);return}
      const q=jml,c=ambilKeranjang();
      const sudah=c.filter(i=>i.pid===p.id).reduce((a,i)=>a+i.qty,0);
      if(sudah+q>p.stok){toast('Stok tidak cukup (tersisa '+p.stok+', di keranjang '+sudah+')',1);return}
      const ada=c.find(i=>i.pid===p.id&&i.warna===w);
      if(ada)ada.qty+=q;else c.push({pid:p.id,warna:w,qty:q});
      simpanKeranjang(c);renderNav();toast('Berhasil masuk keranjang');
    };
  },

  /* ----- Keranjang ----- */
  keranjang(){
    if(!wajibLogin())return;
    const gambar=()=>{
      const c=ambilKeranjang(),P=load(K.p,[]);let total=0;
      if(!c.length){$('#isiKeranjang').innerHTML='<div class="kosong">Keranjangmu masih kosong<br><a class="btn" href="katalog.php">Mulai belanja</a></div>';return}
      const baris=c.map((i,x)=>{
        const p=P.find(z=>z.id===i.pid);if(!p)return '';
        const sub=p.harga*i.qty;total+=sub;
        return `<tr><td><img class="thumb" src="${gambarProduk(p,i.warna)}" alt=""></td><td><b>${esc(p.nama)}</b><br><small>Warna ${esc(i.warna)}</small></td><td>${rp(p.harga)}</td><td><div class="qty-c"><button data-a="min" data-i="${x}">−</button><span>${i.qty}</span><button data-a="plus" data-i="${x}">+</button></div></td><td><b>${rp(sub)}</b></td><td><button class="btn sm ghost" data-a="del" data-i="${x}">Hapus</button></td></tr>`;
      }).join('');
      $('#isiKeranjang').innerHTML=`<div class="tbl-wrap"><table><thead><tr><th></th><th>Tas</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th><th></th></tr></thead><tbody>${baris}</tbody></table></div>
        <div class="cart-total"><span>Total harga</span><b>${rp(total)}</b><a class="btn" href="checkout.php">Lanjut pesan</a></div>`;
    };
    $('#isiKeranjang').addEventListener('click',e=>{
      const b=e.target.closest('[data-a]');if(!b)return;
      const c=ambilKeranjang(),i=+b.dataset.i,it=c[i],P=load(K.p,[]),p=P.find(z=>z.id===it.pid);
      if(b.dataset.a==='plus'){
        const sudah=c.filter(z=>z.pid===it.pid).reduce((a,z)=>a+z.qty,0);
        if(sudah+1>p.stok){toast('Stok sudah mentok ('+p.stok+')',1);return}
        it.qty++;
      }else if(b.dataset.a==='min'){it.qty--;if(it.qty<=0)c.splice(i,1)}
      else c.splice(i,1);
      simpanKeranjang(c);renderNav();gambar();
    });
    gambar();
  },

  /* ----- Checkout & konfirmasi ----- */
  checkout(){
    const u=wajibLogin();if(!u)return;
    const c=ambilKeranjang(),P=load(K.p,[]);
    if(!c.length){location.href='keranjang.php';return}
    const ada=c.filter(i=>P.some(z=>z.id===i.pid));
    if(ada.length!==c.length){simpanKeranjang(ada);location.href='keranjang.php';return}
    $('#nama').value=u.nama;$('#hp').value=u.hp;
    let total=0;
    const rinci=c.map(i=>{const p=P.find(z=>z.id===i.pid);const s=p.harga*i.qty;total+=s;return `<div class="sum-row"><span>${esc(p.nama)} <small>(${esc(i.warna)}) ×${i.qty}</small></span><b>${rp(s)}</b></div>`}).join('');
    $('#ringkasan').innerHTML=rinci;$('#totalBayar').textContent=rp(total);
    $('#formPesan').addEventListener('submit',e=>{
      e.preventDefault();
      const nama=$('#nama').value.trim(),hp=$('#hp').value.trim(),alamat=$('#alamat').value.trim();
      if(nama.length<3)return toast('Nama penerima minimal 3 huruf',1);
      if(!/^[0-9+]{9,15}$/.test(hp))return toast('Nomor HP tidak valid',1);
      if(alamat.length<15)return toast('Alamat pengiriman belum lengkap',1);
      $('#isiModal').innerHTML=`<p><b>${esc(nama)}</b> · ${esc(hp)}</p><p style="margin:6px 0 14px;color:var(--mute)">${esc(alamat)}</p>${rinci}<div class="sum-total"><span>Total</span><span>${rp(total)}</span></div>`;
      $('#modal').classList.add('show');
    });
    $('#batalModal').onclick=()=>$('#modal').classList.remove('show');
    $('#kirimModal').onclick=async()=>{
      const tb=$('#kirimModal');if(tb.disabled)return;
      tb.disabled=true;
      try{
        const r=await api('pesanan.php',{aksi:'buat',penerima:$('#nama').value.trim(),hp:$('#hp').value.trim(),alamat:$('#alamat').value.trim(),items:c.map(i=>({pid:i.pid,warna:i.warna,qty:i.qty}))});
        simpanKeranjang([]);
        location.href='pesanan.php?id='+r.id+'&baru=1';
      }catch(e){
        tb.disabled=false;$('#modal').classList.remove('show');toast(e.message,1);
      }
    };
  },

  /* ----- Login ----- */
  login(){
    if(param('baru'))toast('Akun berhasil dibuat, silakan masuk');
    $('#formLogin').addEventListener('submit',async e=>{
      e.preventDefault();
      const em=$('#email').value.trim().toLowerCase(),pw=$('#pass').value;
      let r;
      try{r=await api('auth.php',{aksi:'login',email:em,pass:pw})}catch(er){return toast(er.message,1)}
      const nx=param('next');
      location.href=aman(nx)?nx:(r.role==='admin'?'admin-dashboard.php':'index.php');
    });
  },

  /* ----- Registrasi ----- */
  register(){
    $('#formDaftar').addEventListener('submit',e=>{
      e.preventDefault();
      const nama=$('#nama').value.trim(),email=$('#email').value.trim().toLowerCase(),hp=$('#hp').value.trim(),p1=$('#pass').value,p2=$('#pass2').value;
      if(nama.length<3)return toast('Nama minimal 3 huruf',1);
      if(!/^\S+@\S+\.\S+$/.test(email))return toast('Format email tidak valid',1);
      if(!/^[0-9+]{9,15}$/.test(hp))return toast('Nomor HP tidak valid',1);
      if(p1.length<6)return toast('Kata sandi minimal 6 karakter',1);
      if(p1!==p2)return toast('Konfirmasi kata sandi tidak sama',1);
      api('auth.php',{aksi:'daftar',nama,email,hp,pass:p1}).then(()=>{location.href='login.php?baru=1'}).catch(er=>toast(er.message,1));
    });
  },

  /* ----- Riwayat pesanan ----- */
  riwayat(){
    const u=wajibLogin();if(!u)return;
    const gambar=()=>{
      const f=$('#fStatus').value;
      const O=semuaOrder().filter(o=>o.userId===u.id&&(!f||o.status===f)).sort((a,b)=>b.tanggal.localeCompare(a.tanggal));
      $('#listOrder').innerHTML=O.length?O.map(o=>`<a class="order" href="pesanan.php?id=${o.id}"><div><b>#${o.id}</b><br><small>${tgl(o.tanggal)} · ${o.items.reduce((a,i)=>a+i.qty,0)} tas</small></div><div>${badge(o.status)} ${badge(o.bayar?'lunas':'belum')}</div><b>${rp(o.total)}</b></a>`).join(''):'<div class="kosong">Belum ada pesanan di sini.<br><a class="btn" href="katalog.php">Belanja sekarang</a></div>';
    };
    $('#fStatus').onchange=gambar;gambar();
  },

  /* ----- Detail pesanan ----- */
  pesanan(){
    const u=wajibLogin();if(!u)return;
    if(param('baru'))toast('Pesanan berhasil dibuat');
    const kotak=$('#detailPesanan');
    const gambar=()=>{
      const o=semuaOrder().find(x=>x.id===param('id'));
      if(!o||(o.userId!==u.id&&u.role!=='admin')){kotak.innerHTML='<div class="kosong">Pesanan tidak ditemukan.<br><a class="btn" href="riwayat.php">Lihat riwayat</a></div>';return}
      const urut=['baru','diproses','dikirim','selesai'],idx=urut.indexOf(o.status);
      const tl=o.status==='dibatalkan'?'<p style="margin:16px 0">'+badge('dibatalkan')+' Pesanan ini sudah dibatalkan dan stok dikembalikan.</p>':`<div class="steps">${urut.map((s,i)=>`<div class="step ${i<=idx?'done':''}">${s}</div>`).join('')}</div>`;
      const bisaBatal=o.userId===u.id&&!o.bayar&&['baru','diproses'].includes(o.status);
      const bisaUnggah=o.userId===u.id&&!o.bayar&&o.status!=='dibatalkan';
      const buktiHTML=(o.bukti||bisaUnggah)?`<div class="bukti-box"><h4>Bukti transfer</h4>${o.bukti?`<img class="bukti-img" src="${o.bukti.img}" alt="Bukti transfer pesanan ${o.id}"><small>Diunggah ${tgl(o.bukti.t)} · ${o.bayar?'sudah diverifikasi admin':'menunggu verifikasi admin'}</small>`:'<small>Belum ada bukti transfer. Unggah foto atau screenshot bukti transfer agar pembayaranmu bisa dikonfirmasi admin.</small>'}${bisaUnggah?`<div class="bukti-up"><input type="file" id="fileBukti" accept="image/*"><button class="btn sm" id="btnBukti" type="button">${o.bukti?'Ganti bukti':'Kirim bukti transfer'}</button></div>`:''}</div>`:'';
      kotak.innerHTML=`<div class="box"><div class="sec-h" style="margin-bottom:6px"><h2>Pesanan #${o.id}</h2><div>${badge(o.status)} ${badge(o.bayar?'lunas':'belum')}</div></div><small>${tgl(o.tanggal)}</small>${tl}
        ${o.items.map(i=>`<div class="sum-row"><span>${esc(i.nama)} <small>(${esc(i.warna)}) ×${i.qty}</small></span><b>${rp(i.harga*i.qty)}</b></div>`).join('')}
        <div class="sum-total"><span>Total</span><span>${rp(o.total)}</span></div></div>
        <div class="box" style="margin-top:20px"><h2>Pengiriman</h2><p><b>${esc(o.penerima)}</b> · ${esc(o.hp)}</p><p style="color:var(--mute)">${esc(o.alamat)}</p>
        <p style="margin-top:12px"><b>Nomor resi:</b> ${o.resi?esc(o.resi):'<small>belum tersedia</small>'}</p>
        ${!o.bayar&&o.status!=='dibatalkan'?'<p style="margin-top:12px;background:var(--pink-l);padding:12px 16px;border-radius:12px;font-size:.88rem">Silakan transfer <b>'+rp(o.total)+'</b> ke BCA 8830-1122-33 a.n. Bloomé Bags. Admin akan menandai pesanan lunas setelah pembayaran dikonfirmasi.</p>':''}
        ${buktiHTML}
        <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:16px">${o.status!=='dibatalkan'?`<a class="btn" href="lacak.php?id=${o.id}">${IKON('box')}Lacak pesanan</a>`:''}${bisaBatal?'<button class="btn danger" id="btnBatal">Batalkan pesanan</button>':''}</div></div>`;
      const bb=$('#btnBukti');
      if(bb)bb.onclick=()=>{
        const f=$('#fileBukti').files[0];
        if(!f)return toast('Pilih foto bukti transfer dulu',1);
        if(!/^image\//.test(f.type))return toast('File harus berupa gambar (JPG/PNG)',1);
        kecilkan(f,async img=>{
          if(!img)return toast('Gambar gagal dibaca, coba file lain',1);
          try{await api('pesanan.php',{aksi:'bukti',id:o.id,img});await segarkan()}catch(er){return toast(er.message,1)}
          toast('Bukti transfer terkirim, menunggu verifikasi admin');gambar();
        });
      };
      const b=$('#btnBatal');
      if(b)b.onclick=async()=>{
        if(!confirm('Yakin ingin membatalkan pesanan ini?'))return;
        try{await api('pesanan.php',{aksi:'batal',id:o.id});await segarkan()}catch(er){return toast(er.message,1)}
        toast('Pesanan dibatalkan, stok dikembalikan');gambar();
      };
    };
    gambar();
  },

  /* ----- Lacak pesanan ----- */
  lacak(){
    const u=wajibLogin();if(!u)return;
    const hasil=$('#hasilLacak'),id=(param('id')||'').trim().toUpperCase();
    $('#noPesanan').value=id;
    $('#formLacak').addEventListener('submit',e=>{
      e.preventDefault();const v=$('#noPesanan').value.trim().toUpperCase();
      if(!v)return toast('Isi nomor pesanan dulu',1);
      location.href='lacak.php?id='+encodeURIComponent(v);
    });
    const jam=iso=>new Date(iso).toLocaleString('id-ID',{day:'numeric',month:'long',year:'numeric',hour:'2-digit',minute:'2-digit'});
    if(!id){
      const O=semuaOrder().filter(o=>o.userId===u.id&&o.status!=='dibatalkan').sort((a,b)=>b.tanggal.localeCompare(a.tanggal));
      hasil.innerHTML=O.length?'<h3 style="margin-bottom:14px">Pesananmu</h3>'+O.map(o=>`<a class="order" href="lacak.php?id=${o.id}"><div><b>#${o.id}</b><br><small>${tgl(o.tanggal)}</small></div>${badge(o.status)}<b>Lacak</b></a>`).join(''):'<div class="kosong">Belum ada pesanan yang bisa dilacak.<br><a class="btn" href="katalog.php">Belanja dulu</a></div>';
      return;
    }
    const gambar=()=>{
      const o=semuaOrder().find(x=>x.id===id);
      if(!o||(o.userId!==u.id&&u.role!=='admin')){hasil.innerHTML='<div class="kosong">Nomor pesanan tidak ditemukan.<br><small>Periksa kembali nomornya, atau lihat <a href="riwayat.php" style="color:var(--acc)">riwayat pesanan</a>.</small></div>';return}
      if(o.status==='dibatalkan'){hasil.innerHTML=`<div class="box"><h2>Pesanan #${o.id}</h2>${badge('dibatalkan')}<p style="margin-top:12px">Pesanan ini sudah dibatalkan, jadi tidak ada pengiriman yang berjalan.</p></div>`;return}
      const urut=['baru','diproses','dikirim','selesai'],idx=urut.indexOf(o.status),log=o.log||[];
      const waktu=s=>{const l=[...log].reverse().find(x=>x.s===s);return l?l.t:(s==='baru'?o.tanggal:'')};
      const langkah=urut.map((s,i)=>{
        const [ik,jd,ket]=LACAK[s],w=waktu(s),cls=i<idx?'done':i===idx?'now':'';
        return `<li class="${cls}"><span class="ic">${ik}</span><h4>${jd}</h4>${i<=idx?`<p>${ket}</p>`:''}${w&&i<=idx?`<time>${jam(w)}</time>`:''}</li>`;
      }).join('');
      const bisaTerima=o.userId===u.id&&o.status==='dikirim';
      hasil.innerHTML=`<div class="box"><div class="sec-h" style="margin-bottom:4px"><h2 style="margin:0">Pesanan #${o.id}</h2><div>${badge(o.status)} ${badge(o.bayar?'lunas':'belum')}</div></div>
        <small>${tgl(o.tanggal)} · ${o.items.reduce((a,i)=>a+i.qty,0)} tas · ${rp(o.total)}</small>
        <div class="resi-box"><span><small>Nomor resi</small><br><b>${o.resi?esc(o.resi):'Belum tersedia'}</b></span><span><small>Dikirim ke</small><br><b>${esc(o.penerima)}</b></span></div>
        ${!o.bayar?'<p style="background:var(--pink-l);padding:10px 14px;border-radius:12px;font-size:.85rem;margin-bottom:14px">'+(o.bukti?'Bukti transfer sudah diterima, menunggu verifikasi admin.':'Menunggu pembayaran. Unggah bukti transfer di halaman detail pesanan.')+'</p>':''}
        <ul class="tl">${langkah}</ul>
        <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:22px">${bisaTerima?'<button class="btn" id="btnTerima">'+IKON('check')+'Pesanan sudah saya terima</button>':''}<a class="btn out" href="pesanan.php?id=${o.id}">Lihat detail pesanan</a></div></div>`;
      const t=$('#btnTerima');
      if(t)t.onclick=async()=>{
        if(!confirm('Konfirmasi bahwa paket sudah kamu terima?'))return;
        try{await api('pesanan.php',{aksi:'terima',id:o.id});await segarkan()}catch(er){return toast(er.message,1)}
        toast('Terima kasih! Pesanan selesai');gambar();
      };
    };
    gambar();
  },

  /* ----- Profil ----- */
  profil(){
    const u=wajibLogin();if(!u)return;
    $('#pNama').value=u.nama;$('#pEmail').value=u.email;$('#pHp').value=u.hp;
    $('#formProfil').addEventListener('submit',e=>{
      e.preventDefault();
      const nama=$('#pNama').value.trim(),hp=$('#pHp').value.trim();
      if(nama.length<3)return toast('Nama minimal 3 huruf',1);
      if(!/^[0-9+]{9,15}$/.test(hp))return toast('Nomor HP tidak valid',1);
      api('auth.php',{aksi:'profil',nama,hp}).then(segarkan).then(()=>{renderNav();toast('Profil diperbarui')}).catch(er=>toast(er.message,1));
    });
    $('#formSandi').addEventListener('submit',e=>{
      e.preventDefault();
      const lama=$('#sLama').value,baru=$('#sBaru').value,ulang=$('#sUlang').value;
      if(baru.length<6)return toast('Kata sandi baru minimal 6 karakter',1);
      if(baru!==ulang)return toast('Konfirmasi tidak sama',1);
      const fm=e.target;api('auth.php',{aksi:'sandi',lama,baru}).then(()=>{fm.reset();toast('Kata sandi berhasil diganti')}).catch(er=>toast(er.message,1));
    });
  },

  /* ----- Admin: dashboard ----- */
  adminDashboard(){
    if(!wajibLogin(true))return;
    const O=semuaOrder(),P=load(K.p,[]),hariIni=tglLokal(new Date());
    const hi=O.filter(o=>tglLokal(o.tanggal)===hariIni&&o.status!=='dibatalkan');
    const paid=O.filter(o=>o.bayar&&o.status!=='dibatalkan');
    const baru=O.filter(o=>o.status==='baru');
    const tipis=P.filter(p=>p.aktif&&p.stok<=5).sort((a,b)=>a.stok-b.stok);
    $('#stats').innerHTML=[['Pesanan hari ini',hi.length],['Omzet hari ini',rp(hi.filter(o=>o.bayar).reduce((s,o)=>s+o.total,0))],['Pesanan baru (belum diproses)',baru.length],['Total omzet lunas',rp(paid.reduce((s,o)=>s+o.total,0))]].map(([a,b])=>`<div class="stat"><small>${a}</small><b>${b}</b></div>`).join('');
    const U=load(K.u,[]);
    $('#barisBaru').innerHTML=baru.length?baru.map(o=>`<tr><td>#${o.id}</td><td>${esc((U.find(x=>x.id===o.userId)||{}).nama||'-')}</td><td>${tgl(o.tanggal)}</td><td>${rp(o.total)}</td><td><a class="btn sm out" href="admin-pesanan.php">Proses</a></td></tr>`).join(''):'<tr><td colspan="5" style="text-align:center;color:var(--mute)">Tidak ada pesanan baru</td></tr>';
    $('#barisTipis').innerHTML=tipis.length?tipis.map(p=>`<tr><td>${esc(p.nama)}</td><td>${esc(p.kat)}</td><td class="low">${p.stok}</td><td><a class="btn sm out" href="admin-menu.php">Atur stok</a></td></tr>`).join(''):'<tr><td colspan="4" style="text-align:center;color:var(--mute)">Semua stok aman</td></tr>';
  },

  /* ----- Admin: tas & kategori ----- */
  adminTas(){
    if(!wajibLogin(true))return;
    $('#boxWarna').innerHTML=Object.keys(WARNA).map(w=>`<label class="chk"><input type="checkbox" value="${w}"><i style="background:${WARNA[w]}"></i>${w}</label>`).join('');
    const reset=()=>{$('#formTas').reset();$('#tId').value='';$('#judulForm').textContent='Tambah tas baru'};
    const gambar=()=>{
      const P=load(K.p,[]),Kt=load(K.k,[]);
      $('#tKat').innerHTML=Kt.filter(k=>k.aktif).map(k=>`<option>${esc(k.nama)}</option>`).join('');
      $('#tabelTas').innerHTML=P.map(p=>`<tr><td><img class="thumb" src="${gambarProduk(p)}" alt=""></td><td><b>${esc(p.nama)}</b><br><small>${esc(p.kat)}</small></td><td>${rp(p.harga)}</td><td class="${p.stok<=5?'low':''}">${p.stok}</td><td>${badge(p.aktif?'aktif':'nonaktif')}</td><td class="aksi"><button class="btn sm out" data-a="edit" data-id="${p.id}">Ubah</button> <button class="btn sm ghost" data-a="tog" data-id="${p.id}">${p.aktif?'Nonaktifkan':'Aktifkan'}</button></td></tr>`).join('');
      $('#listKat').innerHTML=Kt.map((k,i)=>`<span class="kat-chip">${esc(k.nama)} ${badge(k.aktif?'aktif':'nonaktif')}<button class="btn sm ghost" data-k="${i}">${k.aktif?'Nonaktifkan':'Aktifkan'}</button></span>`).join('');
    };
    $('#tabelTas').addEventListener('click',e=>{
      const b=e.target.closest('[data-a]');if(!b)return;
      const P=load(K.p,[]),p=P.find(x=>x.id==b.dataset.id);
      if(b.dataset.a==='tog'){api('admin.php',{aksi:'produk_toggle',id:p.id}).then(segarkan).then(()=>{gambar();toast(p.aktif?'Tas dinonaktifkan':'Tas diaktifkan')}).catch(er=>toast(er.message,1));return}
      $('#tId').value=p.id;$('#tNama').value=p.nama;$('#tKat').value=p.kat;$('#tHarga').value=p.harga;$('#tStok').value=p.stok;$('#tDesk').value=p.desk;
      $$('#boxWarna input').forEach(c=>c.checked=p.warna.includes(c.value));
      $('#judulForm').textContent='Ubah tas: '+p.nama;$('#formTas').scrollIntoView({behavior:'smooth'});
    });
    $('#formTas').addEventListener('submit',e=>{
      e.preventDefault();
      const nama=$('#tNama').value.trim(),harga=+$('#tHarga').value,stok=+$('#tStok').value,desk=$('#tDesk').value.trim();
      const warna=$$('#boxWarna input:checked').map(c=>c.value);
      if(nama.length<3)return toast('Nama tas minimal 3 huruf',1);
      if(!(harga>0))return toast('Harga harus lebih dari 0',1);
      if(!(stok>=0)||!Number.isInteger(stok))return toast('Stok harus bilangan bulat ≥ 0',1);
      if(!warna.length)return toast('Pilih minimal satu warna',1);
      if(!$('#tKat').value)return toast('Belum ada kategori aktif',1);
      const id=$('#tId').value;
      api('admin.php',{aksi:'produk_simpan',id:id||null,nama,kat:$('#tKat').value,harga,stok,desk,warna}).then(segarkan).then(()=>{reset();gambar();toast(id?'Data tas diperbarui':'Tas baru ditambahkan')}).catch(er=>toast(er.message,1));
    });
    $('#batalEdit').onclick=reset;
    $('#listKat').addEventListener('click',e=>{
      const b=e.target.closest('[data-k]');if(!b)return;
      const kt=load(K.k,[])[+b.dataset.k];api('admin.php',{aksi:'kat_toggle',nama:kt.nama}).then(segarkan).then(gambar).catch(er=>toast(er.message,1));
    });
    $('#formKat').addEventListener('submit',e=>{
      e.preventDefault();
      const n=$('#kNama').value.trim(),ik='',Kt=load(K.k,[]);
      if(n.length<3)return toast('Nama kategori minimal 3 huruf',1);
      if(Kt.some(k=>k.nama.toLowerCase()===n.toLowerCase()))return toast('Kategori sudah ada',1);
      const fm=e.target;api('admin.php',{aksi:'kat_tambah',nama:n}).then(segarkan).then(()=>{fm.reset();gambar();toast('Kategori ditambahkan')}).catch(er=>toast(er.message,1));
    });
    gambar();
  },

  /* ----- Admin: kelola pesanan ----- */
  adminPesanan(){
    if(!wajibLogin(true))return;
    const gambar=()=>{
      const f=$('#fStatus').value,U=load(K.u,[]);
      const O=semuaOrder().filter(o=>!f||o.status===f).sort((a,b)=>b.tanggal.localeCompare(a.tanggal));
      $('#tabelPesanan').innerHTML=O.length?O.map(o=>{
        const kunci=o.status==='dibatalkan';
        return `<tr data-id="${o.id}"><td><b>#${o.id}</b><br><small>${tgl(o.tanggal)}</small></td><td>${esc((U.find(x=>x.id===o.userId)||{}).nama||'-')}<br><small>${o.items.map(i=>i.nama+' ×'+i.qty).join(', ')}</small></td><td>${rp(o.total)}</td>
        <td>${badge(o.bayar?'lunas':'belum')}<br>${o.bukti?'<button class="btn sm out" data-a="lihat" style="margin-top:6px">Lihat bukti</button>':(kunci?'':'<small>Belum ada bukti</small>')}${!o.bayar&&!kunci?'<br><button class="btn sm" data-a="bayar" style="margin-top:6px">Tandai dibayar</button>':''}</td>
        <td class="proses">${kunci?badge('dibatalkan'):`<select class="st">${['baru','diproses','dikirim','selesai'].map(s=>`<option ${s===o.status?'selected':''}>${s}</option>`).join('')}</select><div class="mini"><input class="resi" placeholder="Nomor resi" value="${esc(o.resi)}"><button class="btn sm" data-a="simpan">Simpan</button></div>`}</td></tr>`;
      }).join(''):'<tr><td colspan="5" style="text-align:center;color:var(--mute)">Belum ada pesanan.</td></tr>';
    };
    $('#tabelPesanan').addEventListener('click',e=>{
      const b=e.target.closest('[data-a]');if(!b)return;
      const tr=b.closest('tr'),O=semuaOrder(),o=O.find(x=>x.id===tr.dataset.id);
      if(b.dataset.a==='lihat'){
        let m=$('#modalBukti');
        if(!m){m=document.createElement('div');m.className='modal';m.id='modalBukti';m.innerHTML='<div class="modal-c"><h3>Bukti transfer</h3><div id="isiBukti"></div><div class="btns"><button class="btn out" id="tutupBukti" type="button">Tutup</button></div></div>';document.body.appendChild(m);m.onclick=ev=>{if(ev.target===m||ev.target.id==='tutupBukti')m.classList.remove('show')}}
        $('#isiBukti').innerHTML=`<p style="margin-bottom:10px"><b>#${o.id}</b> · ${rp(o.total)}</p><img class="bukti-img" src="${o.bukti.img}" alt="Bukti transfer"><small>Diunggah ${tgl(o.bukti.t)}</small>`;
        m.classList.add('show');return;
      }
      if(b.dataset.a==='bayar'&&!o.bukti&&!confirm('Pelanggan belum mengunggah bukti transfer. Tetap tandai sudah dibayar?'))return;
      if(b.dataset.a==='bayar'){api('pesanan.php',{aksi:'bayar',id:o.id}).then(segarkan).then(()=>{gambar();toast('Pesanan ditandai sudah dibayar')}).catch(er=>toast(er.message,1));return}
      const st=$('.st',tr).value,resi=$('.resi',tr).value.trim();
      if(['dikirim','selesai'].includes(st)){
        if(!o.bayar)return toast('Tandai dibayar dulu sebelum dikirim',1);
        if(!resi)return toast('Isi nomor resi untuk status '+st,1);
      }
      api('pesanan.php',{aksi:'status',id:o.id,status:st,resi}).then(segarkan).then(()=>{gambar();toast('Pesanan #'+o.id+' diperbarui')}).catch(er=>toast(er.message,1));
    });
    $('#fStatus').onchange=gambar;gambar();
  },

  /* ----- Admin: pengguna ----- */
  adminPengguna(){
    const me=wajibLogin(true);if(!me)return;
    const gambar=()=>{
      const O=semuaOrder();
      $('#tabelUser').innerHTML=load(K.u,[]).map(u=>`<tr><td><b>${esc(u.nama)}</b><br><small>${esc(u.email)}</small></td><td>${esc(u.hp)}</td><td>${u.role}</td><td>${O.filter(o=>o.userId===u.id).length}</td><td>${badge(u.aktif?'aktif':'nonaktif')}</td><td>${u.role==='admin'?'<small>—</small>':`<button class="btn sm ${u.aktif?'danger':'out'}" data-id="${u.id}">${u.aktif?'Nonaktifkan':'Aktifkan'}</button>`}</td></tr>`).join('');
    };
    $('#tabelUser').addEventListener('click',e=>{
      const b=e.target.closest('[data-id]');if(!b)return;
      api('admin.php',{aksi:'user_toggle',id:b.dataset.id}).then(segarkan).then(()=>{const x=load(K.u,[]).find(z=>String(z.id)===b.dataset.id);gambar();toast(x&&x.aktif?'Akun diaktifkan':'Akun dinonaktifkan')}).catch(er=>toast(er.message,1));
    });
    gambar();
  },

  /* ----- Admin: laporan ----- */
  adminLaporan(){
    if(!wajibLogin(true))return;
    $('#sampai').value=tglLokal(new Date());$('#dari').value=tglLokal(Date.now()-30*864e5);
    const gambar=()=>{
      const a=new Date($('#dari').value+'T00:00:00'),b=new Date($('#sampai').value+'T23:59:59');
      if(isNaN(a)||isNaN(b)||a>b)return toast('Rentang tanggal tidak valid',1);
      const U=load(K.u,[]);
      const O=semuaOrder().filter(o=>{const t=new Date(o.tanggal);return t>=a&&t<=b&&o.status!=='dibatalkan'});
      const lunas=O.filter(o=>o.bayar),omzet=lunas.reduce((s,o)=>s+o.total,0);
      $('#ringkas').innerHTML=[['Jumlah pesanan',O.length],['Pesanan lunas',lunas.length],['Total omzet',rp(omzet)],['Rata-rata / pesanan',rp(lunas.length?omzet/lunas.length:0)]].map(([x,y])=>`<div class="stat"><small>${x}</small><b>${y}</b></div>`).join('');
      const m={};O.forEach(o=>o.items.forEach(i=>{m[i.nama]=m[i.nama]||{q:0,r:0};m[i.nama].q+=i.qty;m[i.nama].r+=i.qty*i.harga}));
      const top=Object.entries(m).sort((x,y)=>y[1].q-x[1].q).slice(0,5);
      $('#terlaris').innerHTML=top.length?top.map(([n,v],i)=>`<tr><td>${i+1}</td><td>${esc(n)}</td><td>${v.q}</td><td>${rp(v.r)}</td></tr>`).join(''):'<tr><td colspan="4" style="text-align:center;color:var(--mute)">Belum ada penjualan di periode ini</td></tr>';
      $('#tabelLaporan').innerHTML=O.length?O.sort((x,y)=>y.tanggal.localeCompare(x.tanggal)).map(o=>`<tr><td>#${o.id}</td><td>${tgl(o.tanggal)}</td><td>${esc((U.find(x=>x.id===o.userId)||{}).nama||'-')}</td><td>${badge(o.status)}</td><td>${badge(o.bayar?'lunas':'belum')}</td><td>${rp(o.total)}</td></tr>`).join(''):'<tr><td colspan="6" style="text-align:center;color:var(--mute)">Tidak ada pesanan.</td></tr>';
    };
    $('#dari').onchange=gambar;$('#sampai').onchange=gambar;
    $('#btnCetak').onclick=()=>window.print();
    gambar();
  }
};

document.addEventListener('DOMContentLoaded',()=>{
  seed();renderNav();renderFooter();adminNav();
  const f=HALAMAN[document.body.dataset.page];
  if(f)f();
});
