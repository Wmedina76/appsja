# Script de migración para appsja

# Comprimir la carpeta del proyecto
Compress-Archive -Path "C:\xampp\htdocs\appsja" -DestinationPath "$env:USERPROFILE\Desktop\appsja.zip"

# Exportar la base de datos (ajusta usuario y contraseña si es necesario)
& "C:\xampp\mysql\bin\mysqldump.exe" -u root appsja > "$env:USERPROFILE\Desktop\appsja.sql"

Write-Host "Archivos y base de datos exportados en el escritorio. Lleva ambos archivos al nuevo ordenador."
