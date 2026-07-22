<!DOCTYPE html>
<html>
<head>
    <title>Login Inventaris Lab</title>

    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <style>

    body{
        background: linear-gradient(
            135deg,
            #800000,
            #5c0000
        );
        min-height:100vh;
        display:flex;
        justify-content:center;
        align-items:center;
        font-family:'Segoe UI',sans-serif;
    }

    .login-card{
        border:none;
        border-radius:15px;
        overflow:hidden;
        box-shadow:0 10px 30px rgba(0,0,0,0.3);
    }

    .login-header{
        background:#800000;
        color:white;
        text-align:center;
        font-size:24px;
        font-weight:bold;
        padding:18px;
    }

    .card-body{
        background:white;
        padding:30px;
    }

    .logo{
        text-align:center;
        font-size:60px;
        margin-bottom:15px;
    }

    .logo-login{
    width:120px;
    height:120px;
    object-fit:cover;

    background:white;
    padding:10px;

    border-radius:50%;

    box-shadow:
        0 8px 20px rgba(0,0,0,.25);

    border:3px solid #f8f9fa;

    margin-bottom:10px;
}

    .form-control{
        border-radius:10px;
        height:45px;
    }

    .form-control:focus{
        border-color:#800000;
        box-shadow:0 0 0 0.2rem rgba(128,0,0,.25);
    }

    .btn-maroon{
        background:#800000;
        color:white;
        border:none;
        border-radius:10px;
        height:45px;
        font-weight:bold;
    }

    .btn-maroon:hover{
        background:#660000;
        color:white;
    }

    .footer-text{
        text-align:center;
        margin-top:15px;
        color:#666;
        font-size:14px;
    }


    </style>

</head>
<body>

<div class="container">

    <div class="row justify-content-center">

        <div class="col-md-4">

            <div class="card login-card">

                <div class="login-header">
                    Inventaris Laboratorium
                </div>

                <div class="card-body">

                    <div class="text-center mb-3">

                    <img
                    src="<?= base_url('assets/img/logo.jpg') ?>"
                    class="logo-login">

                    </div>

                    <?php if($this->session->flashdata('error')) : ?>

                    <div class="alert alert-danger">
                        <?= $this->session->flashdata('error'); ?>
                    </div>

                    <?php endif; ?>

                    <form action="<?= site_url('auth/login'); ?>" method="post">

                        <div class="mb-3">

                            <label class="form-label">
                                Email
                            </label>

                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                placeholder="Masukkan Email"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Password
                            </label>

                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                placeholder="Masukkan Password"
                                required>

                        </div>

                        <button
                            type="submit"
                            class="btn btn-maroon w-100">

                            Login

                        </button>

                    </form>

                    <div class="footer-text">
                        Sistem Inventaris Laboratorium
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>