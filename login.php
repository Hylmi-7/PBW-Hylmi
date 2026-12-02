<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login | ARCANON COLLECTION</title>
    <link rel="icon" href="unnamed.png" />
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
  <body> 
  <nav class="navbar navbar-expand-lg bg-secondary-subtle sticky-top">
      <div class="container">
        <a class="navbar-brand fw-bold">ARCANON COLLECTION</a>
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarSupportedContent"
          aria-controls="navbarSupportedContent"
          aria-expanded="false"
          aria-label="Toggle navigation"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0 text-dark">
            <li class="nav-item mb-2 mb-lg-0">
              <a
                class="nav-link btn btn-outline-light d-inline-block text-start ms-lg-2 px-3"
                href="index.html#home"
                >Home</a
              >
            </li>
            <li class="nav-item mb-2 mb-lg-0">
              <a
                class="nav-link btn btn-outline-light d-inline-block text-start ms-lg-2 px-3"
                href="index.html#Diecast"
                >Diecast</a
              >
            </li>
            <li class="nav-item mb-2 mb-lg-0">
              <a
                class="nav-link btn btn-outline-light d-inline-block text-start ms-lg-2 px-3"
                href="index.html#gallery"
                >Gallery</a
              >
            </li>
            <li class="nav-item mb-2 mb-lg-0">
              <a
                class="nav-link btn btn-outline-light d-inline-block text-start ms-lg-2 px-3"
                href="index.html#schedule"
                >Schedule</a
              >
            </li>
            <li class="nav-item mb-2 mb-lg-0">
              <a
                class="nav-link btn btn-outline-light d-inline-block text-start ms-lg-2 px-3"
                href="index.html#Profile"
                >Profile</a
              >
            </li>
            <li class="nav-item mb-2 mb-lg-0">
              <a
                class="nav-link btn btn-outline-light d-inline-block text-start ms-lg-2 px-3"
                href="login.php"
                >Login</a
              >
            </li>
            <li class="nav-item mb-2 mb-lg-0 ms-lg-2">
              <button id="darkBtn" class="btn btn-dark" title="Dark Mode">
                <i class="bi bi-moon-stars-fill"></i>
              </button>
              <button id="lightBtn" class="btn btn-danger" title="Light Mode">
                <i class="bi bi-brightness-high-fill"></i>
              </button>
            </li>
          </ul>
        </div>
      </div>
    </nav>
    <?php
include "koneksi.php"; // Include koneksi.php untuk menghubungkan ke database
?>

   <div class="container mt-5 pt-5">
     <div class="row">
       <div class="col-12 col-sm-8 col-md-6 m-auto">
         <div class="card border-0 bg-secondary-subtle shadow rounded-5">
           <div class="card-body">
             <div class="text-center mb-3">
               <i class="bi bi-person-circle h1 display-4"></i>
               <p>ARCANON COLLECTION</p>
               <hr />
             </div>
             <form action="" method="post" id="loginForm">
               <input
                 type="text"
                 name="user"
                 id="user"
                 class="form-control my-4 py-2 rounded-4 bg-secondary-subtle shadow-sm"
                 placeholder="Username"
               />
               <input
                 type="password"
                 name="pass"
                 id="pass"
                 class="form-control my-4 py-2 rounded-4 bg-secondary-subtle shadow-sm"
                 placeholder="Password"
               /> 
               <div class="text-center my-3 d-grid">
                 <button class="btn btn-danger rounded-4">Login</button>
               </div>
             </form>
            </div>
           </div>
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
        $passInput = $_POST['pass'];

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
    }
    ?>

    <script>
      document.getElementById("loginForm").addEventListener("submit", function(event) {
          const user = document.getElementById("user").value.trim();
          const pass = document.getElementById("pass").value.trim();  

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
<script type="text/javascript">
      const darkBtn = document.getElementById("darkBtn");
      const lightBtn = document.getElementById("lightBtn");

      // Tombol DARK MODE (background gelap, teks terang)
      darkBtn.addEventListener("click", function () {
        document.documentElement.setAttribute("data-bs-theme", "dark");
        document.body.classList.add("bg-dark", "text-white");

        // Ubah Navbar
        const navbar = document.querySelector("nav");
        navbar.classList.remove("bg-secondary-subtle");
        navbar.classList.add("bg-dark", "navbar-dark");

        // Ubah semua Section yang memakai bg-secondary-subtle
        document
          .querySelectorAll("section.bg-secondary-subtle")
          .forEach((sec) => {
            sec.classList.remove("bg-secondary-subtle");
            sec.classList.add("bg-black", "text-white", "dark-section");
          });

        // Ubah Card & kotak putih di Profile
        document.querySelectorAll(".card").forEach((card) => {
          card.classList.add("bg-dark", "text-white");
        });
        const profileBox = document.querySelector("#Profile .bg-white");
        if (profileBox) {
          profileBox.classList.remove("bg-white");
          profileBox.classList.add("bg-dark", "text-white");
        }

        // Ubah teks & ikon yang memakai text-dark menjadi text-white
        document.querySelectorAll(".text-dark").forEach((el) => {
          el.classList.remove("text-dark");
          el.classList.add("text-white", "dark-text-swap");
        });
      });

      // Tombol LIGHT MODE (background terang, teks gelap - default)
      lightBtn.addEventListener("click", function () {
        document.documentElement.setAttribute("data-bs-theme", "light");
        document.body.classList.remove("bg-dark", "text-white");

        // Kembalikan Navbar
        const navbar = document.querySelector("nav");
        navbar.classList.remove("bg-dark", "navbar-dark");
        navbar.classList.add("bg-secondary-subtle");

        // Kembalikan semua Section ke bg-secondary-subtle
        document.querySelectorAll(".dark-section").forEach((sec) => {
          sec.classList.remove("bg-black", "text-white", "dark-section");
          sec.classList.add("bg-secondary-subtle");
        });

        // Kembalikan Card & kotak Profile ke putih
        document.querySelectorAll(".card").forEach((card) => {
          card.classList.remove("bg-dark", "text-white");
        });
        const profileBox = document.querySelector("#Profile .bg-dark");
        if (profileBox) {
          profileBox.classList.remove("bg-dark", "text-white");
          profileBox.classList.add("bg-white");
        }

        // Kembalikan teks & ikon ke text-dark
        document.querySelectorAll(".dark-text-swap").forEach((el) => {
          el.classList.remove("text-white", "dark-text-swap");
          el.classList.add("text-dark");
        });
      });
    </script>

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script> 
  </body>
</html>