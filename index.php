<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Relatório de Clientes</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <h1>Relatório de Clientes</h1>
    <div id="relatorio"></div>
    
    <!-- ORDEM CORRETA: dependências primeiro -->
    <script src="assets/js/customersAPI.js"></script>     <!-- 1º: API layer -->
    <script src="assets/js/reportRenderer.js"></script>  <!-- 2º: Renderer -->
    <script src="assets/js/app.js"></script>              <!-- 3º: Orchestrator -->
</body>
</html>