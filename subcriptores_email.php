<?php
$host = 'localhost';      // Cambia según tu config
$db = 'u668805394_mental_health';  // Cambia según tu BD
$user = 'u668805394_larry';        // Tu usuario de BD
$pass = 'Titoale12@';     // Tu contraseña

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['email'])) {
        $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);

        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $stmt = $pdo->prepare("INSERT INTO emails (email) VALUES 
(:email)");
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            echo '
            <div class="center-wrapper">
              <div class="card">
                <div class="header">
                  <span class="icon">
                    <svg fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                      <path clip-rule="evenodd" d="M18 3a1 1 0 00-1.447-.894L8.763 6H5a3 3 0 000 6h.28l1.771 5.316A1 1 0 008 18h1a1 1 0 001-1v-4.382l6.553 3.276A1 1 0 0018 15V3z" 
fill-rule="evenodd"></path>
                    </svg>
                  </span>
                  <p class="alert">Successful subscription!</p>
                </div>

                <p class="message">
                  Thanks for registering. We have received your email correctly.
                </p>

                <div class="actions">
                  <a class="read" href="../../index.html">
                   Go Home
                  </a>

                  <a class="mark-as-read" href="../../blog.html">
                    Go Blog
                  </a>
                </div>
              </div>
            </div>

            <style>
            body, html {
              height: 100%;
              margin: 0;
              padding: 0;
              font-family: sans-serif;
            }

            .center-wrapper {
              display: flex;
              justify-content: center;
              align-items: center;
              height: 100vh;
              background-color: #f3f4f6;
            }

            .card {
              max-width: 320px;
              border-width: 1px;
              border-color: rgba(219, 234, 254, 1);
              border-radius: 1rem;
              background-color: rgba(255, 255, 255, 1);
              padding: 1rem;
              box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            }

            .header {
              display: flex;
              align-items: center;
              gap: 1rem;
            }

            .icon {
              flex-shrink: 0;
              display: flex;
              align-items: center;
              justify-content: center;
              border-radius: 9999px;
              background-color: rgba(96, 165, 250, 1);
              padding: 0.5rem;
              color: rgba(255, 255, 255, 1);
            }

            .icon svg {
              height: 1rem;
              width: 1rem;
            }

            .alert {
              font-weight: 600;
              color: rgba(107, 114, 128, 1);
            }

            .message {
              margin-top: 1rem;
              color: rgba(107, 114, 128, 1);
            }

            .actions {
              margin-top: 1.5rem;
            }

            .actions a {
              text-decoration: none;
            }

            .mark-as-read, .read {
              display: inline-block;
              border-radius: 0.5rem;
              width: 85%;
              padding: 0.75rem 1.25rem;
              text-align: center;
              font-size: 0.875rem;
              line-height: 1.25rem;
              font-weight: 600;
            }

            .read {
              background-color: rgba(59, 130, 246, 1);
              color: rgba(255, 255, 255, 1);
            }

            .mark-as-read {
              margin-top: 0.5rem;
              background-color: rgba(249, 250, 251, 1);
              color: rgba(107, 114, 128, 1);
              transition: all .15s ease;
            }

            .mark-as-read:hover {
              background-color: rgb(230, 231, 233);
            }
            </style>';
        } else {
            echo "Email inválido.";
        }
    }
} catch (PDOException $e) {
    echo "Error de conexión: " . $e->getMessage();
}
?>
