<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="csrf-token" content="{{ csrf_token() }}"><meta name="theme-color" content="#4778e8"><link rel="manifest" href="{{ asset('manifest.webmanifest') }}"><link rel="apple-touch-icon" href="{{ asset('icons/kasierin.svg') }}"><script>try{document.documentElement.dataset.theme=localStorage.getItem("kasierin-theme")==="dark"?"dark":"light"}catch(e){}</script><title>@yield('title','Kasierin') · Kasierin</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"><link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet"><style>:root{--ink:#182338;--muted:#7b8798;--line:#e8edf4;--blue:#4778e8;--bg:#f5f7fb}body{background:var(--bg);color:var(--ink);font:14px system-ui,sans-serif}.sidebar{width:238px;background:#fff;border-right:1px solid var(--line);position:fixed;inset:0 auto 0 0;padding:25px 16px}.brand{font-size:23px;font-weight:800;color:var(--ink);text-decoration:none;display:block;margin:0 8px 30px}.brand span{display:block;font-size:9px;letter-spacing:2px;color:#9aa4b3}.side-link{display:flex;gap:12px;padding:11px 12px;margin:4px 0;border-radius:10px;text-decoration:none;color:#687588;font-weight:600}.side-link:hover,.side-link.active{background:#edf3ff;color:var(--blue)}.main{margin-left:238px;padding:28px 34px;max-width:1600px}.topline{display:flex;justify-content:space-between;color:var(--muted);margin-bottom:28px}h1{font-size:26px;font-weight:800;letter-spacing:-.7px}.sub{color:var(--muted)}.card{border:1px solid var(--line);border-radius:15px;box-shadow:0 4px 18px #23385b08}.page-head{display:flex;justify-content:space-between;align-items:center;gap:16px;margin-bottom:22px}.form-control,.form-select{border-color:#e1e7ef;padding:10px 12px;border-radius:9px}.table>:not(caption)>*>*{padding:13px 12px;border-bottom-color:var(--line)}.table thead th{font-size:10px;color:#929dad;letter-spacing:1px}.user-chip{display:flex;align-items:center;gap:10px}.user-avatar{width:34px;height:34px;border-radius:50%;display:grid;place-items:center;background:#edf3ff;color:#376fda;font-weight:800}.user-meta{line-height:1.25}.user-meta strong{display:block;color:var(--ink)}.user-meta small{color:var(--muted)}@media(max-width:800px){.sidebar{position:static;width:auto;padding:12px}.sidebar nav{display:flex;overflow:auto}.side-link{white-space:nowrap}.main{margin:0;padding:20px 14px}.page-head{align-items:flex-start;flex-direction:column}}
/* Consistent navy navigation and soft blue workspace surfaces */
:root{--bg:#f2f6fc;--line:#e3eaf4;--blue:#356ed8}
body{background:var(--bg)}
.sidebar{background:linear-gradient(165deg,#10294b 0%,#15365f 58%,#1c477c 100%)!important;color:#e8f0fb}
.sidebar .brand{color:#fff!important}
.sidebar .brand span{color:#9db9df!important}
.sidebar .side-link{color:#c0d0e5}
.sidebar .side-link>i{color:#91acd0}
.sidebar .side-link:hover{background:#ffffff10;border-color:#ffffff12;color:#fff}
.sidebar .side-link.active{background:linear-gradient(100deg,#477fe7,#356bd1);border-color:#78a2ed;color:#fff;box-shadow:0 7px 18px #071c3a35}
.sidebar .side-link.active>i{color:#fff}
.sidebar .user-avatar{background:#315887!important;color:#eaf2ff!important}
.sidebar .user-meta strong{color:#fff!important}
.sidebar .user-meta small{color:#a9bfdc!important}
.sidebar .mt-4{border-color:#ffffff25!important}
.sidebar .mt-4 .btn-outline-secondary{border-color:#ffffff35!important;background:#ffffff0b!important;color:#dce8f8!important}
.sidebar>p{color:#91a9c8!important}
.main{background:var(--bg);min-height:100vh}
.topline{color:#71819a}
.card{background:#fff;border-color:#e3eaf4;box-shadow:0 7px 24px rgba(25,48,82,.045)}
.page-head h1{color:#1a2c45}
html[data-theme="dark"] .sidebar{background:linear-gradient(165deg,#0d203a 0%,#122d4e 60%,#183b68 100%)!important}
html[data-theme="dark"] .main{background:#111b29}
html[data-theme="dark"] .card{background:#1b293c;border-color:#2b3d55}
</style><style>
html[data-theme="dark"] body{background:#111b29;color:#e5ebf4;color-scheme:dark}
html[data-theme="dark"] .sidebar{background:#172335;border-color:#293a51;box-shadow:8px 0 28px rgba(0,0,0,.12)}
html[data-theme="dark"] .brand{color:#edf3fc}
html[data-theme="dark"] .brand span,html[data-theme="dark"] .sub,html[data-theme="dark"] .topline{color:#8e9db2}
html[data-theme="dark"] .side-link{color:#aab7c9}
html[data-theme="dark"] .side-link:hover,html[data-theme="dark"] .side-link.active{background:#263c5e;color:#a9c4ff}
html[data-theme="dark"] .main{color:#e5ebf4}
html[data-theme="dark"] .card,html[data-theme="dark"] .table,html[data-theme="dark"] .dropdown-menu{background:#1b293c;color:#e5ebf4;border-color:#2b3d55}
html[data-theme="dark"] .table{--bs-table-bg:transparent;--bs-table-color:#dce5f1;--bs-table-border-color:#2c3d53}
html[data-theme="dark"] .table thead th{color:#91a2ba}
html[data-theme="dark"] .form-control,html[data-theme="dark"] .form-select{background:#202f44;color:#e5ebf4;border-color:#3a4c65}
html[data-theme="dark"] .form-control::placeholder{color:#8292a8}
html[data-theme="dark"] .user-avatar{background:#293f62;color:#b7ceff}
html[data-theme="dark"] .user-meta strong{color:#edf3fc}
html[data-theme="dark"] .btn-outline-secondary{color:#c5d0df;border-color:#46566d}
html[data-theme="dark"] .btn-outline-secondary:hover{background:#2b3c53}
html[data-theme="dark"] .alert{filter:brightness(.85)}
.theme-switch{border:1px solid var(--line,#e8edf4);background:#fff;color:#64748b;border-radius:9px;width:36px;height:36px;display:grid;place-items:center}
html[data-theme="dark"] .theme-switch{background:#223249;color:#d9e5f7;border-color:#3a4c65}
.side-link{border:1px solid transparent;transition:background .18s,color .18s}
.side-link.active{border-color:#e0eaff}
</style><style>
/* Shared workspace refinement for POS, catalog, inventory and management modules */
:root{--blue:#356ed8;--line:#e5ebf3}
.sidebar{z-index:20;box-shadow:8px 0 28px rgba(27,47,82,.035);background:linear-gradient(180deg,#fff,#fbfcff)}
.brand{font-size:24px;letter-spacing:-1.2px}
.side-link{min-height:44px;border:1px solid transparent;transition:background .18s,border-color .18s,color .18s}
.side-link.active{border-color:#dfe9fb;font-weight:700}
.main{max-width:1600px;padding-top:30px;padding-bottom:40px}
.topline{position:sticky;top:0;z-index:10;padding:12px 0;background:color-mix(in srgb,var(--bg) 90%,transparent);backdrop-filter:blur(12px)}
h1{letter-spacing:-1px}
.card{border-radius:15px;box-shadow:0 5px 22px rgba(27,47,82,.035);overflow:hidden}
.btn{border-radius:9px;font-weight:600}
.btn-primary{background:#356ed8;border-color:#356ed8}
.btn-primary:hover{background:#285bb8;border-color:#285bb8}
.form-control,.form-select{min-height:42px}
.form-control:focus,.form-select:focus{border-color:#7da2ed;box-shadow:0 0 0 .2rem rgba(71,120,232,.13)}
.table-responsive{border-radius:10px;overscroll-behavior-x:contain}
.table>:not(caption)>*>*{vertical-align:middle}
button:focus-visible,a:focus-visible,input:focus-visible,select:focus-visible{outline:3px solid rgba(71,120,232,.3);outline-offset:2px}
@media(max-width:800px){
 .sidebar{position:sticky;top:0;width:100%;padding:10px 12px;box-shadow:0 5px 18px rgba(27,47,82,.05)}
 .brand{margin:0 6px 9px;font-size:21px}
 .sidebar nav{display:flex;gap:5px;overflow-x:auto;overscroll-behavior-x:contain;padding-bottom:3px;scrollbar-width:thin}
 .side-link{flex:0 0 auto;margin:0;padding:9px 11px;font-size:12px}
 .sidebar>.mt-4{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-top:9px!important;padding:0 6px!important}
 .sidebar>.mt-4 .user-chip{min-width:0}
 .sidebar>.mt-4 form{margin:0!important;width:auto!important}
 .sidebar>.mt-4 form button{width:auto!important}
 .sidebar>p{display:none}
 .main{padding:15px 13px 28px}
 .topline{margin-bottom:18px;font-size:11px}
 .page-head{gap:10px}
 .page-head h1{font-size:22px}
 .card{border-radius:12px}
}
@media(max-width:420px){
 .user-meta strong{max-width:115px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
 .topline{gap:8px}
 .main{padding-left:11px;padding-right:11px}
}
html[data-theme="dark"] .sidebar{background:#172335;box-shadow:8px 0 28px rgba(0,0,0,.12)}
html[data-theme="dark"] .card{box-shadow:0 7px 25px rgba(0,0,0,.12)}
html[data-theme="dark"] .side-link.active{border-color:#304b73}
html[data-theme="dark"] .topline{background:rgba(17,27,41,.9)}
@media(prefers-reduced-motion:reduce){*,*:before,*:after{scroll-behavior:auto!important;transition:none!important}}
</style><style>
/* Kasierin navigation palette: deep blue workspace with clear active state */
.sidebar{background:linear-gradient(165deg,#10294b 0%,#15365f 58%,#1c477c 100%)!important;border:0!important;box-shadow:10px 0 32px rgba(16,41,75,.12)!important;color:#e8f0fb}
.sidebar:before{content:"";position:absolute;inset:0;pointer-events:none;opacity:.12;background:radial-gradient(circle at 100% 0,#82adf3,transparent 38%),linear-gradient(180deg,transparent 65%,#071b34)}
.sidebar>*{position:relative;z-index:1}
.sidebar .brand{color:#fff!important;letter-spacing:-1.2px}
.sidebar .brand span{color:#9db9df!important}
.nav-heading{margin:0 10px 10px;color:#829fc4;font-size:9px;font-weight:800;letter-spacing:1.7px}
.sidebar nav{display:grid;gap:5px}
.sidebar .side-link{display:flex;align-items:center;gap:12px;min-height:45px;margin:0;padding:10px 12px;border:1px solid transparent;border-radius:10px;color:#c0d0e5;font-size:12px;font-weight:600;transition:background .18s,border-color .18s,color .18s,transform .18s}
.sidebar .side-link>i{width:20px;text-align:center;color:#91acd0;font-size:15px;transition:color .18s}
.sidebar .side-link:hover{background:#ffffff10;border-color:#ffffff12;color:#fff;transform:translateX(2px)}
.sidebar .side-link:hover>i{color:#c4d9fa}
.sidebar .side-link.active{background:linear-gradient(100deg,#477fe7,#356bd1);border-color:#78a2ed;color:#fff;box-shadow:0 7px 18px #071c3a55}
.sidebar .side-link.active>i{color:#fff}
.sidebar .mt-4{border-top:1px solid #ffffff1b;padding-top:17px!important}
.sidebar .user-avatar{background:#315887!important;color:#eaf2ff!important;border:1px solid #7398c8}
.sidebar .user-meta strong{color:#fff!important}
.sidebar .user-meta small{color:#a9bfdc!important}
.sidebar .mt-4 .btn-outline-secondary{width:100%;border-color:#ffffff35!important;background:#ffffff0b!important;color:#dce8f8!important}
.sidebar .mt-4 .btn-outline-secondary:hover{background:#ffffff18!important;color:#fff!important}
.sidebar>p{color:#91a9c8!important}
html[data-theme="dark"] .sidebar{background:linear-gradient(165deg,#0d203a 0%,#122d4e 60%,#183b68 100%)!important}
html[data-theme="dark"] .sidebar .side-link.active{background:linear-gradient(100deg,#477fe7,#356bd1);color:#fff}
@media(max-width:800px){
 .sidebar{background:linear-gradient(100deg,#10294b,#194477)!important;box-shadow:0 7px 22px rgba(16,41,75,.17)!important}
 .sidebar .brand{margin-bottom:9px}
 .sidebar .nav-heading{display:none}
 .sidebar nav{display:flex;gap:6px;overflow-x:auto;padding:2px 0 5px;scrollbar-width:none}
 .sidebar nav::-webkit-scrollbar{display:none}
 .sidebar .side-link{flex:0 0 auto;min-height:39px;padding:8px 11px;font-size:11px}
 .sidebar .side-link.active{box-shadow:0 3px 12px #071c3a55}
 .sidebar .mt-4{border-top:1px solid #ffffff20}
}
</style>@stack('styles')</head><body><aside class="sidebar"><a class="brand" href="{{ route('dashboard') }}">kasierin.<span>STORE MANAGEMENT</span></a><div class="nav-heading">MENU UTAMA</div><nav><a class="side-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><i class="bi bi-grid-1x2-fill"></i><span>Ringkasan</span></a><a class="side-link {{ request()->routeIs('pos.*') ? 'active' : '' }}" href="{{ route('pos.index') }}"><i class="bi bi-calculator-fill"></i><span>Kasir / POS</span></a>@if(auth()->user()->hasRole(['owner','admin']))<a class="side-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}"><i class="bi bi-box-seam-fill"></i><span>Produk</span></a><a class="side-link {{ request()->routeIs('purchases.*') ? 'active' : '' }}" href="{{ route('purchases.index') }}"><i class="bi bi-truck"></i><span>Pembelian</span></a>@endif<a class="side-link {{ request()->route('module') === 'transactions' ? 'active' : '' }}" href="{{ route('modules.show','transactions') }}"><i class="bi bi-receipt-cutoff"></i><span>Transaksi</span></a><a class="side-link {{ request()->route('module') === 'inventory' ? 'active' : '' }}" href="{{ route('modules.show','inventory') }}"><i class="bi bi-boxes"></i><span>Inventori</span></a><a class="side-link {{ request()->route('module') === 'reports' ? 'active' : '' }}" href="{{ route('modules.show','reports') }}"><i class="bi bi-bar-chart-line-fill"></i><span>Laporan</span></a><a class="side-link {{ request()->route('module') === 'settings' ? 'active' : '' }}" href="{{ route('modules.show','settings') }}"><i class="bi bi-sliders"></i><span>Pengaturan</span></a></nav><div class="mt-4 px-2"><div class="user-chip"><span class="user-avatar">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</span><span class="user-meta"><strong>{{ auth()->user()->name }}</strong><small>{{ \App\Models\User::ROLES[auth()->user()->role] ?? 'Pengguna' }}</small></span></div><form method="POST" action="{{ route('logout') }}" class="mt-3">@csrf<button class="btn btn-sm btn-outline-secondary w-100"><i class="bi bi-box-arrow-right me-1"></i> Keluar</button></form></div><p class="small text-secondary mt-4 px-2">Kelola Toko, Lebih Mudah.</p></aside><main class="main"><div class="topline"><span>Workspace / @yield('title','Ringkasan')</span><span class="d-flex align-items-center gap-2">{{ now()->format('d/m/Y') }} <button class="theme-switch" id="themeToggle" type="button" aria-label="Ganti tema" title="Ganti tema"><i class="bi bi-moon"></i></button><button class="theme-switch" id="installApp" type="button" hidden aria-label="Install Kasierin" title="Install Kasierin"><i class="bi bi-download"></i></button></span></div>@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif@if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif@if($errors->any())<div class="alert alert-danger"><strong>Periksa input:</strong><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif@yield('content')</main>@stack('scripts')<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script><script>const themeKey="kasierin-theme";const setTheme=(mode)=>{document.documentElement.dataset.theme=mode;const icon=document.querySelector("#themeToggle i");if(icon)icon.className=mode==="dark"?"bi bi-sun":"bi bi-moon"};setTheme(localStorage.getItem(themeKey)||"light");document.getElementById("themeToggle")?.addEventListener("click",()=>{const next=document.documentElement.dataset.theme==="dark"?"light":"dark";localStorage.setItem(themeKey,next);setTheme(next)});</script><script>
if ('serviceWorker' in navigator && (location.protocol === 'https:' || location.hostname === 'localhost')) {
  window.addEventListener('load', () => navigator.serviceWorker.register('/sw.js').catch(() => {}));
}
let kasierinInstallPrompt;
window.addEventListener('beforeinstallprompt', event => {
  event.preventDefault(); kasierinInstallPrompt = event;
  const button = document.getElementById('installApp'); if (button) button.hidden = false;
});
document.getElementById('installApp')?.addEventListener('click', async () => {
  if (!kasierinInstallPrompt) return;
  kasierinInstallPrompt.prompt(); await kasierinInstallPrompt.userChoice;
  kasierinInstallPrompt = null; document.getElementById('installApp').hidden = true;
});
</script></body></html>