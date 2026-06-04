# Script de importación para appsja

# Descomprimir el proyecto
Expand-Archive -Path "$env:USERPROFILE\Desktop\appsja.zip" -DestinationPath "C:\xampp\htdocs\"

# Importar la base de datos (ajusta usuario y contraseña si es necesario)
& "C:\xampp\mysql\bin\mysql.exe" -u root -e "CREATE DATABASE IF NOT EXISTS appsja"
& "C:\xampp\mysql\bin\mysql.exe" -u root appsja < "$env:USERPROFILE\Desktop\appsja.sql"

Write-Host "Proyecto y base de datos importados. Ejecuta 'composer install' en la carpeta del proyecto si es necesario."
