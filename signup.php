<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        :root {
            --primary: #2d3436;
            --accent: #0984e3;
            --soft-bg: #f8f9fa;
        }

        body { 
            background-color: #ffffff; 
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
        }

        .vh-100-lg { min-height: 100vh; }

        /* Left Side: Visual/Branding (Hidden on Mobile) */
        .auth-visual {
            background: linear-gradient(135deg, var(--primary) 0%, #000 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: white;
            padding: 40px;
        }

        .brand-logo {
            font-size: 2.5rem;
            font-weight: 800;
            letter-spacing: -1px;
            margin-bottom: 20px;
        }

        /* Right Side: Form */
        .auth-form-container {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            background: #fff;
        }

        .form-wrapper { width: 100%; max-width: 400px; }

        .form-label { font-weight: 600; color: #444; font-size: 0.85rem; }

        .form-control {
            border: 1px solid #e1e1e1;
            padding: 12px;
            border-radius: 10px;
            background: var(--soft-bg);
        }

        .form-control:focus {
            background: #fff;
            border-color: var(--accent);
            box-shadow: 0 0 0 4px rgba(9, 132, 227, 0.1);
        }

        .btn-signup {
            background: var(--primary);
            color: #fff;
            font-weight: 700;
            border: none;
            padding: 14px;
            border-radius: 10px;
            width: 100%;
            margin-top: 10px;
            transition: 0.3s;
        }

        .btn-signup:hover { background: #000; transform: translateY(-2px); }

        @media (max-width: 991px) {
            .auth-visual { display: none; } /* Hide split on small screens */
            .vh-100-lg { min-height: auto; }
        }
    </style>
</head>
<body>

<div class="container-fluid p-0">
    <div class="row g-0 vh-100-lg">
        
        <div class="col-lg-6 auth-visual d-none d-lg-flex">
            <div class="text-center">
                <div class="brand-logo"><i class="bi bi-book-half me-2"></i>BOOKZA</div>
                <h2 class="fw-bold mb-3">Welcome to our community</h2>
                <p class="text-white-50 fs-5">Start your journey with us in just a few clicks.</p>
            </div>
        </div>

        <div class="col-lg-6 auth-form-container">
            <div class="form-wrapper">
                <div class="mb-5">
                    <h3 class="fw-bold text-dark">Sign Up</h3>
                    <p class="text-muted small">Please enter your details to create an account.</p>
                </div>

                <form id="signupForm" action="signup_action.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label text-uppercase">Full Name</label>
                        <input type="text" name="name" id="name" class="form-control" placeholder="Enter your name">
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-uppercase">Email Address</label>
                        <input type="email" name="email" id="email" class="form-control" placeholder="name@company.com">
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-uppercase">Password</label>
                        <input type="password" name="password" id="pass" class="form-control" placeholder="••••••••">
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-uppercase">Confirm Password</label>
                        <input type="password" id="confirm_pass" class="form-control" placeholder="••••••••">
                    </div>

                    <button type="submit" class="btn-signup">Create Account</button>
                    
                    <div class="text-center mt-4">
                        <span class="text-muted small">Already have an account? </span>
                        <a href="login.php" class="text-primary fw-bold small text-decoration-none">Login</a>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.getElementById('signupForm').addEventListener('submit', function(e) {
        const name = document.getElementById('name').value.trim();
        const email = document.getElementById('email').value.trim();
        const pass = document.getElementById('pass').value;
        const confirm = document.getElementById('confirm_pass').value;

        if (!name || !email || !pass || !confirm) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Required',
                text: 'All fields are mandatory.',
                confirmButtonColor: '#2d3436'
            });
        } else if (pass.length < 8) {
            e.preventDefault();
            Swal.fire({
                icon: 'info',
                title: 'Security',
                text: 'Password must be at least 8 characters.',
                confirmButtonColor: '#2d3436'
            });
        } else if (pass !== confirm) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Passwords do not match.',
                confirmButtonColor: '#2d3436'
            });
        }
    });
</script>
</body>
</html>