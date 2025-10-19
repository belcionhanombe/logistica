<style>
    /* MENU BASE */
    .menu-bar {
        background: #f4f7fb;
        border-bottom: 2px solid #ddd;
    }
    .menu-container {
        display: flex;
        justify-content: space-around;
        align-items: center;
        gap: 30px;
        padding: 12px 20px;
    }
    .menu-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-decoration: none;
        color: #333;
        font-weight: 500;
        transition: all .2s ease;
    }
    .menu-item:hover {
        color: #007bff;
        transform: scale(1.06);
    }
    .menu-item .icon {
        font-size: 22px; /* tamanho ajustado desktop */
        margin-bottom: 4px;
    }
    .menu-item span.label {
        font-size: 14px;
    }
    .menu-item.active {
        background: #fff;
        border-radius: 10px;
        padding: 8px 14px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        color: #007bff;
    }

    /* ===== MOBILE ===== */
    .menu-toggle {
        display: none;
        font-size: 26px;
        cursor: pointer;
        padding: 10px 20px;
    }
    .menu-container.mobile {
        display: none;
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
        padding: 15px;
        position: fixed;
        top: 0;
        right: -250px;
        width: 220px;
        height: 100%;
        background: #fff;
        box-shadow: -2px 0 6px rgba(0,0,0,0.15);
        transition: right .3s ease;
        z-index: 999;
    }
    .menu-container.mobile.open {
        right: 0;
    }
    /* só ícones no mobile */
    .menu-container.mobile .menu-item span.label {
        display: none;
    }
    .menu-container.mobile .menu-item .icon {
        font-size: 26px;
    }

    @media (max-width: 768px) {
        .menu-container.desktop {
            display: none;
        }
        .menu-toggle {
            display: block;
        }
    }
    @media (min-width: 769px) {
        .menu-container.mobile {
            display: none !important;
        }
    }
</style>

<div class="menu-bar">
    <!-- Botão hamburguer -->
    <div class="menu-toggle" onclick="toggleMenu()">☰</div>

    <!-- Menu Desktop -->
    <div class="menu-container desktop">
        <a href="{{ route('importacao') }}" class="menu-item">
            <span class="icon">📦</span>
            <span class="label">Importação</span>
        </a>
        <a href="{{ route('exportacao') }}" class="menu-item">
            <span class="icon">📊</span>
            <span class="label">Exportação</span>
        </a>
        <a href="{{ route('links') }}" class="menu-item">
            <span class="icon">🔗</span>
            <span class="label">Links</span>
        </a>
        <a href="{{ route('file') }}" class="menu-item">
            <span class="icon">📁</span>
            <span class="label">Ficheiros</span>
        </a>
         <a href="{{ route('pedido') }}" class="menu-item">
            <span class="icon">🧾</span>
            <span class="label">Pedido de Fundo</span>
        </a>
        <a href="{{ route('admin') }}" class="menu-item">
            <span class="icon">⚙️</span>
            <span class="label">Admin</span>
        </a>
        <a href="{{ route('logout') }}" class="menu-item">
            <span class="icon">🚪</span>
            <span class="label">Sair</span>
        </a>
    </div>
    <!-- Menu Mobile -->
    <div class="menu-container mobile" id="mobileMenu">
        <a href="{{ route('importacao') }}" class="menu-item">📦</a>
        <a href="{{ route('exportacao') }}" class="menu-item">📊</a>
        <a href="{{ route('links') }}" class="menu-item">🔗</a>
        <a href="{{ route('file') }}" class="menu-item">📁</a>
        <a href="{{ route('ficheiros') }}" class="menu-item">🧾</a>
        <a href="{{ route('admin') }}" class="menu-item">⚙️</a>
        <a href="{{ route('logout') }}" class="menu-item">🚪</a>
    </div>
</div>

<script>
    function toggleMenu() {
        document.getElementById('mobileMenu').classList.toggle('open');
    }
</script>
