<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - TP Admin E-Commerce</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #0f172a;
            color: #f8fafc;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background-color: #1e293b;
            border: 1px solid #334155;
            border-radius: 1rem;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.5);
            max-width: 420px;
            width: 100%;
        }
        .btn-google {
            background-color: #ffffff;
            color: #1e293b;
            font-weight: 600;
            border: 1px solid #cbd5e1;
            transition: all 0.2s ease-in-out;
        }
        .btn-google:hover {
            background-color: #f1f5f9;
            color: #0f172a;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>
<body>
    <div class="login-card p-4 p-sm-5 text-center">
        <div class="mb-4">
            <span class="badge bg-primary px-3 py-2 fs-6 mb-2">TP-ADMIN</span>
            <h3 class="fw-bold mt-2 mb-1">Sign In</h3>
            <p class="text-secondary small">Klik tombol di bawah ini untuk masuk ke dashboard.</p>
        </div>

        @if(session('error'))
            <div class="alert alert-danger text-start small mb-3">
                {{ session('error') }}
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert-success text-start small mb-3">
                {{ session('success') }}
            </div>
        @endif

        <div class="d-grid my-4">
            <a href="{{ url('/redirect/google') }}" class="btn btn-google py-2.5 d-flex align-items-center justify-content-center gap-2">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M18.7511 10.1944C18.7511 9.47495 18.6915 8.82579 18.5714 8.20239H10.1788V11.6133H15.0014C14.7925 12.7305 14.1613 13.6895 13.2084 14.3313V16.6023H16.1014C17.7971 15.0413 18.7511 12.7405 18.7511 10.1944Z" fill="#4285F4"/>
                    <path d="M10.1788 18.7501C12.5895 18.7501 14.6133 17.9571 16.1014 16.6023L13.2084 14.3313C12.4084 14.8713 11.3854 15.2023 10.1788 15.2023C7.8488 15.2023 5.8778 13.6303 5.1708 11.4923H2.1708V13.8163C3.6588 16.7413 6.6778 18.7501 10.1788 18.7501Z" fill="#34A853"/>
                    <path d="M5.1708 11.4923C4.9898 10.9523 4.8878 10.3753 4.8878 9.77332C4.8878 9.17132 4.9898 8.59432 5.1708 8.05432V5.73032H2.1708C1.5648 6.94232 1.2228 8.31132 1.2228 9.77332C1.2228 11.2353 1.5648 12.6043 2.1708 13.8163L5.1708 11.4923Z" fill="#FBBC05"/>
                    <path d="M10.1789 4.34432C11.4929 4.34432 12.6739 4.79532 13.6019 5.67332L16.1669 3.10832C14.6079 1.65432 12.5839 0.796326 10.1789 0.796326C6.6779 0.796326 3.6589 2.80533 2.1709 5.73033L5.1709 8.05433C5.8779 5.91633 7.8489 4.34432 10.1789 4.34432Z" fill="#EA4335"/>
                </svg>
                <span>Sign in with Google</span>
            </a>
        </div>

        <p class="text-secondary text-xs mb-0">Tugas Proyek e-Commerce UNIKOM</p>
    </div>
</body>
</html>
