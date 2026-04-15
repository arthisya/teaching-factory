    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login | Teaching Factory</title>
         <link rel="icon" type="image/png" href="{{ asset('assets/img/LogoPCR.png') }}">
        <!-- Bootstrap 4 CSS -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
        <style>
            body {
                background-color: #f8f9fa;
                height: 100vh;
                display: flex;
                justify-content: center;
                align-items: center;
                font-family: 'Segoe UI', sans-serif;
            }

            .login-card {
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
                border-radius: 10px;
                border: none;
            }

            .card-header {
                background-color: #2c3e50;
                color: white;
                border-top-left-radius: 10px !important;
                border-top-right-radius: 10px !important;
                text-align: center;
                padding: 1.5rem;
                border: none;
            }

            .card-body {
                padding: 2rem;
            }

            .form-control {
                border-radius: 6px;
                border: 1px solid #dee2e6;
                padding: 0.75rem;
                font-size: 0.95rem;
            }

            .form-control:focus {
                border-color: #2c3e50;
                box-shadow: 0 0 0 0.2rem rgba(44, 62, 80, 0.25);
            }

            .btn-primary {
                border-radius: 6px;
                background-color: #2c3e50;
                border: none;
                padding: 0.75rem;
                font-weight: 500;
                transition: all 0.3s ease;
            }

            .btn-primary:hover {
                background-color: #1a252f;
                transform: translateY(-2px);
                box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
            }

            .btn-primary:active {
                transform: translateY(0);
            }

            .card-footer {
                text-align: center;
                background-color: transparent;
                padding: 1rem 2rem 2rem 2rem;
                border-top: none;
                font-size: 0.9rem;
                color: #6c757d;
            }

            .card-footer a {
                color: #2c3e50;
                font-weight: 500;
                text-decoration: none;
            }

            .card-footer a:hover {
                text-decoration: underline;
            }

            .alert-danger {
                border-radius: 6px;
                border-left: 4px solid #dc3545;
                padding: 0.75rem 1rem;
            }

            .text-danger {
                font-size: 0.85rem;
                margin-top: 0.25rem;
            }

            .brand-logo {
                display: flex;
                align-items: center;
                justify-content: center;
                margin-bottom: 0.5rem;
            }

            .brand-logo i {
                font-size: 1.8rem;
                margin-right: 10px;
                color: #3498db;
            }

            .brand-logo h3 {
                margin: 0;
                font-weight: 600;
            }

            .header-subtitle {
                font-size: 0.95rem;
                opacity: 0.9;
                margin-top: 0.25rem;
            }
        </style>
    </head>
    <body>

        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-5 col-lg-4">
                    <div class="card login-card">
                        <div class="card-header">
                            <div class="brand-logo">
                                <i class="fas fa-university"></i>
                                <h3>Teaching Factory</h3>
                            </div>
                            <p class="header-subtitle">Campus Marketplace Platform</p>
                        </div>

                        <div class="card-body">
                            <!-- Flash message untuk login gagal -->
                            @if (session('error'))
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    {{ session('error') }}
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            @endif

                            <form method="POST" action="{{ route('auth.login') }}">
                                @csrf
                                <div class="form-group">
                                    <label for="username" class="form-label font-weight-bold">Username</label>
                                    <input type="text" class="form-control" id="username" name="username"
                                        value="{{ old('username') }}" placeholder="Enter your username" required>
                                    @error('username')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="password" class="form-label font-weight-bold">Password</label>
                                    <input type="password" class="form-control" id="password" name="password"
                                        placeholder="Enter your password" required>
                                    @error('password')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mt-4">
                                    <button type="submit" class="btn btn-primary btn-block">Login</button>
                                </div>
                            </form>
                        </div>

                    <div class="card-footer">
                        <p class="mb-0">Don't have an account? 
                            <a href="{{ route('register') }}">Register</a>
                        </p>
                    </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bootstrap 4 JS and dependencies -->
        <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>
        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        
        <script>
            // Form submission loading state
            $(document).ready(function() {
                $('form').submit(function(e) {
                    var $submitBtn = $(this).find('button[type="submit"]');
                    var originalText = $submitBtn.html();
                    
                    // Show loading state
                    $submitBtn.html('<span class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>Logging in...');
                    $submitBtn.prop('disabled', true);
                    
                    // Simulate loading
                    setTimeout(function() {
                        $submitBtn.html(originalText);
                        $submitBtn.prop('disabled', false);
                    }, 1500);
                });
            });
        </script>
    </body>
    </html>