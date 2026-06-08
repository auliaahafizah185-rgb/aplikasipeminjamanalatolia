<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Peminjaman Alat</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        body{
    background: linear-gradient(135deg,#4f46e5,#2563eb);
}

.login-box{
    width:420px;
}

.card{
    border:none;
    border-radius:15px;
    overflow:hidden;
}

.card-header{
    background:#007bff;
    color:white;
    text-align:center;
    padding:20px;
}

.login-logo a{
    color:white;
    font-size:38px;
    font-weight:700;
}

.btn-primary{
    border-radius:8px;
    font-weight:600;
}

.form-control{
    height:45px;
}
    </style>
</head>
<body class="hold-transition login-page">

<div class="login-box">

    <div class="login-logo">
        <a href="/">
            <b>Peminjaman</b> Alat
        </a>
    </div>

    <div class="card shadow-lg">

        <div class="card-header">
            <h4 class="mb-0">
                <i class="fas fa-tools"></i> Login Sistem
            </h4>
        </div>

        <div class="card-body login-card-body">

            <p class="login-box-msg">
                Silakan login menggunakan username dan password
            </p>

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('login.proses') }}" method="POST">
                @csrf

                <!-- Username -->
                <div class="input-group mb-3">
                    <input
                        type="text"
                        name="username"
                        class="form-control"
                        placeholder="Masukkan Username"
                        required>

                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-user"></span>
                        </div>
                    </div>
                </div>

                <!-- Password -->
                <div class="input-group mb-3">
                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Masukkan Password"
                        required>

                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-lock"></span>
                        </div>
                    </div>
                </div>

                <button
                    type="submit"
                    class="btn btn-primary btn-block">

                    <i class="fas fa-sign-in-alt"></i>
                    Login
                </button>

            </form>

        </div>

    </div>

</div>

</body>
</html>