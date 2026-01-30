<?php
    require 'includes/config.php';

    echo "<!DOCTYPE html><html lang='pt'><head><meta charset='UTF-8'><title>Teste Banco</title>";
    echo "<style>body{font-family:Arial,sans-serif;background:#f0f4f8;color:#0f1e38;padding:40px;}</style></head><body>";
    echo "<h2 style='color:#00d4ff;'>Teste de Conexão - Livraria Mente Nutrida</h2>";

    try {
        $stmt = $pdo->query("SHOW TABLES");
        echo "<p><strong>Conexão OK!</strong> Aqui estão as tabelas no banco:</p><ul style='font-size:18px;'>";
        while ($row = $stmt->fetch()) {
            echo "<li>" . htmlspecialchars($row[0]) . "</li>";
        }
        echo "</ul>";
        
        // Teste extra na tabela usuarios
        $count = $pdo->query("SELECT COUNT(*) AS total FROM usuarios")->fetch()['total'];
        echo "<p style='font-size:18px;'>Usuários cadastrados: <strong>$count</strong> (deve ser 0 agora)</p>";
        
        echo "<p style='color:green;font-weight:bold;'>Tudo pronto para cadastro e login!</p>";
    } catch (PDOException $e) {
        echo "<p style='color:red;font-weight:bold;'>Erro na conexão: " . $e->getMessage() . "</p>";
    }

    echo "</body></html>";
?>