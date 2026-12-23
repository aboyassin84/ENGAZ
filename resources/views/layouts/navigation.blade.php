
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top border-bottom shadow-sm">
    <div class="container-fluid px-3">
        <!-- اللوجو -->
        <a class="navbar-brand d-flex align-items-center" href="{{ route('dashboard') }}">
            <img src="{{ asset('/img/logoo.png') }}" alt="Logo" class="me-2" style="height: 40px; width: auto; object-fit: contain;" />
            <span class="d-none d-md-inline fw-bold">إدارة المستندات</span>
        </a>

        <!-- زر القائمة للشاشات الصغيرة -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- محتوى القائمة -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <!-- القوائم الرئيسية -->
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <!-- المستندات -->
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('documents.index') }}">
                        <i class="fas fa-file-alt me-1"></i> المستندات
                    </a>
                </li>

                <!-- المشاريع -->
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('projects.index') }}">
                        <i class="fas fa-project-diagram me-1"></i> المشاريع
                    </a>
                </li>

                <!-- التصنيفات -->
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('categories.index') }}">
                        <i class="fas fa-folder me-1"></i> التصنيفات
                    </a>
                </li>
            </ul>

            <!-- القوائم اليمنى (تغيير اللغة والمستخدم) -->
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <!-- تغيير اللغة -->
                @can('منظومة')
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#"
                            id="languageDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            @if (app()->getLocale() === 'ar')
                                <i class="fas fa-globe text-success me-2"></i> ع
                            @else
                                <i class="fas fa-globe text-primary me-2"></i> En
                            @endif
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                            <li>
                                <a class="dropdown-item d-flex align-items-center"
                                    href="{{ route('change.language', ['lang' => 'ar']) }}">
                                    <i class="fas fa-globe text-success me-2"></i> العربية
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center"
                                    href="{{ route('change.language', ['lang' => 'en']) }}">
                                    <i class="fas fa-globe text-primary me-2"></i> English
                                </a>
                            </li>
                        </ul>
                    </li>
                @endcan

                <!-- قائمة المستخدم -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center" href="#"
                        id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-user-circle me-2"></i> {{ Auth::user()->name }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                        <li>
                            <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                <i class="fas fa-user-edit me-2"></i> {{ __('Profile') }}
                            </a>
                        </li>
                            @if(Auth::check() && (Auth::user()->role === 'admin' || Auth::user()->role === 'purchase_manager'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('admin.users.relations') }}">
                                        <i class="fas fa-user-cog me-1"></i> إدارة الصلاحيات
                                    </a>
                                </li>
                            @endif
                        @can('منظومة')
                            <li>
                                <a class="dropdown-item" href="{{ route('permissions.index') }}">
                                    <i class="fas fa-key me-2"></i> {{ __('الصلاحيات') }}
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('register') }}">
                                    <i class="fas fa-user-plus me-2"></i> {{ __('إضافة مستخدم') }}
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('users.index') }}">
                                    <i class="fas fa-users me-2"></i> {{ __('إدارة المستخدمين') }}
                                </a>
                            </li>
                        @endcan
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item">
                                    <i class="fas fa-sign-out-alt me-2"></i> {{ __('Log Out') }}
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- CSS مخصص -->
<style>
    /* تحسين الـ navbar */
    .navbar {
        padding: 0.5rem 1rem;
        background: linear-gradient(90deg, #212529, #343a40);
        z-index: 1050;
    }

    .navbar-brand {
        font-size: 1.25rem;
        transition: transform 0.2s;
    }

    .navbar-brand:hover {
        transform: scale(1.05);
    }

    .nav-link {
        color: #ffffff !important;
        font-weight: 500;
        padding: 0.5rem 1rem;
        transition: background-color 0.2s, color 0.2s;
    }

    .nav-link:hover {
        background-color: rgba(255, 255, 255, 0.1);
        border-radius: 0.25rem;
    }

    .dropdown-menu {
        background-color: #343a40;
        border: none;
        border-radius: 0.5rem;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        min-width: 200px;
    }

    .dropdown-item {
        color: #ffffff;
        padding: 0.75rem 1.5rem;
        transition: background-color 0.2s;
    }

    .dropdown-item:hover {
        background-color: #495057;
    }

    /* تحسين قائمة المستخدم المنسدلة */
    .dropdown-menu-end {
        background: linear-gradient(135deg, #343a40, #495057);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .dropdown-item i {
        color: #17a2b8; /* لون أيقونات لطيف (سماوي) */
    }

    .dropdown-item:hover i {
        color: #ffffff;
    }

    /* تأثير الجرس (للاستخدام المستقبلي) */
    .bell-shake {
        animation: shake 0.5s infinite;
        color: #ffffff;
        font-size: 1.25rem;
    }

    @keyframes shake {
        0% { transform: translateX(0); }
        25% { transform: translateX(-3px) rotate(-5deg); }
        50% { transform: translateX(3px) rotate(5deg); }
        75% { transform: translateX(-3px) rotate(-5deg); }
        100% { transform: translateX(0); }
    }

    /* استجابة للهواتف */
    @media (max-width: 991px) {
        .navbar-nav {
            padding: 0.5rem;
        }

        .nav-item {
            margin: 0.25rem 0;
        }

        .nav-link {
            font-size: 1.1rem;
            padding: 0.75rem 1rem;
            display: flex;
            align-items: center;
        }

        .dropdown-menu {
            background-color: #212529;
            margin: 0.25rem 0;
            border-radius: 0.25rem;
        }

        .navbar-brand img {
            height: 35px;
        }

        .navbar-brand span {
            font-size: 1rem;
        }

        /* جعل العناصر الأربعة (مستندات، مشاريع، تصنيفات، مستخدم) بدون قوائم منسدلة */
        .navbar-nav .dropdown-toggle::after {
            display: none; /* إخفاء السهم في قائمة المستخدم على الهاتف */
        }

        .navbar-nav .dropdown-menu {
            position: static;
            float: none;
            width: 100%;
            margin: 0;
            padding: 0.5rem 0;
            background: transparent;
            box-shadow: none;
        }

        .dropdown-item {
            padding-left: 2rem; /* إزاحة للعناصر الفرعية */
        }
    }

    /* استجابة للتابلت */
    @media (min-width: 768px) and (max-width: 991px) {
        .nav-link {
            font-size: 1rem;
        }

        .dropdown-menu {
            min-width: 180px;
        }
    }

    /* تحسين العرض على الشاشات الكبيرة */
    @media (min-width: 992px) {
        .navbar-nav.mx-auto {
            gap: 1.5rem;
        }
    }
</style>
