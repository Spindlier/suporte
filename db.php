<?php
// Configurações extraídas da sua imagem do Railway
$host = 'shuttle.proxy.rlwy.net'; // Extraído do MYSQL_PUBLIC_URL
$port = '40824';                  // A porta pública que aparece na sua URL
$db   = 'railway';                // Nome do banco (MYSQLDATABASE)
$user = 'root';                   // Usuário (MYSQLUSER)
$pass = 'yvsaHoBQxsMJTPVRkHaYHxDjjgZpKhvm'; // Sua senha (MYSQLPASSWORD)

try {
    // Configuração do DSN para MySQL
    $dsn = "mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4";
    
    // Criando a conexão PDO
    $pdo = new PDO($dsn, $user, $pass);
    
    // Ativa o modo de erros para facilitar o debug durante o desenvolvimento
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Se chegar aqui, a conexão foi um sucesso!
    // echo "Conectado ao banco do Railway com sucesso!"; 

} catch (PDOException $e) {
    // Caso ocorra erro (ex: firewall da empresa bloqueando a porta), ele mostrará aqui
    die("Erro na conexão com o banco de dados: " . $e->getMessage());
}