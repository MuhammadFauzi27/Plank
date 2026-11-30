@extends('layouts.plank')

@section('title', 'Board')

@section('content')
    <div class="plank-app">

        <!-- SIDEBAR -->
        <aside class="plank-sidebar">
            <div class="brand">
                <div class="brand-icon">P</div>
                <span>Plank</span>
                <span class="brand-tag">Workspace</span>
            </div>

            <div class="workspace-label">
                WORKSPACE
                <span>+</span>
            </div>

            <nav class="sidebar-menu">
                <a href="#" class="sidebar-link active">
                    <span>▦</span> Boards
                </a>

                <a href="#" class="sidebar-link">
                    <span>♙</span> Anggota Tim
                </a>

                <a href="#" class="sidebar-link">
                    <span>⌁</span> Sprint Velocity
                </a>

                <a href="#" class="sidebar-link">
                    <span>▣</span> Jadwal Deadline
                </a>
            </nav>

            <div class="workspace-label favorite-label">
                BOARD FAVORIT
            </div>

            <nav class="sidebar-menu">
                <a href="#" class="sidebar-link favorite active">
                    <span class="favorite-dot"></span>
                    Sprint UTS Frontend
                </a>

                <a href="#" class="sidebar-link favorite">
                    <span class="favorite-dot green"></span>
                    API Laravel Backend
                </a>
            </nav>

            <div class="sidebar-bottom">
                <a href="#" class="sidebar-link">
                    ⚙ Pengaturan
                </a>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="plank-main">

            <!-- TOP NAVBAR -->
            <header class="plank-navbar">
                <div class="navbar-left">
                    <button class="nav-item active">Plank</button>
                    <a href="#" class="nav-item">Boards</a>
                    <a href="#" class="nav-item">Recent</a>
                    <a href="#" class="nav-item">Starred</a>
                    <a href="#" class="nav-item">Templates</a>
                </div>

                <div class="navbar-right">
                    <div class="search-box">
                        🔍
                        <input type="text" placeholder="Cari tugas atau board...">
                    </div>

                    <button class="plank-btn-primary">
                        + Buat Board Baru
                    </button>

                    <button class="icon-btn">♧</button>

                    <div class="profile">
                        <div class="avatar">F</div>
                        <div>
                            <strong>{{ Auth::user()->name }}</strong>
                            <small>Owner</small>
                        </div>
                    </div>
                </div>
            </header>

            <!-- BOARD HEADER -->
            <section class="board-header">
                <div class="breadcrumb">
                    Home <span>›</span> Boards <span>›</span>
                    <strong>Pengembangan Web Plank</strong>
                </div>

                <div class="board-title-row">
                    <div>
                        <h1>Pengembangan Web Plank (UTS Pemrograman Web)</h1>

                        <div class="board-meta">
                        <span class="meta-pill">
                            ● Pemilik: {{ Auth::user()->name }}
                        </span>

                            <span class="meta-pill sprint">
                            Sprint Aktif #2
                        </span>
                        </div>
                    </div>

                    <div class="board-actions">
                        <div class="member-avatars">
                            <div class="member-avatar">F</div>
                            <div class="member-avatar second">D</div>
                            <div class="member-avatar third">R</div>
                        </div>

                        <button class="outline-btn">
                            + Tambah Anggota
                        </button>
                    </div>
                </div>

                <div class="board-toolbar">
                    <div class="search-box board-search">
                        🔍
                        <input type="text" placeholder="Cari judul tugas di board ini...">
                    </div>

                    <button class="filter-btn">☰ Prioritas</button>
                    <button class="filter-btn">♙ Penanggung Jawab</button>
                    <button class="filter-btn">● Semua Kolom Aktif (4)</button>

                    <button class="plank-btn-primary add-column">
                        + Tambah Kolom
                    </button>
                </div>
            </section>

            <!-- KANBAN -->
            <section class="kanban-board">

                <!-- TODO -->
                <div class="kanban-column">
                    <div class="column-header">
                        <div class="column-title">
                            <span class="column-dot todo-dot"></span>
                            <strong>To Do</strong>
                            <small>3</small>
                        </div>

                        <button class="column-more">＋ ···</button>
                    </div>

                    <div class="task-card">
                        <div class="task-labels">
                            <span class="label backend">Backend</span>
                            <span class="label setup">Setup</span>
                            <span class="priority high">High</span>
                        </div>

                        <h3>Setup Project Laravel & Breeze Auth</h3>

                        <p>
                            Konfigurasi instalasi awal Laravel 12,
                            Breeze, dan styling Bootstrap 5.
                        </p>

                        <div class="task-info">
                            <span>☑ 3/3</span>
                            <span>☷ 2</span>
                        </div>

                        <div class="task-footer">
                            <span class="due-date">▣ 25 Nov 2026</span>
                            <span class="avatar small">F</span>
                        </div>
                    </div>

                    <div class="task-card">
                        <div class="task-labels">
                            <span class="label database">Database</span>
                            <span class="label backend">Backend</span>
                            <span class="priority medium">Medium</span>
                        </div>

                        <h3>Rancang Database Plank</h3>

                        <p>
                            Struktur tabel users, boards, columns,
                            tasks, labels, dan memberships.
                        </p>

                        <div class="task-info">
                            <span>☑ 1/4</span>
                            <span>☷ 5</span>
                        </div>

                        <div class="task-footer">
                            <span class="due-date">▣ 27 Nov 2026</span>
                            <span class="avatar small second">D</span>
                        </div>
                    </div>

                    <button class="add-task-btn">＋ Tambah Kartu Baru</button>
                </div>

                <!-- IN PROGRESS -->
                <div class="kanban-column">
                    <div class="column-header">
                        <div class="column-title">
                            <span class="column-dot progress-dot"></span>
                            <strong>In Progress</strong>
                            <small>2</small>
                        </div>

                        <button class="column-more">＋ ···</button>
                    </div>

                    <div class="task-card overdue">
                        <div class="task-labels">
                            <span class="label backend">Backend</span>
                            <span class="priority high">High</span>
                        </div>

                        <h3>CRUD TaskController & BoardColumnController</h3>

                        <p>
                            Implementasi sistem CRUD dan validasi
                            untuk pengelolaan task dan kolom.
                        </p>

                        <div class="overdue-warning">
                            ⚠ Lewat Tenggat / Overdue
                        </div>

                        <div class="task-footer">
                            <span class="due-date danger-date">◷ 22 Nov 2026</span>
                            <span class="avatar small second">D</span>
                        </div>
                    </div>

                    <div class="task-card">
                        <div class="task-labels">
                            <span class="label frontend">Frontend</span>
                            <span class="priority medium">Medium</span>
                        </div>

                        <h3>Slicing Tampilan Blade dengan Bootstrap 5</h3>

                        <p>
                            Slicing navbar responsif, layout grid
                            multi-board, modal popup detail task.
                        </p>

                        <div class="task-info">
                            <span>☑ 4/6</span>
                            <span>◉ 3</span>
                        </div>

                        <div class="task-footer">
                            <span class="due-date">▣ 29 Nov 2026</span>
                            <span class="avatar small">F</span>
                        </div>
                    </div>

                    <button class="add-task-btn">＋ Tambah Kartu Baru</button>
                </div>

                <!-- CODE REVIEW -->
                <div class="kanban-column">
                    <div class="column-header">
                        <div class="column-title">
                            <span class="column-dot review-dot"></span>
                            <strong>Code Review</strong>
                            <small>1</small>
                        </div>

                        <button class="column-more">＋ ···</button>
                    </div>

                    <div class="task-card">
                        <div class="task-labels">
                            <span class="label security">Security</span>
                            <span class="label backend">Backend</span>
                            <span class="priority high">High</span>
                        </div>

                        <h3>Implementasi BoardPolicy & Middleware/Auth</h3>

                        <p>
                            Validasi hak akses pengguna agar hanya
                            anggota board yang bisa mengakses board.
                        </p>

                        <div class="task-info">
                            <span>♙ PR #14: feature/board-policy</span>
                        </div>

                        <div class="task-footer">
                            <span class="due-date">▣ 30 Nov 2026</span>
                            <span class="avatar small">F</span>
                        </div>
                    </div>

                    <button class="add-task-btn">＋ Tambah Kartu Baru</button>
                </div>

                <!-- DONE -->
                <div class="kanban-column">
                    <div class="column-header">
                        <div class="column-title">
                            <span class="column-dot done-dot"></span>
                            <strong>Done</strong>
                            <small>2</small>
                        </div>

                        <button class="column-more">＋ ···</button>
                    </div>

                    <div class="task-card">
                        <div class="task-labels">
                            <span class="label setup">Setup</span>
                        </div>

                        <h3>Inisialisasi Repository Git</h3>

                        <p>
                            Membuat repository project dan struktur
                            dasar aplikasi.
                        </p>

                        <div class="task-footer">
                            <span class="due-date">✓ Selesai</span>
                            <span class="avatar small">F</span>
                        </div>
                    </div>

                    <button class="add-task-btn">＋ Tambah Kartu Baru</button>
                </div>

            </section>

            <!-- SPRINT PROGRESS -->
            <footer class="sprint-footer">
                <div class="progress-icon">↗</div>

                <div class="progress-text">
                    <strong>Progress Sprint UTS</strong>
                    <small>4 dari 10 tugas telah selesai (40%).</small>
                </div>

                <div class="progress-bar">
                    <div class="progress-value"></div>
                </div>

                <strong class="progress-percent">40%</strong>
                <small>Selesai</small>
            </footer>

        </main>
    </div>
@endsection
