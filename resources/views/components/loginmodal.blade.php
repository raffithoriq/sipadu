<div id="loginmodal" class="hidden fixed inset-0 z-50 bg-black bg-opacity-50 flex justify-center items-center p-4">
    <div class="container-tight">
        <form class="card shadow-sm border-0 rounded-4" action="{{ route('login') }}" method="POST">
            @csrf
            <!-- Close Button -->
            <div class="flex justify-end">
                <button type="button" id="closeLoginModal" class="text-gray-500 hover:text-red-600 text-xl font-bold">
                    ×
                </button>
            </div>
            <div class="card-body p-4">
                <!-- Header with logo -->
                <div class="text-center mb-4">
                    <h2 class="card-title">Masuk ke Sistem</h2>
                </div>
                <!-- Email -->
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" name="email"
                        placeholder="Masukkan email anda" required>
                    @error('email')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label class="form-label">Kata Sandi</label>
                    <div class="input-group">
                        <input type="password" class="form-control @error('password') is-invalid @enderror"
                            name="password" id="passwordInput" placeholder="Masukkan kata sandi anda" required>
                        <button type="button" class="btn btn-outline-secondary" id="togglePassword" tabindex="-1">
                            👁️
                        </button>
                    </div>
                    @error('password')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Remember Me -->
                <div class="mb-3 d-flex justify-content-between align-items-center">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="remember" name="remember">
                        <label class="form-check-label" for="remember">Ingat saya</label>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="mt-6">
                    <button type="submit" class="btn-primary">
                        Masuk
                    </button>
                </div>

                <!-- Register Link -->
                {{-- <div class="text-center mt-3">
                    <span class="text-muted">Belum punya akun?</span>
                    <a href="{{ route('register') }}" class="text-primary fw-semibold ms-1">
                        Daftar di sini
                    </a>
                </div> --}}
            </div>
        </form>
    </div>
</div>

<style>
    /* Apply a smooth background color and font */
    #loginmodal {
        font-family: 'Poppins', sans-serif;
    }

    /* Center the login form vertically and horizontally */
    #loginmodal .page-center {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        padding: 20px;
    }

    #loginmodal .container-tight {
        width: 100%;
        max-width: 450px;
        margin: 0 auto;
    }

    /* Custom card styling */
    #loginmodal .card {
        background-color: #FFFFFF;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        border-radius: 10px;
        overflow: hidden;
        padding: 30px 40px;
    }

    /* Form title */
    #loginmodal .card-title {
        font-size: 24px;
        font-weight: 600;
        color: #333;
        margin-bottom: 20px;
        text-align: center;
    }

    /* Form labels */
    #loginmodal .form-label {
        font-size: 14px;
        color: #555;
        margin-bottom: 5px;
        display: block;
    }

    /* Input fields */
    #loginmodal .form-control {
        border-radius: 8px;
        border: 1px solid #ccc;
        padding: 12px;
        font-size: 16px;
        margin-bottom: 20px;
        width: 100%;
        box-sizing: border-box;
        transition: all 0.3s ease;
    }

    #loginmodal .form-control:focus {
        border-color: #007BFF;
        box-shadow: 0 0 5px rgba(0, 123, 255, 0.2);
        outline: none;
    }

    /* Button styling */
    #loginmodal .btn-primary {
        background-color: #007BFF;
        border: 1px solid #007BFF;
        border-radius: 8px;
        padding: 12px;
        font-size: 16px;
        color: white;
        width: 100%;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    #loginmodal .btn-primary:hover {
        background-color: #0C4A6E;
        border-color: #0C4A6E;
    }

    /* Link styling */
    #loginmodal .text-primary {
        color: #007BFF;
        font-weight: 600;
        text-decoration: none;
        transition: color 0.3s ease;
    }

    #loginmodal .text-primary:hover {
        color: #0C4A6E;
    }

    #loginmodal .text-muted {
        font-size: 14px;
        color: #777;
    }

    /* Password toggle button */
    #loginmodal #togglePassword {
        border: none;
        background: transparent;
        cursor: pointer;
        font-size: 18px;
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
    }

    /* Input group */
    #loginmodal .input-group {
        position: relative;
    }

    /* Error messages */
    #loginmodal .invalid-feedback {
        font-size: 12px;
        color: #e74c3c;
        margin-top: -15px;
        margin-bottom: 15px;
    }

    /* Remember me checkbox */
    #loginmodal .form-check-input {
        margin-right: 8px;
    }
</style>

<script>
    document.getElementById('togglePassword').addEventListener('click', function() {
        const passwordInput = document.getElementById('passwordInput');
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        this.textContent = type === 'password' ? '👁️' : '🙈';
    });
    // Close modal when "X" is clicked
    document.getElementById('closeLoginModal').addEventListener('click', function() {
        document.getElementById('loginmodal').classList.add('hidden');
    });
</script>
