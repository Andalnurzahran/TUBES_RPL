<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - BRZYLE Perfume</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        html,body{
            width:100%;
            height:100%;
            font-family:"Plus Jakarta Sans",sans-serif;
            background:#F3F4F6;
        }

        body{
            overflow:hidden;
        }

        .auth-card{
            width:100vw;
            height:100vh;
            display:flex;
        }

        /* ==========================
            PANEL KIRI
        ========================== */

        .brand-panel{
            width:40%;
            background:#F69FBB;
            display:flex;
            flex-direction:column;
            justify-content:center;
            align-items:center;
            text-align:center;
            padding:70px;
        }

        .brand-name{
            font-size:60px;
            font-weight:700;
            letter-spacing:4px;
            color:#933A5D;
        }

        .brand-sub{
            margin-top:10px;
            font-size:18px;
            letter-spacing:6px;
            color:#7A2947;
            font-weight:600;
        }

        .brand-tagline{
            margin-top:35px;
            max-width:320px;
            font-size:16px;
            color:#7A2947;
            line-height:1.8;
        }

        /* ==========================
            PANEL KANAN
        ========================== */

        .form-panel{
            width:60%;
            background:#fff;
            display:flex;
            justify-content:center;
            align-items:center;
        }

        .login-box{
            width:100%;
            max-width:420px;
        }

        .form-heading{
            font-size:38px;
            font-weight:700;
            color:#111827;
            margin-bottom:10px;
        }

        .form-subheading{
            color:#6B7280;
            margin-bottom:40px;
            line-height:1.6;
        }

        .field{
            margin-bottom:20px;
        }

        .field label{
            display:block;
            font-size:14px;
            font-weight:600;
            color:#374151;
            margin-bottom:8px;
        }

        .field input{
            width:100%;
            height:52px;
            padding:0 18px;
            border-radius:10px;
            border:1px solid #E5E7EB;
            background:#F9FAFB;
            font-size:15px;
            transition:.2s;
        }

        .field input:focus{
            outline:none;
            border-color:#F69FBB;
            background:#fff;
            box-shadow:0 0 0 4px rgba(246,159,187,.15);
        }

        .field input.error{
            border-color:#B3261E;
            background:#FDECEA;
        }

        .alert{
            padding:14px 16px;
            border-radius:10px;
            margin-bottom:20px;
            font-size:14px;
        }

        .alert-error{
            background:#FDECEA;
            color:#B3261E;
        }

        .alert-success{
            background:#EAF6EC;
            color:#1E7A34;
        }

        .btn-login{
            width:100%;
            height:54px;
            border:none;
            border-radius:10px;
            background:#F69FBB;
            color:#fff;
            font-size:16px;
            font-weight:700;
            cursor:pointer;
            transition:.3s;
            box-shadow:0 12px 25px rgba(246,159,187,.35);
        }

        .btn-login:hover{
            background:#EB82A5;
            transform:translateY(-2px);
        }

        /* ==========================
            MODAL POPUP
        ========================== */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }

        .modal-overlay.show {
            display: flex;
            animation: fadeIn 0.3s ease;
        }

        .modal {
            background: white;
            border-radius: 16px;
            width: 90%;
            max-width: 400px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
            animation: slideUp 0.4s ease;
            overflow: hidden;
        }

        .modal-header {
            background: #F69FBB;
            padding: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .modal-header svg {
            width: 24px;
            height: 24px;
            stroke: white;
            stroke-width: 2;
        }

        .modal-header h3 {
            color: white;
            font-size: 18px;
            font-weight: 700;
            margin: 0;
        }

        .modal-body {
            padding: 32px 24px;
            text-align: center;
        }

        .modal-icon {
            width: 64px;
            height: 64px;
            background: #FDECEA;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }

        .modal-icon svg {
            width: 32px;
            height: 32px;
            stroke: #B3261E;
            stroke-width: 2;
        }

        .modal-icon.warning {
            background: #FEF3C7;
        }

        .modal-icon.warning svg {
            stroke: #D97706;
        }

        .modal-title {
            font-size: 20px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 8px;
        }

        .modal-message {
            color: #6B7280;
            line-height: 1.6;
            margin-bottom: 24px;
        }

        .modal-button {
            background: #F69FBB;
            color: white;
            border: none;
            border-radius: 10px;
            padding: 14px 28px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
            min-width: 120px;
        }

        .modal-button:hover {
            background: #EB82A5;
        }

        /* ==========================
            ANIMASI
        ========================== */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
            20%, 40%, 60%, 80% { transform: translateX(5px); }
        }

        .shake {
            animation: shake 0.5s ease;
        }

        /* ==========================
            RESPONSIVE
        ========================== */

        @media(max-width:900px){

            body{
                overflow:auto;
            }

            .auth-card{
                flex-direction:column;
            }

            .brand-panel{
                width:100%;
                height:35%;
                padding:40px;
            }

            .form-panel{
                width:100%;
                height:65%;
                padding:40px 25px;
            }

            .brand-name{
                font-size:42px;
            }

            .form-heading{
                font-size:30px;
            }

            .modal {
                width: 95%;
                max-width: 350px;
            }
        }

    </style>
</head>

<body>

<!-- Modal Popup untuk Error Login -->
<div class="modal-overlay" id="errorModal">
    <div class="modal">
        <div class="modal-header">
            <svg viewBox="0 0 24 24" fill="none">
                <path d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z"/>
                <path d="M12 8V12"/>
                <path d="M12 16H12.01"/>
            </svg>
            <h3>Login Gagal</h3>
        </div>
        <div class="modal-body">
            <div class="modal-icon">
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z"/>
                    <path d="M15 9L9 15"/>
                    <path d="M9 9L15 15"/>
                </svg>
            </div>
            <h4 class="modal-title">Username atau Password Salah</h4>
            <p class="modal-message">
                Mohon periksa kembali kredensial Anda. Pastikan username dan password yang dimasukkan sudah benar.
            </p>
            <button class="modal-button" onclick="hideModal('errorModal')">
                OK, Mengerti
            </button>
        </div>
    </div>
</div>

<!-- Modal Popup untuk Validasi Form -->
<div class="modal-overlay" id="validationModal">
    <div class="modal">
        <div class="modal-header">
            <svg viewBox="0 0 24 24" fill="none">
                <path d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z"/>
                <path d="M12 8V12"/>
                <path d="M12 16H12.01"/>
            </svg>
            <h3>Form Tidak Lengkap</h3>
        </div>
        <div class="modal-body">
            <div class="modal-icon warning">
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z"/>
                    <path d="M12 8V12"/>
                    <path d="M12 16H12.01"/>
                </svg>
            </div>
            <h4 class="modal-title">Username dan Password Wajib Diisi</h4>
            <p class="modal-message" id="validationMessage">
                Mohon lengkapi semua field yang diperlukan sebelum melanjutkan.
            </p>
            <button class="modal-button" onclick="hideModal('validationModal')">
                OK, Mengerti
            </button>
        </div>
    </div>
</div>

<div class="auth-card">

    <div class="brand-panel">

        <div class="brand-name">
            BRZYLE
        </div>

        <div class="brand-sub">
            PERFUME
        </div>

        <div class="brand-tagline">
            
        </div>

    </div>

    <div class="form-panel">

        <div class="login-box">

            <div class="form-heading">
                Hallo, Selamat Datang
            </div>

            <div class="form-subheading">
                Silakan masukkan kredensial Anda untuk melanjutkan.
            </div>

            @if(session("status"))
                <div class="alert alert-success">
                    {{ session("status") }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-error" style="display: none;">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}" id="loginForm" novalidate>
                @csrf

                <div class="field">
                    <label>Username</label>
                    <input
                        type="text"
                        name="username"
                        id="username"
                        value="{{ old('username') }}"
                        placeholder="Masukkan username"
                        autofocus>
                </div>

                <div class="field">
                    <label>Password</label>
                    <input
                        type="password"
                        name="password"
                        id="password"
                        placeholder="••••••••">
                </div>

                <button class="btn-login" type="submit" id="submitBtn">
                    Login
                </button>

            </form>

        </div>

    </div>

</div>

<script>
    

        // Tambahkan event listener untuk form submission
        const loginForm = document.getElementById('loginForm');
        const submitBtn = document.getElementById('submitBtn');
        
        submitBtn.addEventListener('click', function(e) {
            e.preventDefault();
            validateForm();
        });

        // Validasi real-time saat input berubah
        document.getElementById('username').addEventListener('input', clearError);
        document.getElementById('password').addEventListener('input', clearError);
    

    // Fungsi untuk validasi form
    function validateForm() {
        const username = document.getElementById('username').value.trim();
        const password = document.getElementById('password').value.trim();
        let isValid = true;
        let errorMessage = '';

        // Reset error state
        clearError();

        // Validasi username
        if (!username) {
            markFieldError('username', 'Username wajib diisi');
            isValid = false;
            errorMessage += '• Username wajib diisi<br>';
        }

        // Validasi password
        if (!password) {
            markFieldError('password', 'Password wajib diisi');
            isValid = false;
            errorMessage += '• Password wajib diisi<br>';
        }

        // Jika form tidak valid
        if (!isValid) {
            // Update pesan validasi
            if (errorMessage.includes('Username') && errorMessage.includes('Password')) {
                document.getElementById('validationMessage').innerHTML = 'Mohon lengkapi semua field yang diperlukan:<br><br>' + errorMessage;
            } else {
                document.getElementById('validationMessage').innerHTML = errorMessage;
            }
            
            // Tampilkan modal validasi
            showModal('validationModal');
            
            // Tambahkan efek shake pada form
            document.getElementById('loginForm').classList.add('shake');
            setTimeout(() => {
                document.getElementById('loginForm').classList.remove('shake');
            }, 500);
            
            return false;
        }

        // Jika form valid, submit form
        document.getElementById('loginForm').submit();
        return true;
    }

    // Fungsi untuk menandai field error
    function markFieldError(fieldId, message) {
        const field = document.getElementById(fieldId);
        const label = field.parentElement.querySelector('label');
        
        field.classList.add('error');
        field.setAttribute('title', message);
        
        // Tambahkan efek visual pada label
        label.style.color = '#B3261E';
        
        // Focus ke field yang error
        field.focus();
    }

    // Fungsi untuk membersihkan error state
    function clearError() {
        const inputs = document.querySelectorAll('input');
        inputs.forEach(input => {
            input.classList.remove('error');
            const label = input.parentElement.querySelector('label');
            if (label) {
                label.style.color = '#374151';
            }
        });
    }

    // Fungsi untuk menampilkan modal
    function showModal(modalId) {
        const modal = document.getElementById(modalId);
        modal.classList.add('show');
        // Auto close setelah 5 detik
        setTimeout(() => {
            hideModal(modalId);
        }, 5000);
    }

    // Fungsi untuk menyembunyikan modal
    function hideModal(modalId) {
        const modal = document.getElementById(modalId);
        modal.classList.remove('show');
    }

    // Close modal dengan klik di luar
    document.querySelectorAll('.modal-overlay').forEach(modal => {
        modal.addEventListener('click', function(e) {
            if (e.target === this) {
                hideModal(this.id);
            }
        });
    });

    // Close modal dengan tombol ESC
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            document.querySelectorAll('.modal-overlay').forEach(modal => {
                if (modal.classList.contains('show')) {
                    hideModal(modal.id);
                }
            });
        }
    });

    // Validasi saat user menekan Enter di input
    document.getElementById('username').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            validateForm();
        }
    });

    document.getElementById('password').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            validateForm();
        }
    });
</script>

</body>
</html>
