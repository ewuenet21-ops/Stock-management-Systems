<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">

  <title>Stock Management System</title>

  <link rel="icon" href="https://www.freeiconspng.com/uploads/sales-icon-7.png">

  <!-- Custom fonts for this template-->
  <link href="../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

  <!-- Custom styles for this template-->
  <link href="../css/sb-admin-2.min.css" rel="stylesheet">

  <!-- Custom CSS for header and animations -->
  <style>
    .header-container {
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
      background-color: #f8f9fc;
    }

    .header-icon {
      width: 50px; /* Adjust the icon size */
      margin: 0 20px; /* Space between the icon and h1 */
      animation: bounce 1.5s infinite; /* Bounce animation for icon */
    }

    h1 {
      font-size: 2rem;
      font-family: 'Nunito', sans-serif;
      color: #83a8ec; /* Blue color */
      text-align: center;
      animation: fadeIn 2s ease-in-out; /* Fade-in animation for h1 */
    }

    /* Custom styles for the login icon */
    .login-icon {
      font-size: 3rem;
      color: #4e73df;
      margin-bottom: 10px;
      transition: transform 0.3s ease, color 0.3s ease; /* Smooth transition for hover effects */
    }

    /* Icon hover effect */
    .login-icon:hover {
      transform: scale(1.2); /* Scale icon on hover */
      color: #2e59d9;
    }

    h2 {
      font-size: 1.75rem;
      font-weight: bold;
      color: #4e73df;
      margin-top: 10px;
      text-align: center;
      animation: fadeIn 1s ease-in-out;
    }

    /* Bounce animation for icons */
    @keyframes bounce {
      0%, 20%, 50%, 80%, 100% {
        transform: translateY(0);
      }
      40% {
        transform: translateY(-10px);
      }
      60% {
        transform: translateY(-5px);
      }
    }

    /* Fade-in animation */
    @keyframes fadeIn {
      from {
        opacity: 0;
      }
      to {
        opacity: 1;
      }
    }
  </style>
</head>

<body class="bg-gradient-primary">

  <!-- Header Section with Icons and Title -->
  <div class="header-container">
    <img src="download.jpg" alt="Stock Management Icon" class="header-icon" />
    <h1>InfinEth Stock Management System</h1>
    <img src="download.jpg" alt="Stock Management Icon" class="header-icon" />
  </div>

  <!-- Rest of your login form goes here -->
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-xl-10 col-lg-12 col-md-9">
        <div class="card o-hidden border-0 shadow-lg my-5">
          <div class="card-body p-0">
            <div class="row shadow">
              <div class="col-lg-6 d-none d-lg-block bg-login-image"></div>
              <div class="col-lg-6">
                <div class="p-5">
                  <!-- Updated Login Icon and Heading -->
                  <div class="text-center">
                    <i class="fas fa-key login-icon"></i>
                    <h2>Login</h2>
                  </div>

                  <form class="user" role="form" action="processlogin.php" method="post">
                    <div class="form-group">
                      <input class="form-control form-control-user" placeholder="Username" name="user" type="text" autofocus>
                    </div>
                    <div class="form-group">
                      <input class="form-control form-control-user" placeholder="Password" name="password" type="password" value="">
                    </div>
                    <div class="form-group">
                      <div class="custom-control custom-checkbox small">
                        <input type="checkbox" class="custom-control-input" id="customCheck">
                        <label class="custom-control-label" for="customCheck">Remember Me</label>
                      </div>
                    </div>
                    <button class="btn btn-primary btn-user btn-block" type="submit" name="btnlogin">Login</button>
                    <hr>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap core JavaScript-->
  <script src="../vendor/jquery/jquery.min.js"></script>
  <script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

  <!-- Core plugin JavaScript-->
  <script src="../vendor/jquery-easing/jquery.easing.min.js"></script>

  <!-- Custom scripts for all pages-->
  <script src="../js/sb-admin-2.min.js"></script>

</body>

</html>
