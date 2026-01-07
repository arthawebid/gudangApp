<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="/dashboard">GudangApp</a>

        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto">

                {{-- MENU ADMIN --}}
                @if(auth()->user()->role === 'admin')
                    <li class="nav-item">
                        <a class="nav-link" href="/users">
                            👤 Users (Staff)
                        </a>
                    </li>
                @endif

                {{-- MENU STAFF --}}
                @if(auth()->user()->role === 'staff')
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            📦 Pengolahan Gudang
                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="/products">Data Barang</a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="/warehouses">Data Gudang</a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="/stock-in">Barang Masuk</a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="/stock-out">Barang Keluar</a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="/reports">Laporan Stok</a>
                            </li>
                        </ul>
                    </li>
                @endif

            </ul>

            <span class="navbar-text text-white me-3">
                {{ auth()->user()->name }} ({{ auth()->user()->role }})
            </span>

            <form action="/logout" method="POST">
                @csrf
                <button class="btn btn-danger btn-sm">Logout</button>
            </form>
        </div>
    </div>
</nav>
