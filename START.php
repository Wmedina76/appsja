<?php
// Archivo de bienvenida - redirige a la guía visual si es primera vez
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta http-equiv="refresh" content="3; url=guia-visual.html">
<style>
body { font-family: Arial; text-align: center; padding: 50px; background: #f5f5f5; }
.container { max-width: 600px; margin: auto; background: white; padding: 40px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
h1 { color: #b30000; }
p { font-size: 1.1em; margin: 20px 0; }
.spinner { border: 4px solid #f3f3f3; border-top: 4px solid #b30000; border-radius: 50%; width: 40px; height: 40px; animation: spin 1s linear infinite; margin: 20px auto; }
@keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
a { color: #b30000; text-decoration: none; font-weight: bold; }
a:hover { text-decoration: underline; }
</style>
</head>
<body>
<div class="container">
    <h1>✓ AppSJA - Bienvenida</h1>
    <div class="spinner"></div>
    <p>Cargando guía de inicio rápido...</p>
    <p>Si no se redirige automáticamente, <a href="guia-visual.html">haga clic aquí</a></p>
</div>
</body>
</html>
