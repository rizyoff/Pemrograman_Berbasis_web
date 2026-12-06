<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login | My Daily Journal</title>
    <link rel="icon" href="img/logo.png" />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css"
    />

    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous"
    />
  </head>
  <body class="bg-primary-subtle"> 

    <div class="container mt-5 pt-5">
      <div class="row">
          <div class="col-12 col-sm-8 col-md-6 m-auto">
              <div class="card border-0 shadow rounded-5">
                  <div class="card-body">
                      monggo login slur
                  </div>
              </div>
              	<div class="text-center mb-3">
                <i class="bi bi-person-circle h1 display-4"></i>
                <p>Daily Journal rizky ganteng</p>
                <hr />
              </div>

              <!-- form inputan -->
              <form action="" method="post" id="tempat_login">
                <div class="mb-3">
                  <label for="user" class="form-label">Username</label>
                  <input type="text" name="user" class="form-control" id="user">
                 
                </div>
                <div class="mb-3">
                  <label for="password" class="form-label">Password</label>
                  <input type="password" name="password" class="form-control" id="password">
                </div>
                 <div class="text-center my-3 d-grid">
                  <button class="btn btn-danger rounded-4">Login</button>
                </div>
              </form>
          </div>
      </div>
    </div>

    <?php
      //set variable username dan password dummy
      $username = "admin";
      $password = "123456";

      //check apakah ada request dengan method POST yang dilakukan
      if ($_SERVER["REQUEST_METHOD"] == "POST") {
         
           // ambil nilai input 
        $userInput = $_POST['user'];
        $passInput = $_POST['password'];

        // Cek username kosong
        if ($userInput == "") {
            echo "Username tidak boleh kosong!";
            exit; // hentikan proses
        }

        // Cek password kosong
        if ($passInput == "") {
            echo "Password tidak boleh kosong!";
            exit; // hentikan proses
        }

        //jika lolos semua validasi 
        //tampilkan isi dari variable array POST menggunakan perulangan
        foreach($_POST as $key => $val){
            echo $key . " : " . $val . "<br>";
        }

        //jika lolos semua validasi 
        //check apakah username dan password yang di POST sama dengan data dummy
        if ($userInput == $username AND $passInput == $password) {
            echo "Username dan Password Benar";
        } else {
            echo "Username dan Password Salah";
        }
        
      };
      ?>

    <script>
      document.getElementById("tempat_login").addEventListener("submit", function(event) {
          const user = document.getElementById("user").value.trim();
          const pass = document.getElementById("password").value.trim();  

          // Cek username kosong
          if (user === "") {
              alert("Username tidak boleh kosong!");
              event.preventDefault(); // stop submit (stop kirim data dari form ke server)
              return;
          }

          // Cek password kosong
          if (pass === "") {
              alert("Password tidak boleh kosong!");
              event.preventDefault(); // stop submit (stop kirim data dari form ke server)
              return;
          }

          // Jika lolos semua validasi, form akan submit (kirim data dari form ke server)
      });
    </script>

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script>
    
  </body>
</html>